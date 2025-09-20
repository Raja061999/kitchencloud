<?php

namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use Exception;
use App\Mail\ReservedMail;
use Illuminate\Http\Request;
use Svg\CssLength;
use App\Mail\SeatUserCancelled;
use App\Model\Booking;
use App\Mail\sendOtpMailer;
use Carbon\Carbon;
use App\Model\Customer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\CentralLogics\Helpers;
use PhpParser\Node\Stmt\If_;
use PHPUnit\Framework\MockObject\Stub\ReturnSelf;
use Illuminate\Support\Str;
use App\Model\TableInfo;
use Auth;

class BookingController extends Controller


{

    private Customer $customer;
    public function __construct(

    ){
        $this->Customer = Auth::guard('apkUser')->user();
    }

    public function StoreBooking(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'location' => 'required',
            'branch_id' => 'required',
            'seats' => 'required|numeric',
            'available'=>'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'special' => 'nullable',
            'name' => 'required',
            'email_or_phone' => 'required',
        ]);
        $bookingDate = Carbon::createFromFormat('d-m-Y', $request->input('booking_date'));

        $request->merge(['booking_date' => $bookingDate->format('Y-m-d')]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors(), 'message'=> 'validation error'], 422);
        }
        try {
            $value = $request->input('email_or_phone');
            // check current request is mobile or web api
            if(!Str::contains($request->fullUrl(),'/mobile')){

                if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $random = rand(1000, 9999);
                    $mail   = new sendOtpMailer($random);
                    $send   = Mail::to($value)->send($mail);
                    if (!$send) {
                        return response()->json(['status' => false, 'message' => 'Error sending OTP email'], 400);
                    }
                    $request->merge(['otp' => $random]);
                } elseif (preg_match('/^\d{10,}$/', $value)) {

                    $random = rand(1000, 9999);
                    $request->merge(['otp' => $random]);
                } else {

                    return response()->json(['status' => false, 'message' => 'Invalid email or phone number'], 400);
                }
            }
            $request->merge(['status' => '5']);
            $bookingTime = Carbon::parse($request->booking_time)->format('H:i');
            $data = $request->except('_token');
            $data['booking_time'] = $bookingTime;
            $bookingId = preg_replace('/[^0-9]/', '', Carbon::now()->format('Y-m-d H:i:s'));
            $data['bookingId'] = $bookingId;
            Booking::create($data);
            return response()->json(['status' => true, 'bookingID' => $data['bookingId'], 'message' => 'New booking Created'], 200);
        } catch (\Exception $e) {
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        }
    }

    public function resendOTPUpdates(Request $request){
        
        $validator = Validator::make($request->all(), [
            'bookingID' => 'required',
            'email_or_phone' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        try {
            $value = $request->input('email_or_phone');
            // check current request is mobile or web api
            if(!Str::contains($request->fullUrl(),'/mobile')){

                if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $random = rand(1000, 9999);
                    $mail   = new sendOtpMailer($random);
                    $send   = Mail::to($value)->send($mail);
                    if (!$send) {
                        return response()->json(['status' => false, 'message' => 'Error sending OTP email'], 400);
                    }
                } elseif (preg_match('/^\d{10,}$/', $value)) {
                    $random = rand(1000, 9999);
                } else {
                    return response()->json(['status' => false, 'message' => 'Invalid email or phone number'], 400);
                }

            }

            $booking = Booking::where('bookingId',$request->bookingID)->first();
            $booking->email_or_phone = $value;
            $booking->otp = $random;
            $booking->save();
            return response()->json(['status' => true, 'bookingID' => $request->bookingID, 'message' => 'Booking Updated'], 200);
        } catch (\Exception $e) {
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        }
    }

    public function checkOTPmatch(Request $request)
    { //otp encrypteOTP email


        $validator = Validator::make($request->all(), [

            'email_or_phone' => 'required',
            'otp' => 'required|numeric|max:9999',

        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }
        try {
            $value = $request->input('email_or_phone');
            if (preg_match('/^\d{10,}$/', $value)) {
                $value = $request->input('email_or_phone');
                $otp = $request->input('otp');
                $record = Booking::where('email_or_phone', $value)->where('otp', $otp)->first();

                if ($record) {

                    $record->update(['status' => '0','is_verified' => true]);

                    return response()->json(['status' => true, 'message' => 'otp match successfully'], 200);

                } else {
                    return response()->json(['status' => false, 'message' => 'Invalid OTP'], 400);
                }

            } else if (filter_var($value, FILTER_VALIDATE_EMAIL)) {

                $value = $request->input('email_or_phone');
                $otp = $request->input('otp');
                 $record = Booking::where('email_or_phone', $value)
                    ->where('otp', $otp)
                    ->where('is_verified', false)
                    ->first();
                    if ($record) {
                        $otpCreationTime = Carbon::parse($record->created_at);
                        $otpExpirationDuration = 10;
                        $otpExpirationTime = $otpCreationTime->addMinutes($otpExpirationDuration);
                        if (now() <= $otpExpirationTime) {
                            $record->update(['status' => '0','is_verified' => true]);
                            $isSend = Mail::to($value)->send(new ReservedMail());
                        if ($isSend) {
                            return response()->json(['status' => true, 'message' => 'OTP matched successfully'], 200);
                        } else {
                            return response()->json(['status' => false, 'message' => 'Failed to send confirmation email'], 400);
                        }
                    } else {
                        return response()->json(['status' => false, 'message' => 'OTP has expired'], 400);
                    }
                } else {
                    return response()->json(['status' => false, 'message' => 'Invalid OTP'], 400);
                }


            }
        } catch (\Exception $e) {
            return response()->json(['status'=>false,'message'=>$e->getMessage()],400);
        }
    }

    public function booked_details(Request $request){

        try{
            $user = $this->Customer;
            $phone = $user->phone;
            $email = $user->email;
            $booked_list = Booking::where('email_or_phone',$phone)->orwhere('email_or_phone',$email)->orderBy('booking_date', 'asc')->orderBy('booking_time', 'asc')->get();
            $today = Carbon::now()->format('Y-m-d H:i:s');
            $data = [];
            foreach($booked_list as $book){
                $user_day = $book->booking_date. ' ' . $book->booking_time;
                $type = ($user_day < $today)? "Expired Slots": "Upcoming Slots";
                $book->status = ($type == "Expired Slots") && ($book->status == '0' || $book->status == '1')?'5':$book->status;
                $book->status = $this->status_value[$book->status];
                $data[] = [
                    'id' => $book->id,
                    'bookingId' => $book->bookingId,
                    'location' => $book->location,
                    'branch_id' => $book->branch_id,
                    'seats' => $book->seats,
                    'status' => $book->status,
                    'booking_date' => $book->booking_date,
                    'booking_time' => $book->booking_time,
                    'customize' => $book->special,
                    'name' => $book->name,
                    'email_or_phone' => $book->email_or_phone,
                    'type' => $type,
                    'isRated' => false,
                    'rating' => null
                ];
            }
            return response()->json(['status' => true, 'data' => $data, 'message' => 'Booked List'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }

    }

    public function cancel_booking(Request $request){

        $validator = Validator::make($request->all(), [
            'bookingId' => 'required',
            'reason' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try{
            $bookedData = Booking::where('bookingId',$request->bookingId)->first();
            if($bookedData){
                $cancelBooking = Booking::find($bookedData->id);
                $cancelBooking->status = '3';
                $cancelBooking->message = $request->message;
                $cancelBooking->save();
                Mail::to($cancelBooking->email_or_phone)->send(new SeatUserCancelled());
                $data = [
                    'id' => $cancelBooking->id,
                    'bookingId' => $cancelBooking->bookingId,
                    'location' => $cancelBooking->location,
                    'branch_id' => $cancelBooking->branch_id,
                    'seats' => $cancelBooking->seats,
                    'status' => $this->status_value[$cancelBooking->status],
                    'booking_date' => $cancelBooking->booking_date,
                    'booking_time' => $cancelBooking->booking_time,
                    'customize' => $cancelBooking->special,
                    'name' => $cancelBooking->name,
                    'reason' => $cancelBooking->message,
                    'email_or_phone' => $cancelBooking->email_or_phone
                ];
            }
            return response()->json(['status' => true, 'data' => $data, 'message' => 'Your Reservation has been Cancelled Successfully'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()],400);
        }
    }


}
