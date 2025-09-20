<?php

namespace App\Repositories\Admin;

use App\Model\gallery;
use App\Interfaces\Admin\GalleryInterface;
use App\Model\gallery_category;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Core;

class GalleryRepository implements GalleryInterface
{
    private $gallery;
    private $gallery_category;

    public $core;
    public function __construct(
        gallery $gallery,
        gallery_category $gallery_category,
        Core $core
    ) {
        $this->gallery = $gallery;
        $this->gallery_category = $gallery_category;
        $this->core = $core;
    }

    public function index($request)
    {
        $query_param = [];
        $search = $request['search'];
        $columns=['category'];
         $galleries=$this->core->search($request,$this->gallery,$columns);
        return view('admin-views.gallery.index', compact('galleries', 'search'));
    }
    public function edit($id)
    {
        $galleries = $this->gallery
            ->withoutGlobalScopes()
            ->with("translations")
            ->find($id);
        return view("admin-views.gallery.edit", compact("galleries"));
    }

    public function update($request, $id)
    {
        $request->validate([
            "category_name" => "required",
        ]);

        if (strlen($request->category_name) > 255) {
            return $this->core->toastr("Name is too long!", "error");
        }

        $gallery = $this->gallery->find($id);
        $gallery->category = $request->category_name;
        $gallery->save();

        return $this->core->toastr("Category updated successfully!", "error");
    }
    public function store($request)
    {
        $request->validate([
            "category_name" => "required",
        ]);

        if (strlen($request->category_name) > 255) {
            return $this->core->toastr("Name is too long!", "error");
        }

        $cat = $this->gallery
            ->where("category", $request->category_name)
            ->first();
        if ($cat) {
            return $this->core->toastr("already exists!", "error");
        }

        $gallery = $this->gallery;
        $gallery->category = $request->category_name;
        $gallery->save();

        return $this->core->toastr("Category Added Successfully!");
    }
    public function status($request)
    {
        $gallery = $this->gallery->find($request->id);
        $gallery->status = $request->status;
        $gallery->save();

        return $this->core->toastr("Category status updated!");
    }
    public function delete($request)
    {
        $gallery = $this->gallery->find($request->id);
        $galleries = $this->gallery_category->where([
            "category_id" => $gallery["id"],
        ]);
        $galleries->delete();
        $gallery->delete();

        return $this->core->toastr("Category removed!");
    }
    public function sub_index($request)
    {
        $query_param = [];
        $search = $request->input("search");
        $query = $this->gallery_category->with("gallery");

        if ($request->has("search")) {
            $key = explode(" ", $request->input("search"));
            $query->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->where("caption", "like", "%{$value}%")->orWhereHas(
                        "gallery",
                        function ($query) use ($value) {
                            $query->where("category", "like", "%{$value}%");
                        }
                    );
                }
            });
            $query_param = ["search" => $request->input("search")];
        } else {
            $query = $this->gallery_category;
        }

        $image_path = env("IMAGE_URL");
        $galleries = $query
            ->latest()
            ->paginate(Helpers::getPagination())
            ->appends($query_param);

        return view(
            "admin-views.gallery.sub-index",
            compact("galleries", "search", "image_path")
        );
    }

    public function save($request)
    {
        try {
        $image_name = $this->getImageName($request, "save");
        $gallery_category = $this->gallery_category;
        $gallery_category->category_id = $request->category;
        $gallery_category->images = $image_name;
        $gallery_category->caption = $request->captions;
        $gallery_category->save();

        return $this->core->toastr("Gallery Added Successfully!");
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()]);
        }
    }
    public function edit_gallery($id)
    {
        $image_path = env("IMAGE_URL");
        $galleries = $this->gallery_category
            ->withoutGlobalScopes()
            ->with("translations")
            ->find($id);
        return view(
            "admin-views.gallery.edit-gallery",
            compact("galleries", "image_path")
        );
    }
    public function update_gallery($request, $id)
    {
        try {
        $gallery_category = $this->gallery_category->find($id);

        $image_name = $this->getImageName($request, "update", $gallery_category);
        $gallery_category->category_id = $request->category;
        $gallery_category->images = $request->has("gallery_image")
            ? $image_name
            : $gallery_category->images;
        $gallery_category->caption = $request->captions;
        $gallery_category->save();

        return $this->core->toastr("Gallery Update Successfully!");
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()]);
        }
    }
    public function remove_image($id, $name)
    {
        try {
        $gallery = $this->gallery_category->find($id);
        $name = "gallery/./" . $name;
        $img_arr = [];
        foreach (json_decode($gallery["images"], true) as $img) {
            if (strcmp($img["filename"], $name) != 0) {
                $img_arr[] = $img;
            }
        }

        if (count($img_arr) == 0) {
            return response()->json(['errors' => "Gallery must have at least one image!"], 400);
        }

        if (
            Storage::disk("s3")->exists(
                "gallery/" . "." . pathinfo($name, PATHINFO_EXTENSION),
                $name
            )
        ) {
            Storage::disk("s3")->delete(
                "gallery/" . "." . pathinfo($name, PATHINFO_EXTENSION),
                $name
            );
        }

        $this->gallery_category->where(["id" => $id])->update([
            "images" => json_encode($img_arr),
        ]);

        return response()->json(['res' => 'Image removed successfully!'], 200);
    } catch (\Exception $e) {
        return response()->json(['message'=>$e->getMessage()]);
    }
    }
    public function delete_gallery($request)
    {
        try {
        $gallery = $this->gallery_category->find($request->id);
        $gallery->delete();

        return $this->core->toastr("Gallery removed!");
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()]);
        }
    }

    public function getImageName($request,string $method,$gallery_category = null) {

        if (!empty($request->file("gallery_image"))) {
            $files = $request->file("gallery_image");

            $file_data = [];
            foreach ($files as $file) {
                $filename = $file->getClientOriginalName();
                $filePath = "gallery/";
                $s3bucket = $this->core->imageStatus($filePath, $file);
                $image = [
                    "image_path" => $filename,
                ];
                $data = [
                    "filename" => $s3bucket,
                ];

                $file_data[] = $data;
            }
            if ($method == "save") {
                $image_name = json_encode($file_data, true);
            } else {
                $images = json_decode($gallery_category->images, true);
                $total_images = array_merge($images, $file_data);
                $image_name = json_encode($total_images, true);
            }
        } else {
            $image_name = "def.png";
        }
        return $image_name;
    }
}
