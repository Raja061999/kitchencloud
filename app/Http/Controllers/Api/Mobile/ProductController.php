<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Interfaces\Admin\CategoryInterface;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use App\Model\Product;
use App\Model\Rating;
use Auth;
use DB;
use App\Model\Review;


class ProductController extends Controller
{
    private $customer;
    public function __construct(
        private Product $product,
        private Review $review,
        private CategoryInterface $categoryInterface
        ){
            $this->customer = Auth::guard('apkUser')->user() ?? null;
            $this->categoryinterface = $categoryInterface;
    }

    /**
     * @OA\Get(
     * path="/api/mobile/products/discountedProducts",
     * summary="List the discounted products",
     * operationId="get_discounted_products",
     * tags={"Product"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="List the discounted products"
     *     ),
     *  @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     *   )
     */
    public function get_discounted_products()
    {
        try {
            $products = $this->product->orderBy('id', 'desc')->active()->where('discount', '>', 0)->get();
            $data =  $this->categoryinterface->transform_products($products);
            return response()->json(['status' => true, 'data' => $data, 'message' => 'Discounted Products'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()],400);
        }
    }


    /**
     * @OA\Post(
     *     path="/api/mobile/products/addToFavorites",
     *     operationId="putFavoriteList",
     *     tags={"Favourite Products"},
     *     summary="Add products as favourite",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Product ID",
     *         @OA\JsonContent(
     *             @OA\Property(property="product_id", type="integer"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Product removed from favorites or Product added to favorites"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */

    // favorites
    public function putFavoriteList(Request $request){
        $validator = Validator::make(
            $request->all(),
            [
                'product_id'  => ['required','exists:products,id']
            ]
        );
        if($validator->fails()){
            return response()->json(['status'=>false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)],422);
        }
        try{
            DB::beginTransaction();
            if($this->customer->favorites->contains($request->product_id)){
                $this->customer->favorites()->detach($request->product_id);
                $message = "product removed from favorites";
            }
            else{
                $this->customer->favorites()->attach($request->product_id);
                $message = "product added to favorites";
            }
            DB::commit();
            $response = ['status'=>true,'message'=>$message];
            return response()->json($response,$response['status'] == true ? 200 : 400);
        }
        catch(\Exception $e){
            DB::rollback();
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        };
    }

        /**
     * @OA\Get(
     * path="/api/mobile/products/getFavorites",
     * summary="Get all fav products for specific customer",
     * operationId="getFavoritedProducts",
     * tags={"Favourite Products"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="Favourite Product List"
     *     ),
     *   )
     */
    public function getFavoritedProducts(){
        try {
            $favorites = $this->customer->favorites;
            return response()->json(['status'=>true,'data'=>$this->categoryinterface->transform_only_multiple_products($favorites), 'message'=>'Favourites Lists'],200);
        } catch (\Exception $e) {
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        }
    }

/**
* @OA\Post(
*     path="/api/mobile/products/getAddons",
*     operationId="get_addons",
*     tags={"Product"},
*     summary="Get Addons List for products",
*     security={{"bearerAuth":{}}},
*     @OA\RequestBody(
*         description="Product IDs",
*         @OA\JsonContent(
*             @OA\Property(property="product_id", type="array", @OA\Items(type="string"))
*         )
*     ),
*     @OA\Response(
*         response=422,
*         description="Validation Error"
*     ),
*     @OA\Response(
*         response=200,
*         description="Addons List"
*     ),
*     @OA\Response(
*         response=400,
*         description="An error occurred"
*     )
* )
*/

    public function get_addons(Request $request){

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|array',
            'product_id.*' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator),'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try{
            $product_id = $request->product_id;
            $products = $this->product->find($product_id)->pluck('addons')->toArray();

            $data = [];
            $addons = [];
            $prod_id = [];
            foreach($products as $addon){
                if($addon){
                    foreach(json_decode($addon) as $id){
                        if(!in_array($id, $prod_id)){
                            $prod_id[] = $id;
                            $addons[] = $this->product->find($id);
                        }
                    }
                }
            }
            if($addons){
                foreach($addons as $list){
                    foreach(json_decode($list['image'],true) as $image){
                        $list['image'] = $_ENV['IMAGE_URL'] . $image;
                    }
                    $discount_price = $list->price - (($list->discount != 0) ? ($list->discount_type != 'amount' ? (($list->price / 100) * $list->discount) : ($list->discount)) : 0);
                    $list['discount_price']   = round($discount_price, 2);
                    $list['addons'] = json_decode($list['addons'], true);
                    $list['attributes'] = json_decode($list['attributes'], true);
                    $list['ingredient'] = json_decode($list['ingredient'], true);
                    $list['category_ids'] = json_decode($list['category_ids'], true);
                    $data[] = $list;
                }
            }
            return response()->json(
                [
                    'status'  => true,
                    'data'    => $data,
                    'message' => 'Addons List',
                ], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }

    }
    /**
     * @OA\Post(
     *     path="/api/mobile/products/addtocart",
     *     operationId="get_addtocart_products",
     *     tags={"Order"},
     *     summary="Get List of add to cart products",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         description="Product details",
     *         @OA\JsonContent(
     *             @OA\Property(property="product", type="array", @OA\Items(
     *                 @OA\Property(property="product_id", type="integer"),
     *                 @OA\Property(property="product_quantity", type="integer")
     *             ))
     *         ),
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Products List"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Products not found / An error occurred"
     *     )
     * )
     */
