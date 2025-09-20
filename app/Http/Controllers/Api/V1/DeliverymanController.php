<?php

namespace App\Http\Controllers\Api\V1;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Model\DeliveryHistory;
use App\Model\DeliveryMan;
use App\Model\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class DeliverymanController extends Controller
{
    public function __construct(
        private DeliveryMan $delivery_man,
        private DeliveryHistory $delivery_history,
        private Order $order,
    ){}

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_profile(Request $request): JsonResponse
    {
        $dm= Auth::guard('delivery_men')->user();
        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        return response()->json($dm, 200);
    }

    public function transform_orders($order){
        if(is_array(json_decode($order['image'],true))){
            $decodedOrderImages = json_decode($order['image'],true);
            if ($decodedOrderImages[0] !== false) {
                $transformedImage = array_map(function ($image) {
                    return $_ENV['IMAGE_URL'] . $image;
                }, $decodedOrderImages);
            } else {
                $transformedImage = [];
            }
        }
        $order['image'] = $transformedImage;
        $order['category_ids'] = json_decode($order['category_ids'], true);
        $order['ingredient'] = json_decode($order['ingredient'], true);
        return $order;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_current_orders(Request $request)
    {

        $dm = Auth::guard('delivery_men')->user();
        if (!isset($dm)) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        $orders = $this->order->with(['details', 'delivery_address', 'customer', 'branch'])->whereIn('order_status', ['pending', 'processing', 'out_for_delivery', 'confirmed'])
            ->where(['delivery_man_id' => $dm['id']])->get();
        foreach($orders as $data){
            foreach($data->details as $details){
                $details->product_details = $this->transform_orders(json_decode($details->product_details, true));
            }
        }
        // return response()->json(['status' => true, 'data' => $orders, 'message' => 'Current Order Lists'], 200);
        return response()->json($orders, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function record_location_data(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }
        $dm = Auth::guard('delivery_men')->user();
        if (!isset($dm)) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        DB::table('delivery_histories')->insert([
            'order_id' => $request['order_id'],
            'deliveryman_id' => $dm['id'],
            'longitude' => $request['longitude'],
            'latitude' => $request['latitude'],
            'time' => now(),
            'location' => $request['location'],
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return response()->json(['message' => 'location recorded'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_order_history(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }
        $dm = Auth::guard('delivery_men')->user();
        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        $dmId = $dm->id;
        $history = $this->delivery_history->where(['order_id' => $request['order_id'], 'deliveryman_id' => $dmId])->get();

        return response()->json($history, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function update_order_status(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required',
            'status' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }
        $dm = Auth::guard('delivery_men')->user();
        if (!isset($dm)) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }

        $this->order->where(['id' => $request['order_id'], 'delivery_man_id' => $dm['id']])->update([
            'order_status' => $request['status']
        ]);

        $order=$this->order->find($request['order_id']);
        $fcm_token=$order->customer->cm_firebase_token;

        if ($request['status']=='out_for_delivery'){
            $value=Helpers::order_status_update_message('ord_start');
        }elseif ($request['status']=='delivered'){
            $value=Helpers::order_status_update_message('delivery_boy_delivered');
        }

        try {
            if ($value){
                $data=[
                    'title'=>'Order',
                    'description'=>$value,
                    'order_id'=>$order['id'],
                    'image'=>'',
                    'type' => 'general',
                ];
                Helpers::send_push_notif_to_device($fcm_token,$data);
            }
        } catch (\Exception $e) {

        }

        return response()->json(['message' => 'Status updated'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_order_details(Request $request): JsonResponse
    {
        $dm = Auth::guard('delivery_men')->user();

        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        $order = $this->order->with(['details'])
        ->where(['delivery_man_id' => $dm->id, 'id' => $request->input('order_id')])
        ->first();

        if (!$order) {
            return response()->json([
                'errors' => [
                    ['code' => 'order', 'message' => 'not found!']
                ]
            ], 404);
        }
        $details = $order->details;
        foreach ($details as $det) {
            $det['add_on_ids'] = json_decode($det['add_on_ids']);
            $det['add_on_qtys'] = json_decode($det['add_on_qtys']);
            $det['variation'] = json_decode($det['variation']);
            $det['product_details'] = Helpers::product_data_formatting(json_decode($det['product_details'], true));
        }
        return response()->json($details, 200);
    }
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_all_orders(Request $request): JsonResponse
    {
        $dm = Auth::guard('delivery_men')->user();
        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        $dmId = $dm->id;
        $orders = $this->order->with(['delivery_address', 'customer'])
        ->where(['delivery_man_id' => $dmId])
            ->get();
        return response()->json($orders, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function get_last_location(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $last_data = $this->delivery_history->where(['order_id' => $request['order_id']])->latest()->first();
        return response()->json($last_data, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function order_payment_status_update(Request $request): JsonResponse
    {
        $dm = Auth::guard('delivery_men')->user();
        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => 'Invalid token!']
                ]
            ], 401);
        }
        $order = $this->order->where(['delivery_man_id' => $dm->id, 'id' => $request->input('order_id')])->first();
        if ($order) {
            $order->update([
                'payment_status' => $request->input('status')
            ]);
            return response()->json(['message' => 'Payment status updated'], 200);
        }
        return response()->json([
            'errors' => [
                ['code' => 'order', 'message' => 'not found!']
            ]
        ], 404);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function update_fcm_token(Request $request): JsonResponse
    {
        $dm = Auth::guard('delivery_men')->user();
        if (!isset($dm)) {
            return response()->json([
                'errors' => [
                    ['code' => 'delivery-man', 'message' => 'Invalid token!']
                ]
            ], 401);
        }

        $this->delivery_man->where(['id' => $dm['id']])->update([
            'fcm_token' => $request['fcm_token']
        ]);

        return response()->json(['message'=>'successfully updated!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function remove_account(Request $request): JsonResponse
    {

        $dm = Auth::guard('delivery_men')->user();
        if(isset($dm)) {
            Helpers::file_remover('delivery-man/', $dm->image);
            $dm->delete();

        } else {
            return response()->json(['status_code' => 401, 'message' => translate('Not found')], 401);
        }

        return response()->json(['status_code' => 200, 'message' => translate('Successfully deleted')], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */

    public function order_model(Request $request): JsonResponse
    {
        $dm = Auth::guard('delivery_men')->user();
        if (!$dm) {
            return response()->json([
                'errors' => [
                    ['code' => '401', 'message' => translate('Invalid token!')]
                ]
            ], 401);
        }
        $order = $this->order
            ->with(['customer', 'branch'])
            ->whereIn('order_status', ['pending', 'confirmed', 'processing', 'out_for_delivery'])
            ->where(['delivery_man_id' => $dm->id, 'id' => $request->input('id')])
            ->first();
        if (!$order) {
            return response()->json([
                'errors' => [
                    ['code' => 'order', 'message' => translate('Order not found!')]
                ]
            ], 404);
        }
        return response()->json($order, 200);
    }
}
