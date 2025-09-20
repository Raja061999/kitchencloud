<?php

namespace App\Http\Controllers\Admin;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Model\Banner;
use App\Model\Category;
use App\Model\Product;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function __construct(
        private Banner $banner,
        private Category $category,
        private Product $product
    ){}

    /**
     * @return Application|Factory|View
     */
    function index(): View|Factory|Application
    {
        $products = $this->product->orderBy('name')->get();
        $categories = $this->category->where(['parent_id' => 0])->orderBy('name')->get();
        return view('admin-views.banner.index', compact('products', 'categories'));
    }

    function list(Request $request): View|Factory|Application
    {
        $search = $request->input('search');
        $query_param = ['search' => $search];

        if ($search) {
            $keywords = explode(' ', $search);
            $banners = $this->banner->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('title', 'like', "%{$keyword}%");
                }
            });
        } else {
            $banners = $this->banner;
        }
        $image_path = env('IMAGE_URL');
        $banners = $banners->latest()->paginate(Helpers::pagination_limit())->appends($query_param);
        return view('admin-views.banner.list', compact('banners', 'search', 'image_path'));
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function store(Request $request): Redirector|RedirectResponse|Application
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'required',
        ], [
            'title.max' => 'Title is too long',
        ]);

        $banner = $this->banner;
        $banner->title = $request->title;
        if ($request['item_type'] == 'product') {
            $banner->product_id = $request->product_id;
        } elseif ($request['item_type'] == 'category') {
            $banner->category_id = $request->category_id;
        }
        $banner_filePath="banner/";
        $banner->image = Storage::disk('s3')->put($banner_filePath.'.'.pathinfo($request->file('image'), PATHINFO_EXTENSION),$request->file('image'));
        $banner->save();
        Toastr::success(translate('Banner added successfully!'));
        return redirect('admin/banner/list');
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id): View|Factory|Application
    {
        $products = $this->product->orderBy('name')->get();
        $banner = $this->banner->find($id);
        $image_path = env('IMAGE_URL');
        $categories = $this->category->where(['parent_id' => 0])->orderBy('name')->get();
        return view('admin-views.banner.edit', compact('banner', 'products', 'categories', 'image_path'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function status(Request $request): RedirectResponse
    {
        $banner = $this->banner->find($request->id);
        $banner->status = $request->status;
        $banner->save();
        Toastr::success(translate('Banner status updated!'));
        return back();
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|RedirectResponse|Redirector
     */
    public function update(Request $request, $id): Redirector|RedirectResponse|Application
    {
        $request->validate([
            'title' => 'required|max:255',
        ], [
            'title.required' => 'Title is required!',
        ]);

        $banner = $this->banner->find($id);
        $banner->title = $request->title;
        if ($request['item_type'] == 'product') {
            $banner->product_id = $request->product_id;
            $banner->category_id = null;
        } elseif ($request['item_type'] == 'category') {
            $banner->product_id = null;
            $banner->category_id = $request->category_id;
        }
        $banner_filePath="banner/";
        $banner->image= $request->has('image') ? Storage::disk('s3')->put($banner_filePath.'.'.pathinfo($request->file('image'), PATHINFO_EXTENSION), $request->file('image')) : $banner->image;
        $banner->save();
        Toastr::success(translate('Banner updated successfully!'));
        return redirect('admin/banner/list');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function delete(Request $request): RedirectResponse
    {
        $banner = $this->banner->find($request->id);
        if (Storage::disk('s3')->exists('banner/'.'.'.pathinfo($banner['image'], PATHINFO_EXTENSION), $banner['image'])) {
            Storage::disk('s3')->delete('banner/'.'.'.pathinfo($banner['image'], PATHINFO_EXTENSION), $banner['image']);
        }
        $banner->delete();
        Toastr::success(translate('Banner removed!'));
        return back();
    }
}
