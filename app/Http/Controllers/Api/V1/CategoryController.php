<?php

namespace App\Http\Controllers\Api\V1;

use App\CentralLogics\CategoryLogic;
use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Model\Category;
use Illuminate\Http\JsonResponse;
use App\Model\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Resources\Core;
use Auth;

class CategoryController extends Controller
{
    public function __construct(
        private Category $category,
        private Product $product,
        private Core $core
    ) {
    }

    /**
     * @return JsonResponse
     */
    public function get_categories(): JsonResponse
    {
        try {
            $categories = $this->category->where(['position' => 0, 'status' => 1])->get();
            if ($categories->isEmpty()) {
                return response()->json(['meg' => 'categories is empty']);
            } else {
                return response()->json($categories, 200);
            }
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function get_childes($id): JsonResponse
    {
        try {
            $categories = $this->category->where(['parent_id' => $id, 'status' => 1])->get();
            return response()->json($categories, 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function get_products($id): JsonResponse
    {
        return response()->json(Helpers::product_data_formatting(CategoryLogic::products($id), true), 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function get_all_products($id): JsonResponse
    {

        try {
            return response()->json(Helpers::product_data_formatting(CategoryLogic::all_products($id), true), 200);
        } catch (\Exception $e) {
            return response()->json(['data' => $e]);
        }


    }

    public function category_with_subCategory_with_products(Request $request, $specialMenu = false)
    {
        try {
            $isCustomerLogin = Auth::guard('apkUser')->user()->id ?? false;
            $specialMenu = $specialMenu == false ? 0 : 1;
            $categories = $this->category->where(['position' => 0, 'status' => 1])->get();
            $categories->each(function ($parentCategory) {
                $childCategories = $this->category->where(['parent_id' => $parentCategory->id, 'status' => 1])->get();
                $parentCategoryId = $parentCategory->id;
                $parentCategory->subCategory = $childCategories;
                $parentCategory->subCategory->each(function ($subCategory, $parentCategoryId) {
                    $associatedProducts = [];
                    $products = $this->product->where(['status' => 1])->get();
                    foreach ($products as $product) {
                        $product->currency = $this->core->currency_symbol();
                        $decodedProductCategories = json_decode($product->category_ids, true);
                        foreach ($decodedProductCategories as $category) {
                            if ($category['id'] == $subCategory->id) {
                                $associatedProducts[] = $product;
                                break;
                            }
                        }
                    }
                    $subCategory->products = $associatedProducts;
                });
            });
            // for mobile category
            if ($isCustomerLogin) {
                $categories = $categories->each(function ($parentCategory) use ($specialMenu) {
                    $parentCategory->image = $_ENV['IMAGE_URL'] . $parentCategory->image;
                    $parentCategory->banner_image = $_ENV['IMAGE_URL'] . $parentCategory->banner_image;
                    $parentCategory->subCategory->each(function ($subCategory) use ($specialMenu) {
                        $subCategory->image = $_ENV['IMAGE_URL'] . $subCategory->image;
                        $subCategory->banner_image = $_ENV['IMAGE_URL'] . $subCategory->banner_image;
                        $subCategory->products = array_filter($subCategory->products, function ($product) use ($specialMenu) {
                            $decodedProductImages = json_decode($product->image, true);
                            $discount_price = $product->price - (($product->discount != 0)
                                    ? ($product->discount_type != 'amount'
                                        ? (($product->price / 100) * $product->discount)
                                        : ($product->discount))
                                    : 0);
                            $product->discount_price = round($discount_price, 2);
                            $product->description = strip_tags($product->description);
                            // $product->offerTag = $product->offerTag ?? '';
                            $product->rating = $product->rating ?? '';
                            $product->is_veg = $product->is_veg ?? true;
                            $decodedIngredient = json_decode($product->ingredient, true) ?? '[]';
                            $explodedIncredients = explode(',', $decodedIngredient[0]);
                            $product->ingredient = $decodedIngredient;
                            $product->full_description = $product->full_description ?? '';

                            if ($decodedProductImages[0] !== false) {
                                $transformedImage = array_map(function ($image) {
                                    return $_ENV['IMAGE_URL'] . $image;
                                }, $decodedProductImages);
                            } else {
                                $transformedImage = [];
                            }

                            $product['image'] = $transformedImage;
                            if ($product->special_menu == 0 && $specialMenu == 1) {
                                return false;
                            }
                            return true;
                        });
                    });
                });
            }

            return response()->json(['status' => true, 'data' => $categories, 'msg' => 'product lists'], 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }

    public function special_menu_products()
    {
        return $this->category_with_subCategory_with_products(request(), true);
    }

    public function products_for_specialmenu()
    {
        try {
            $products = $this->product->where('special_menu', 1)->get();
            $products->each(function ($product) {
                $product->currency = $this->core->currency_symbol();
                $image = json_decode($product->image, true);
                return $product->image = $image[0];
            });
            if ($products->isEmpty()) {
                return response()->json(['status' => false, 'msg' => 'Products is empty'], 200);
            } else {
                return response()->json($products, 200);
            }



        } catch (\Exception $e) {
            return response()->json(['status' => false, 'msg' => $e->getMessage()]);
        }
    }
}
