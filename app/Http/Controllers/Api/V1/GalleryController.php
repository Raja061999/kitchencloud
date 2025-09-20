<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Model\gallery_category;
use App\Model\gallery;
use Carbon\Carbon;
class GalleryController extends Controller

{
    public function __construct(
        private gallery $gallery,
        private gallery_category $gallery_category
    ){}
    /**

     * @return JsonResponse

     */

    public function get_galleries()
    {
        try {
            $galleries = $this->gallery::with('gallery_category')->where(['status' => 1])->get();
            $result = [];

            foreach ($galleries as $gallery) {
                $galleryData = [
                    'id' => $gallery->id,
                    'category' => $gallery->category,
                    'created_at' => $gallery->created_at,
                    'updated_at' => $gallery->updated_at,
                    'deleted_at' => $gallery->deleted_at,
                    'status' => $gallery->status,
                    'gallery_category' => [],
                ];

                $key = 1;
                foreach ($gallery->gallery_category as $category) {
                    $images = json_decode($category->images, true);
                    foreach ($images as  $image) {
                        $categoryData = [
                            'id' => $key,
                            'category_id' => $category->category_id,
                            'caption' => $category->caption,
                            'created_at' => $category->created_at,
                            'updated_at' => $category->updated_at,
                            'deleted_at' => $category->deleted_at,
                            'image' => $image['filename'],
                            'year'=>Carbon::now()->format('Y')
                        ];
                        $key+=1;
                        $galleryData['gallery_category'][] = $categoryData;
                    }
                }
                $result[] = $galleryData;
            }
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }

    }

    public function get_galleries_withCaption()
    {
        try {
            $gallery = $this->gallery->where(['status' => 1])->get();
            $gallery->each(function ($parentCategory) {
                $childCategories = $this->gallery_category->where(['category_id' => $parentCategory->id])->get();
                $images = $childCategories->map( function ($gallery_category, $index) {
                    $imageData = json_decode($gallery_category->images, true);
                    $filenames = array_column($imageData, 'filename');
                    return [
                        'id'=> $index+1,
                        'images' => $filenames,
                        'caption' => $gallery_category->caption,
                        'year'=> Carbon::now()->format('Y'),
                    ];
                });
                $imagesGrouped = $images;
                $parentCategory->gallery_category = $imagesGrouped;
                unset($parentCategory->caption);
            });
            return response()->json($gallery, 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }
}

