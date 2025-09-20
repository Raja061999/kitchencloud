<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Model\CustomerLoginActivity;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Rules\EqualSingleImage;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Mail\sendOtpMailer;
use App\Model\Customer;
use App\Model\Booking;
use App\Model\Branch;
use Carbon\Carbon;
use Auth;


class UserMobileController extends Controller
{
    private Customer $customer;
    public function __construct(
        private CustomerLoginActivity $customerLoginActivity,
        private Branch $branch
    ){
        $this->Customer = Auth::guard('apkUser')->user();
        $this->status_value = ['0' => 'Pending', '1' => 'Reserved', '2' => 'Rejected', '3' => 'Cancelled', '4' => 'status_value', '5' => 'Expired'];
    }

    public function user_details(Request $request){
        try {
            $this->Customer->image = empty($this->Customer->image) ? $this->Customer->image : env('IMAGE_URL').$this->Customer->image;
            return response()->json(['status' => true,'data' => $this->Customer,'message' => 'User Details'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }

    public function branch_details(Request $request){
        try{
            $branches = $this->branch->where('status', 1)->get();
            $data = [];
            foreach($branches as $branch){

                $data[] = [
                    "id" => $branch->id,
                    "restaurant_id" => $branch->restaurant_id,
                    "name" => $branch->name,
                    "email" => $branch->email,
                    "latitude" => $branch->latitude,
                    "longitude" => $branch->longitude,
                    "address" => $branch->address,
                    "status" => $branch->status,
                    "coverage" => $branch->coverage,
                    "image" => empty($branch->image) ? $branch->image : env('IMAGE_URL').$branch->image,
                    "phone" => $branch->phone,
                    "Weekday_op_time" => $branch->Weekday_op_time,
                    "Weekday_cl_time" => $branch->Weekday_cl_time,
                    "Weekend_op_time" => $branch->Weekend_op_time,
                    "Weekend_cl_time" => $branch->Weekend_cl_time,
                ];

            }
            return response()->json(
                [
                    'status'  => true,
                    'data'    => $data,
                    'message' => 'Branch List',
                ], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }

    public function user_verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'email',Rule::unique('customers','email')->ignore($this->Customer->id),
            'phone' => 'numeric|digits:10',Rule::unique('customers','phone')->ignore($this->Customer->id),
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => 'Validation Error'], 422);
        }
        try {
            $random = rand(1000, 9999);
            // user if enters email
            if($request->filled('email')){
                $mail  = new sendOtpMailer($random);
                if($request->email == $this->Customer->email && $this->Customer->is_email_verified == '1'){
                    [$msg,$status] = ["Entered same Email",false];
                }
                else{
                    [$msg,$status] = (Mail::to($request->email)->send($mail)) ? ["OTP Send to email",true] : ["Error sending OTP to email",false];
                    if($status){
                        $this->Customer->update(['email' => $request->email,'is_email_verified' => 0,'otp' => $random]);
                    }
                }
            }
            // user if enters phone
            else if($request->filled('phone')){
                [$msg,$status] = ["Not Configured yet, Please enter Email instead",false];
            }
            // user if enters nothing
            else{
                [$msg,$status]     = ["Enter Email or Phone",false];
            }
            return response()->json(['status'=>$status,'message'=>$msg],($status == true) ? 200 : 400);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }
    public function verfication_check(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'email',
            'phone' => 'numeric|digits:10',
            'otp'   => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => 'Validation Error'], 422);
        }
        try {
            $verifyTaget = $request->filled('email') ? 'is_email_verified' : ($request->filled('email') ? 'is_phone_verified' : false);
            $updatede_at = $this->Customer->updated_at;
            $diffMinutes = Carbon::now()->diffInMinutes($updatede_at);
            if($verifyTaget){
                if($diffMinutes > 30){
                    [$msg,$status] = ["OTP Expired please reverify again",false];
                }
                if($this->Customer->otp == $request->otp && (isset($status) ? $status : true)){
                    [$msg,$status] = ["OTP verified",true];
                    if($status){
                        $this->Customer->$verifyTaget = '1';
                        $this->Customer->save();
                    }
                }
                else{
                    [$msg,$status] = [!isset($msg) ? 'OTP mismatch' : $msg,false];
                }
            }
            else{
                [$msg,$status] = ["Please enter email or phone to verify",false];
            }
            return response()->json(['status'=>$status,'message'=>$msg],($status == true) ? 200 : 400);

        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }
    public function user_edit(Request $request){

        $validator = Validator::make($request->all(), [
            'username' => 'regex:/^[A-Za-z]+$/',
            'image' => ['image', new EqualSingleImage],
            'email' => 'email',Rule::unique('customers','email')->ignore($this->Customer->id),
            'phone' => 'numeric|digits:10',Rule::unique('customers','phone')->ignore($this->Customer->id),
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $customer = $this->Customer;
            if($customer->is_email_verified == "1" && $customer->is_phone_verified == "1"){
                $customer->username = $request->username;
                $customer->email = $request->email;
                $customer->phone = $request->phone;
                $customer->status = "1";
                $user_profile = "user-profile/";
                $customer->image = $request->has('image') ? Storage::disk('s3')->put($user_profile.'.'.pathinfo($request->file('image'), PATHINFO_EXTENSION), $request->file('image')) : $customer->image;
                $customer->save();

                $customer->image = empty($customer->image) ? null :env('IMAGE_URL').$customer->image;
                return response()->json(
                    [
                        'status'  => true,
                        'data'    => $this->Customer,
                        'message' => 'User Updated Successfully',
                    ], 200);
            }else{
                return response()->json(['status' => false, 'message' => 'Email and Phone Number not Verified'], 400);
            }
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }

    public function StoreBooking(Request $request){

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'branch_id' => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'seats' => 'required',
            'customize' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $bookingDate = Carbon::createFromFormat('d-m-Y', $request->input('booking_date'));

            $request->merge(['booking_date' => $bookingDate->format('Y-m-d')]);

            $user = $this->Customer;
            $location = Branch::find($request->branch_id);
            $request->merge(['name' => $user->username]);
            $request->merge(['location' => $location->name]);
            $request->merge(['email_or_phone' => $user->email]);
            $request->merge(['available' => "0"]);
            if(!empty($request->customize)){
                $request->merge(['special' => $request->customize]);
            }
            $value = $user->email;

            if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $request->merge(['is_verified' => "1"]);
            } elseif (preg_match('/^\d{10,}$/', $value)) {
                $request->merge(['is_verified' => "1"]);
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid email or phone number'], 400);
            }

            $bookingTime = Carbon::parse($request->booking_time)->format('H:i');
            $data = $request->except('_token');
            $data['booking_time'] = $bookingTime;
            $bookingId = preg_replace('/[^0-9]/', '', Carbon::now()->format('Y-m-d H:i:s'));
            $data['bookingId'] = $bookingId;
            $booked = Booking::create($data);
            $booked = Booking::find($booked->id);
            $data = [
                "id" => $booked->id,
                "bookingId" => $booked->bookingId,
                "branch_id" => $booked->branch_id,
                "booking_date" => $booked->booking_date,
                "booking_time" => $booked->booking_time,
                "seats" => $booked->seats,
                "customize" => $booked->special,
                "name" => $booked->username,
                "location" => $booked->location,
                "email_or_phone" => $booked->email_or_phone,
                "status" => $this->status_value[$booked->status]
            ];
            return response()->json(['status' => true, 'data'=>$data, 'message' => 'booking Created'], 200);
        } catch (\Exception $e) {
            return response()->json(['status'=>false, 'message'=>$e->getMessage()],400);
        }
    }
}
