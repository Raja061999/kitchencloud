<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Interfaces\Admin\CategoryInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\Core;
use App\Model\Category;
use App\Model\Product;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryInterface $categoryInterface,
        private Category $category,
        private Product $product,
        private Core $core
    ) {
        $this->categoryinterface = $categoryInterface;
    }
    /**
     * @OA\Get(
     * path="/api/mobile/categories/allProducts",
     * summary="Get all product Details",
     * description="Get Product Details",
     * operationId="category_with_subCategory_with_products",
     * tags={"Product"},
     *
     *  @OA\Response(
     *         response=200,
     *         description="Product Details"
     *     ),
     *   )
     */
    public function category_with_subCategory_with_products(Request $request,$specialMenu = false)
    {
        try {
            $product = Product::where('status', 1)->get();
            $transfomedCategories =  $this->categoryinterface->transform_products($product);
            return response()->json(['status'=>true,'data'=>$transfomedCategories,'message'=>'product lists'], 200);
        } catch (\Exception $e) {
            return response()->json([], 200);
        }
    }
    /**
     * @OA\Get(
     * path="/api/mobile/categories/specialMenu",
     * summary="Get Special Menu",
     * description="Get Special Menu",
     * operationId="special_menu_products",
     * tags={"Product"},
     *
     *  @OA\Response(
     *         response=200,
     *         description="Special Menu Details"
     *     ),
     *   )
     */
    public function special_menu_products(){
        return $this->category_with_subCategory_with_products(request(),true);
    }
}