public function get_addtocart_products(Request $request) {
    try {
        $productDetails = [
            'products' => [],
            'delivery_fees' => 0.00,
            'total_tax_amount' => 0.00,
            'total_product_price' => 0.00,
            'total_amount' => 0.00,
        ];

        $total_tax_amount=0.00;
        $total_product_price =0.00;

        if (!empty($request->product)) {
            foreach ($request->product as $product) {
                $item = $this->product->find($product['product_id']);
                $product_quantity = $product['product_quantity'];
                $price = $item->price;
                $discount = $item->discount;
                $discount_type = $item->discount_type;
                $tax_type = $item->tax_type;
                $tax = $item->tax;

                $product_price = ($discount_type == "percent") ? $price - ($price * ($discount / 100)) : $price - $discount;
                $total_product_quantity_price =$product_quantity * $product_price;

                $product_tax = ($tax_type == "percent") ? $total_product_quantity_price-($total_product_quantity_price*(100/(100+$tax))): $tax;
               // dd($product_tax);
                $total_tax_amount += $product_tax;
                $total_product_price += $total_product_quantity_price;


                $productDetails['products'][] = [
                    'product_id' => $item->id,
                    'product_name' => $item->name,
                    'product_tax' =>  $product_tax,
                    'product_price' =>$total_product_quantity_price,
                ];
            }
            $delivery_fees = ($request->order_type == "delivery") ? 30.00: 0.00;
            $productDetails['delivery_fees'] =$delivery_fees;
            $productDetails['total_tax_amount'] =$total_tax_amount;
            $productDetails['total_product_price'] =$total_product_price;
            $productDetails['total_amount'] =$total_product_price + $total_tax_amount + $delivery_fees;

            return response()->json(['status' => true, 'data' => $productDetails], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Products not found'], 400);
        }
    } catch (Exception $th) {
        return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
    }
}
/**
* @OA\Post(
*     path="/api/mobile/products/giveStarRating",
*     operationId="putStarRating",
*     tags={"Product"},
*     summary="Give a star rating for product",
*     security={{"bearerAuth":{}}},
*     @OA\RequestBody(
*         description="Product ID",
*         @OA\JsonContent(
*             @OA\Property(property="product_id", type="integer"),
*             @OA\Property(property="rating", type="integer")
*         )
*     ),
*     @OA\Response(
*         response=422,
*         description="Validation Error"
*     ),
*     @OA\Response(
*         response=200,
*         description="Rating added sucessfully / Rating updated sucessfully"
*     ),
*     @OA\Response(
*         response=400,
*         description="An error occurred"
*     )
* )
*/
    // star rating
    public function putStarRating(Request $request){
        $validator = Validator::make($request->all(),[
           'rating'     => 'required|numeric|between:1,5',
           'product_id'  => 'required|exists:products,id'
       ]);
       if($validator->fails()){
        return response()->json(['status' => false,'errors' => Helpers::error_processor($validator),'message'=>Helpers::error_mobile_processor($validator)], 422);
       }
       try {
           DB::beginTransaction();
           $existingRating = Rating::where('customer_id', $this->customer->id)
            ->where('product_id', $request->product_id)
            ->first();
            if ($existingRating) {
                $existingRating->update(['rating' => $request->input('rating')]);
                $response = [ 'status' => true, 'message' => 'Rating updated sucessfully'];
            }
            else{
                $rating = Rating::create($request->all());
                $response = [ 'status' => true, 'message' => 'Rating added sucessfully'];
            }
            DB::commit();
            return response()->json( $response,200);
        } catch (\Throwable $th) {
            DB::rollback();
            return response()->json(['status'=>false,'message'=>$th->getMessage()],400);

        }
    }

            /**
     * @OA\Get(
     * path="/api/mobile/products/highlyRated",
     * summary="Get all high rating product",
     * operationId="getHighlyRatedProducts",
     * tags={"Product"},
     *  @OA\Response(
     *         response=200,
     *         description="Highly Rated Products"
     *     ),
     *  @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     *   )
     */
        public function getHighlyRatedProducts()
        {
            try{
                // Get all high rating product
                $products = Product::join('ratings', 'products.id', '=', 'ratings.product_id')
                    ->select('products.*', DB::raw('AVG(ratings.rating) as ratings'))
                    ->groupBy('products.id')
                    ->havingBetween('ratings', [3.5, 5])
                    ->orderBy('ratings', 'desc')
                    ->get();
                $products->transform(function ($product) {
                    $product->ratings = number_format($product->ratings, 1);
                    return $product;
                });
                return response()->json(['status' => true, 'data' =>$this->categoryinterface->transform_products($products) , 'message' => 'Highly Rated Products'], 200);
            } catch (\Exception $e) {
                return response()->json(['status' => false, 'message' => $e->getMessage()],400);
            }
        }
    }
