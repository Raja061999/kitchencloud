<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Model\CustomerAddress;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Validator;
use Auth;
use DB;
use PhpParser\Node\Stmt\TryCatch;
use App\Http\Requests\Mobile\CustomerAddressRequest;

class CustomerController extends Controller
{
    public function __construct(private CustomerAddress $customerAddress)
    {
        $this->Customer = Auth::guard('apkUser')->user();
        $this->customerAddress=$customerAddress;
    }
    public function add_new_address(CustomerAddressRequest $request)
    {
        $validator = Validator::make($request->all(), [
            "contact_person_name" => 'required',
            'contact_person_number' => ['required', 'regex:/^[0-9]{10}$/'],
            "house_no" => 'required',
            "landmark" => 'required',
            "address" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try{
        $address = [
            'user_id' => $this->Customer->id,
            'contact_person_name' => $request->contact_person_name,
            'contact_person_number' => $request->contact_person_number,
            'house_no' => $request->house_no,
            'landmark' => $request->landmark,
            'address_type' => $request->address_type,
            'address' => $request->address,
            'longitude' => $request->has('longitude')?$request->has('longitude'):null,
            'latitude' =>  $request->has('latitude')?$request->has('longitude'):null,
            'created_at' =>date("Y-m-d H:i:s"),
            'updated_at' =>date("Y-m-d H:i:s")
        ];
        $this->customerAddress->insert($address);
        return response()->json(['status'=>true,'message' => 'successfully added!'], 200);
    } catch(\Exception $e){
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        };
    }

    public function address_list(){

        try {
            $address_list=$this->customerAddress->where(['user_id'=> $this->Customer->id])->get();
            if(count($address_list)>0){
            return \response()->json(['status'=>true,'data'=>$address_list,'message'=>'user address list'],200);

            }else{
            return response()->json(['status'=>false,'data'=>[],'message'=>'address not foumd'],200);
            }
        } catch (\Throwable $th) {

            return response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }
    }

    public function address_edit(CustomerAddressRequest $request){
        try{

                    $c_address = $this->customerAddress
                    ->where(['id' => $request->address_id, 'user_id' => $this->Customer->id])
                    ->first();
                    if ($c_address) {
                    $c_address->contact_person_name=$request->contact_person_name;
                    $c_address->contact_person_number=$request->contact_person_number;
                    $c_address->house_no=$request->house_no;
                    $c_address->landmark=$request->landmark;
                    $c_address->longitude=$request->has('longitude')?$request->has('longitude'):null;
                    $c_address->latitude=$request->has('latitude')?$request->has('longitude'):null;
                    $c_address->address_type=$request->address_type;
                    $c_address->address=$request->address;
                    $c_address->updated_at=date("Y-m-d H:i:s");
                    $c_address->save();

                    return response()->json(['status'=>true,'message' => 'successfully updated!'], 200);
                    } else {
                         return response()->json(['status'=>false,'message' => 'address not found'], 200);
                        }
            } catch (\Throwable $th) {

            return response()->json(['status'=>false,'message'=>$th->getMessage()],400);
        }

    }

     public function address_delete(Request $request){
            try {
                $res=$this->customerAddress->where(['id'=>$request->address_id,'user_id'=> $this->Customer->id])->delete();
                 if($res){
                     return response()->json(['status'=>true,'message' => 'successfully deleted!'], 200);
                 }else{
                    return response()->json(['status'=>false,'message' => 'address not found'], 200);
                 }

            } catch (\Throwable $th) {
                            return response()->json(['status'=>false,'message'=>$th->getMessage()],400);

            }

        }

}
