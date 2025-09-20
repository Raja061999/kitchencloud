<?php

namespace App\Repositories\Web;

use App\Interfaces\Web\CouponInterface;
use App\Model\Coupon;
use App\Model\Order;
use Auth;


class CouponRepository implements CouponInterface
{
    public function __construct(Coupon $coupon, Order $order)
    {
        $this->coupon = $coupon;
        $this->Customer = Auth::guard('apkUser')->user();
        $this->order=$order;

    }
    public function list()
    {
        try {
            $cus_id=$this->Customer->id;
            $date = today()->format('Y-m-d');
            $coupon_d = $this->coupon
                ->where('status', 1)
                ->whereDate('start_date', '<=', $date)
                ->whereDate('expire_date', '>=', $date)
                ->orderBy('id', 'desc')
                ->get();
            $coupon_details=[];
            $user_id=[];
            if(count($coupon_d)>0){
                foreach ($coupon_d as $coupon) {
           $check_user_limit = Order::where(['coupon_id' => $coupon['id']])->distinct()->pluck('user_id')->count();
                        if($coupon['coupon_type']=="first_order"){
                            $check=Order::where(['user_id'=>$cus_id])->count();
                        if($check_user_limit<$coupon['max_users']){
                            if($check==0){
                                $coupon['status']=1;
                            }else{
                                $coupon['status']=0;
                            }
                        $coupon['termscondition'] = json_decode($coupon->termscondition, true) ?? [];
                        $coupon['image'] = $_ENV['IMAGE_URL'] . $coupon['image'];

                              $coupon_details[]=$coupon;
                        }
                        }else{
                            $check=Order::where(['user_id'=>$cus_id,'coupon_id'=>$coupon['id']])->count();
                                                    if($check_user_limit<$coupon['max_users']){

                                                            if($check<$coupon['limit']){
                                                                $coupon['status']=1;
                                                            }else{
                                                                $coupon['status']=0;
                                                            }
                                                $coupon['termscondition'] = json_decode($coupon->termscondition, true) ?? [];
                                                $coupon['image'] = $_ENV['IMAGE_URL'] . $coupon['image'];
                                                         $coupon_details[]=$coupon;
                                                    }else{
                                                        if($check>0){

                                                            if($check<$coupon['limit']){
                                                                $coupon['status']=1;
                                                $coupon['termscondition'] = json_decode($coupon->termscondition, true) ?? [];
                                                          $coupon['image'] = $_ENV['IMAGE_URL'] . $coupon['image'];
                                                         $coupon_details[]=$coupon;
                                                            }

                                                        }

                                                    }
                        }
                }
                return response()->json(['status' => true, 'data' => $coupon_details, 'message' => "Coupon List"], 200);

            }else{
                return response()->json(['status' => true, 'data' =>[], 'message' => "Coupon not available"], 200);
            }
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
}
