<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\Product;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Validator;
use App\Model\Order;
use Illuminate\Support\Facades\DB;
use App\Model\CustomerAddress;
use App\Model\Customer;
use App\Model\Coupon;
use App\Model\OrderDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

use Auth;



class OrderController extends Controller
{
    public function __construct(Product $product, Order $order,CustomerAddress $customerAddress,Coupon $coupon,OrderDetail $order_detail)
    {
         $this->product=$product;
         $this->order=$order;
         $this->order_detail=$order_detail;
         $this->customer_address=$customerAddress;
         $this->coupon=$coupon;
        $this->customer = Auth::guard('apkUser')->user();

    }
    public function place_order(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'order_type' => 'required|in:self_pickup,delivery',
            'branch_id' => 'required'
        ]);
                if ($validator->getMessageBag()->count() > 0) {
            return response()->json(['status'=>false,'errors' => Helpers::error_processor($validator)], 422);
        }


        //check stock
        // Assuming the input is in the 'cart' field of the request
           $cartArray = $request->input('cart');
            $total_tax_amount=0;
            $all_product_amount=0;
            $order_amount=0;
            $final_order_amount=0;
        // foreach ( $cartArray as $c) {
        //     $productId = $c['product_id'];
        //     $product = $this->product->find($productId);
        //     // if(isset($c['variation'])){
        //     //                    if (count(json_decode($product['variations'], true)) > 0) {
        //     //     $type = $c['variation'][0]['type'];
        //     //     foreach (json_decode($product['variations'], true) as $var) {
        //     //         if ($type == $var['type'] && $var['stock'] < $c['quantity']) {
        //     //             $validator->getMessageBag()->add('stock', 'Stock is insufficient! available stock ' . $var['stock']);
        //     //         }
        //     //     }
        //     // }
        //     // }else{
        //                if ($product['total_stock'] < $c['quantity']) {
        //             $validator->getMessageBag()->add('stock', 'Stock is insufficient! available stock ');
        //         //}
        //     }
        // }
        try {
            if(count($this->checkQuantity($request['cart']))>0){
                return \response()->json(['status'=>false,'data'=>$this->checkQuantity($request['cart']),'message'=>'Quantity not available'],400);
            }
            $o_id = 100000 + $this->order->all()->count() + 1;
            $delivery_charge=$request->order_type == "delivery" ? 30.00 : 0.00;
            $or = [
                'id' => $o_id,
                'user_id' =>  $this->customer->id,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'coupon_id' =>$request->has('coupon_id')?$request['coupon_id']:null,
                'payment_method' => $request->payment_method,
                'transaction_reference' => null,
                'order_note' =>$request->has('order_note')?$request['order_note']:null,
                'order_type' => $request['order_type'],
                'branch_id' => $request['branch_id'],
                'delivery_address_id' =>$request->has('delivery_address_id')? $request->delivery_address_id :null,
                'cancellation_charge'=>20.00,
                //'delivery_charge' => $request['order_type'] == 'self_pickup' ? 0 : Helpers::get_delivery_charge($request['distance']),
                'delivery_charge' => $delivery_charge,
                'delivery_instruction'=>$request->has('delivery_instruction')?json_encode($request['delivery_instruction'], true):null,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")
            ];

         $data=$this->order->insert($or);
              foreach ($request['cart'] as $c) {

                   $product= $this->product->find($c['product_id']); // Use $id instead of $request->id
                            $price=$product->price;
                             $product_quantity=$c['quantity'];
                            $price_discount=Helpers::discount_calculate($product, $price);
                            $discounted_price=$price-$price_discount;
                            $tax=Helpers::tax_calculate($product, $discounted_price);


                if (count(json_decode($product['variations'], true)) > 0) {
                    $price = Helpers::variation_price($product, json_encode($c['variation']));
                } else {
                    $price = $product['price'];
                }
                $or_d = [
                    'order_id' => $o_id,
                    'product_id' => $product->id,
                    'product_details' => $product,
                    'quantity' => $product_quantity,
                    'price' => $price,
                    'unit' => $product->unit,
                    'discount_on_product' =>$price_discount,
                    'tax_amount' => $tax,
                    'discount_type' => 'discount_on_product',
                    'variant' =>null,
                    'variation' =>null,
                    'is_stock_decreased' => 1,
                    'created_at' =>  date("Y-m-d H:i:s"),
                    'updated_at' =>  date("Y-m-d H:i:s")
                ];
                $all_product_amount +=$discounted_price* $c['quantity'];
                $total_tax_amount += $or_d['tax_amount'] * $c['quantity'];
                // if (count(json_decode($product['variations'], true)) > 0) {
                //     $type = $c['variation'][0]['type'];
                //     $var_store = [];
                //     foreach (json_decode($product['variations'], true) as $var) {
                //         if ($type == $var['type']) {
                //             $var['stock'] -= $c['quantity'];
                //         }
                //         $var_store[] = $var;
                //     }
                //     $this->product->where(['id' => $product['id']])->update([
                //         'variations' => json_encode($var_store),
                //         'total_stock' => $product['total_stock'] - $c['quantity']
                //     ]);
                // } else {
                    $this->product->where(['id' => $product['id']])->update([
                        'total_stock' => $product['total_stock'] - $c['quantity']
                    ]);
               // }
                DB::table('order_details')->insert($or_d);
            }
            $coupon_discount_amount=0.00;
            if ($request->has('coupon_id')) {
             $coupon_d=$this->coupon->where(['id'=>$request->coupon_id])->first();
             $order_amount=$all_product_amount+$total_tax_amount;
             $min_purchase=$coupon_d['min_purchase'];
             $max_d_amount=$coupon_d['max_discount_amt'];
             if($all_product_amount>=$min_purchase){
                        if($coupon_d->discount_type=="percent"){
                            $coupon_v=($all_product_amount * ($coupon_d->discount / 100));
                                  if($coupon_v>=$max_d_amount){
                             $coupon_discount_amount=$max_d_amount;
                                  }else{
                                    $coupon_discount_amount=$coupon_v;
                                  }

                             $final_order_amount= $order_amount - $coupon_discount_amount+$delivery_charge;
                        }else{
                             $coupon_discount_amount=$coupon_d->discount;
                            $final_order_amount= $order_amount - $coupon_discount_amount+$delivery_charge;

                        }

             }

            }else{
            $final_order_amount=$all_product_amount+$total_tax_amount+$delivery_charge;
            }

        $this->order->where(['id'=>$or_d])->update(['total_tax_amount'=>$total_tax_amount,'order_amount'=>$final_order_amount,'coupon_discount_amount'=> $coupon_discount_amount]);

            // $fcm_token = $request->user_id->cm_firebase_token;
            // $value = Helpers::order_status_update_message('pending');
            try {
                // if ($value) {
                //     $data = [
                //         'title' => 'Order',
                //         'description' => $value,
                //         'order_id' => $o_id,
                //         'image' => '',
                //         'type' => 'general',
                //     ];
                //     Helpers::send_push_notif_to_device($fcm_token, $data);
                // }

                //send email
               Mail::to( $this->customer->email)->send(new \App\Mail\OrderPlaced($o_id));
               } catch (\Exception $e) {
            }

            return response()->json(['status'=>true,
                'message' => 'Order placed successfully!',
                'order_id' => $o_id
            ], 200);

        } catch (\Exception $th) {
                return \response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }
    }

    public function cancel_order(Request $request)
    {

        // return $request;
        if ($this->order->where(['user_id' => $request->customer_id, 'id' => $request['order_id']])->first()) {

            $order = $this->order->with(['details'])->where(['user_id' => $request->customer_id, 'id' => $request['order_id']])->first();

            foreach ($order->details as $detail) {
                if ($detail['is_stock_decreased'] == 1) {
                    $product = $this->product->find($detail['product_id']);

                    if ($product){
                        if (count(json_decode($product['variations'], true)) > 0) {
                            $type = json_decode($detail['variation'])[0]->type;
                            $var_store = [];
                            foreach (json_decode($product['variations'], true) as $var) {
                                if ($type == $var['type']) {
                                    $var['stock'] += $detail['quantity'];
                                }
                                $var_store[] = $var;
                            }
                            $this->product->where(['id' => $product['id']])->update([
                                'variations' => json_encode($var_store),
                                'total_stock' => $product['total_stock'] + $detail['quantity'],
                            ]);
                        } else {
                            $this->product->where(['id' => $product['id']])->update([
                                'total_stock' => $product['total_stock'] + $detail['quantity'],
                            ]);
                        }
                    }

                    $this->order_detail->where(['id' => $detail['id']])->update([
                        'is_stock_decreased' => 0
                    ]);
                }
            }

            $this->order->where(['user_id' => $request->customer_id, 'id' => $request['order_id']])->update([
                'order_status' => 'canceled'
            ]);
            return response()->json(['message' => 'Order canceled'], 200);
        }
        return response()->json([
            'errors' => [
                ['code' => 'order', 'message' => 'not found!']
            ]
        ], 401);
    }

    public function get_orders_list()
    {
        try {

        $order_details=[];

          $order_d=$this->order->where(['user_id'=>$this->customer->id])->orderBy('created_at','DESC')->get();

            foreach ($order_d as $key => $order)
             {
                $order_val=[];
                $allProducts=[];
                $details = $this->order_detail->with(['order','product'=>function($query){
                    $query->withTrashed();
                }]) ->where(['order_id' => $order['id']])->get();

                 foreach ($details as $key => $product) {
                        $products=[];
                        $products['name']=$product->product->name;
                        $products['quantity']=$product['quantity'];
                        $products['price']=$product['price'];
                         foreach(json_decode($product->product['image'],true) as $image){
                       $products['image'] = $_ENV['IMAGE_URL'] . $image;
                    }

                         $allProducts[]=$products;
                }
                    $order_val['order_amount']=$order['order_amount'];
                    $order_val['order_id']=$order['id'];
                    $order_val['date']=Carbon::parse($order['created_at'])->format('Y-m-d H:i:s');
                      $order_val['order_status']=$order['order_status'];
                    $order_val['allproducts']=$allProducts;
                      $order_details[]=$order_val;
             }


        if (isset($order_details)) {
            return \response()->json(['status'=>true,'data'=>$order_details],200);

        }else{
              return response()->json([
                'status'=>false,
                'data'=>[],
                'message'=>'orders not found'
            ], 400);

        }
        } catch (\Exception $th) {
                return \response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }
    }

    public function get_order_details(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
            'order_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['status'=>false,'errors' => Helpers::error_processor($validator)], 422);
        }

        $order_details=[];

          $order_d=$this->order->with(['branch'])->where(['user_id'=>$this->customer->id,'id'=>$request->order_id])->first();
                    $order_details['id']=$order_d['id'];
                    $order_details['order_amount']=$order_d['order_amount'];
                    $order_details['payment_status']=$order_d['payment_status'];
                    $order_details['order_status']=$order_d['order_status'];
                    $order_details['total_tax_amount']=$order_d['total_tax_amount'];
                    $order_details['coupon_discount_amount']=$order_d['coupon_discount_amount'];
                    $order_details['delivery_charge']=$order_d['delivery_charge'];
                    $order_details['cancellation_charge']=$order_d['cancellation_charge'];
                    if($order_d->coupon_id==null){
                        $order_details['coupon_code']=null;
                    }else{
                        $order_details['coupon_code']=$order_d->coupon['code'];
                    }
                    if($order_d->delivery_address_id==null){
                            $order_details['address_type']=null;
                            $order_details['contact_number']=null;
                            $order_details['house_no']=null;
                            $order_details['landmark']=null;
                            $order_details['address']=null;
                            $order_details['contact_person_name']=null;
                            $order_details['date']=Carbon::parse($order_d['created_at'])->format('Y-m-d H:i:s');
                    }else{
                            $delivery_address= $this->customer_address->where('id',$order_d->delivery_address_id)->first();
                            $order_details['address_type']=$delivery_address['address_type'];
                            $order_details['contact_number']=$delivery_address['contact_person_number'];
                            $order_details['house_no']=$delivery_address['house_no'];
                            $order_details['landmark']=$delivery_address['landmark'];
                            $order_details['address']=$delivery_address['address'];
                            $order_details['contact_person_name']=$delivery_address['contact_person_name'];
                            $order_details['date']=Carbon::parse($order_d['created_at'])->format('Y-m-d H:i:s');


                    }
                    $order_details['branch_name']=$order_d->branch['name'];
                    $order_details['branch_address']=$order_d->branch['address'];

                $order_val=[];
                                                   $products=[];
                $details = $this->order_detail->with(['order','product'=>function($query){
                    $query->withTrashed();
                }]) ->where(['order_id' => $request->order_id])->get();
                 foreach ($details as $key => $product) {
                        $products=[];
                        $products['name']=$product->product->name;
                        $products['quantity']=$product['quantity'];
                        $products['price']=$product['price'];
                        $products['discount_on_product']=$product['discount_on_product'];
                        foreach(json_decode($product->product['image'],true) as $image){
                       $products['image'] = $_ENV['IMAGE_URL'] . $image;
                    }
                                    $order_details['products'][]=$products;

                }

        if (isset($order_details)) {
            return \response()->json(['status'=>true,'data'=>$order_details],200);

        }else{
              return response()->json([
                'status'=>false,
                'data'=>[],
                'message'=>'orders not found'
            ], 400);

        }
        } catch (\Exception $th) {
                return \response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }
    }

    public function checkQuantity($products){
         $validate_quantity=array();
        foreach($products as $c){
         $product= $this->product->find($c['product_id']);
        if($product->total_stock<$c['quantity']){
            $validate_quantity[]=array('product_id'=>$product->id,'product_name'=>$product->name);
          }
        }
       return $validate_quantity;
    }

}
