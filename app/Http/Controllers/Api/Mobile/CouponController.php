<?php

namespace App\Http\Controllers\Api\Mobile;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Model\Coupon;
use App\Model\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Validator;
 use App\Interfaces\Web\CouponInterface;


class CouponController extends Controller
{
    public function __construct(
        private Coupon $coupon,
        private Order $order,
        private CouponInterface $service
    ){
        $this->service=$service;
        $this->Customer = Auth::guard('apkUser')->user();
    }

    /**
     * @OA\Get(
     * path="/api/mobile/coupon/list",
     * summary="List the available coupon",
     * operationId="couponlist",
     * tags={"Coupon"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="Coupon List"
     *     ),
     *  @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     *   )
     */
    public function list()
    {
        $response=$this->service->list();
        return $response;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function apply(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'coupon_id' => 'required',
        ]);

        if ($validator->errors()->count()>0) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator),'message'=>Helpers::error_mobile_processor($validator)], 403);
        }
        try {



            $coupon = $this->coupon->where(['id' => $request['coupon_id'],'status'=>1])->first();
            if (isset($coupon)) {

                //checking max users
        //    $check_user_limit = Order::where(['coupon_id' => $coupon['id']])->distinct()->pluck('user_id')->count();
                        // if($check_user_limit<=$coupon['max_users']){

                //first order coupon type
                if($coupon['coupon_type'] == 'first_order') {
                    $total = $this->order->where(['user_id' => $this->Customer->id, 'coupon_id' => $request['coupon_id']])->count();
                    if ($total == 0) {
                        return response()->json(['status' =>true, 'data'=>$coupon, 'message' => 'Coupon Approved',], 200);
                    }else{
                        return response()->json([
                                'status'=>false,'message' => \App\CentralLogics\translate('This coupon in not valid for you!')]
                        , 401);
                    }
                }
                //default coupon type
                if ($coupon['limit'] == null) {
                    return response()->json($coupon, 200);
                } else {
                    $total = $this->order->where(['user_id' => $this->Customer->id, 'coupon_id' => $request['coupon_id']])->count();
                    if ($total < $coupon['limit']) {
                        return response()->json(['status' => true, 'data'=>$coupon, 'message' => 'Coupon Approved',], 200);
                    }else{
                            return response()->json([
                            'status'=>false,'message' => \App\CentralLogics\translate('coupon limit is over')]
                        , 401);

                    }
                }
            // }else{
            //                 return response()->json([
            //                 'status'=>false,'message' => \App\CentralLogics\translate('coupon user limit is over')]
            //             , 401);

            //         }
            } else {
                return response()->json(['status'=>false,'message' => "coupon not found"], 401);
            }
        } catch (\Exception $th) {
                return \response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }
    }
}
