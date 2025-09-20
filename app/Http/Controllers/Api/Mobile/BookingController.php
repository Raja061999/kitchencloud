<?php

namespace App\Http\Controllers\Api\Mobile;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Model\CustomerLoginActivity;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Mail\SeatUserCancelled;
use App\Rules\EqualSingleImage;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use App\Http\Resources\Core;
use Illuminate\Support\Str;
use App\Mail\sendOtpMailer;
use App\Model\Customer;
use App\Model\Booking;
use App\Model\Branch;
use Carbon\Carbon;
use Auth;


class BookingController extends Controller
{
    private $Customer;
    public function __construct(
        private CustomerLoginActivity $customerLoginActivity,
        private Branch $branch,
        private Core $core
    ) {
        $this->core = $core;
        $this->Customer = Auth::guard('apkUser')->user();
        $this->status_value = ['0' => 'Pending', '1' => 'Reserved', '2' => 'Rejected', '3' => 'Cancelled', '4' => 'Reserved', '5' => 'Expired'];
    }


    /**
     * @OA\Get(
     * path="/api/mobile/user/getUserInfo",
     * summary="Get User Information",
     * description="Get user details",
     * operationId="user_details",
     * tags={"Get User Information"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="User Details"
     *     ),
     *  @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     *   )
     */
    public function user_details(Request $request)
    {
        try {
            $this->Customer->image = empty($this->Customer->image) ? $this->Customer->image : env('IMAGE_URL') . $this->Customer->image;
            return response()->json(['status' => true, 'data' => $this->Customer, 'message' => 'User Details'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }

    public function branch_details(Request $request)
    {
        try {
            $branches = $this->branch->where('status', 1)->get();
            $data = [];
            foreach ($branches as $branch) {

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
                    "image" => empty($branch->image) ? $branch->image : env('IMAGE_URL') . $branch->image,
                    "phone" => $branch->phone,
                    "Weekday_op_time" => $branch->Weekday_op_time,
                    "Weekday_cl_time" => $branch->Weekday_cl_time,
                    "Weekend_op_time" => $branch->Weekend_op_time,
                    "Weekend_cl_time" => $branch->Weekend_cl_time,
                ];

            }
            return response()->json(
                [
                    'status' => true,
                    'data' => $data,
                    'message' => 'Branch List',
                ],
                200
            );
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
   /**
     * @OA\Post(
     *     path="/api/mobile/user/getOtp",
     *     operationId="user_verify",
     *     tags={"Edit User Information"},
     *     summary="Get OTP for edit user's email and phone number",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="User Credentials",
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string",format="email"),
     *             @OA\Property(property="phone", type="integer"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OTP Send to email"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */
    public function user_verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['email', Rule::unique('customers', 'email')->ignore($this->Customer->id)],
            'phone' => ['numeric', 'digits:10', Rule::unique('customers', 'phone')->ignore($this->Customer->id)],
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }
        try {
            $random = rand(1000, 9999);
            // user if enters email
            if ($request->filled('email')) {
                $mail = new sendOtpMailer($random);
                if ($request->email == $this->Customer->email && $this->Customer->is_email_verified == '1') {
                    [$msg, $status] = ["Entered same Email", false];
                } else {
                    [$msg, $status] = (Mail::to($request->email)->send($mail)) ? ["OTP Send to email", true] : ["Error sending OTP to email", false];
                    if ($status) {
                        $this->Customer->update(['alter_data' => $request->email, 'otp' => $random]);
                    }
                }
            }
            // user if enters phone
            else if ($request->filled('phone')) {
                [$msg, $status] = ["Not Configured yet, Please enter Email instead", false];
            }
            // user if enters nothing
            else {
                [$msg, $status] = ["Enter Email or Phone", false];
            }
            return response()->json(['status' => $status, 'message' => $msg], ($status == true) ? 200 : 400);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/user/verifyOtp",
     *     operationId="verfication_check",
     *     tags={"Edit User Information"},
     *     summary="Verify user's email or phone number with otp",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="User Credentials and otp",
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string",format="email"),
     *             @OA\Property(property="phone", type="integer"),
     *             @OA\Property(property="otp", type="integer",format="number"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OTP verified"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */

    public function verfication_check(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'email',
            'phone' => 'numeric|digits:10',
            'otp' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }
        try {

            $verifyTaget = $request->filled('email') ? 'email' : ($request->filled('phone') ? 'phone' : false);
            $updatede_at = $this->Customer->updated_at;
            $diffMinutes = Carbon::now()->diffInMinutes($updatede_at);
            if ($verifyTaget) {
                if ($diffMinutes > 30) {
                    [$msg, $status] = ["OTP Expired please reverify again", false];
                }
                if ($this->Customer->otp == $request->otp && (isset($status) ? $status : true)) {
                    [$msg, $status] = ["OTP verified", true];
                    if ($status) {
                        $this->Customer->$verifyTaget = $request->$verifyTaget;
                        $this->Customer->save();
                    }
                } else {
                    [$msg, $status] = [!isset($msg) ? 'OTP mismatch' : $msg, false];
                }
            } else {
                [$msg, $status] = ["Please enter email or phone to verify", false];
            }
            return response()->json(['status' => $status, 'message' => $msg], ($status == true) ? 200 : 400);

        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
       /**
     * @OA\Post(
     *     path="/api/mobile/user/editUser",
     *     operationId="user_edit",
     *     tags={"Edit User Information"},
     *     summary="Update User Details",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="User detail fields",
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *             @OA\Property(property="email", type="string",format="email"),
     *             @OA\Property(property="phone", type="integer"),
     *             @OA\Property(property="username", type="string"),
     *             @OA\Property(property="image", type="file"),
     *         )
     * )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User Updated Successfully"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */
    public function user_edit(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'username' => 'regex:/^[A-Za-z\s]+$/|min:3|max:21',
            'image' => ['image', new EqualSingleImage, 'max:1024'],
            'email' => ['email', Rule::unique('customers', 'email')->ignore($this->Customer->id)],
            'phone' => ['numeric', 'digits:10', Rule::unique('customers', 'phone')->ignore($this->Customer->id)],
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $customer = $this->Customer;
            if ($customer->is_email_verified == "1" && $customer->is_phone_verified == "1") {
                $customer->username = $request->username;
                $customer->email = $request->email;
                $customer->phone = $request->phone;
                $customer->status = "1";
                $user_profile = "user-profile/";
                $customer->image = $request->has('image') ? $this->core->imageStatus($user_profile, $request->file('image')) : $customer->image;
                $customer->save();

                $customer->image = empty($customer->image) ? null : env('IMAGE_URL') . $customer->image;
                return response()->json(
                    [
                        'status' => true,
                        'data' => $this->Customer,
                        'message' => 'User Updated Successfully',
                    ],
                    200
                );
            } else {
                return response()->json(['status' => false, 'message' => 'Email and Phone Number not Verified'], 400);
            }
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/booking/storeBooking",
     *     operationId="StoreBooking",
     *     tags={"Reservation"},
     *     summary="Reserve a table",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="Booking fields",
     *         @OA\JsonContent(
     *             @OA\Property(property="user_id", type="integer"),
     *             @OA\Property(property="branch_id", type="integer"),
     *             @OA\Property(property="booking_date", type="string"),
     *             @OA\Property(property="booking_time", type="string"),
     *             @OA\Property(property="seats", type="integer"),
     *             @OA\Property(property="customize", type="string"),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Booking Created"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid email or phone number / An error occurred "
     *     )
     * )
     */
    public function StoreBooking(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'branch_id' => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'seats' => 'required',
            'customize' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            if(!empty($request->id)){
                $changeStatus = Booking::find($request->id);
                $changeStatus->status = '6';
                $changeStatus->save();
            }
            $bookingDate = Carbon::createFromFormat('d-m-Y', $request->input('booking_date'));

            $request->merge(['booking_date' => $bookingDate->format('Y-m-d')]);

            $user = $this->Customer;
            $location = Branch::find($request->branch_id);
            $request->merge(['name' => $user->username]);
            $request->merge(['location' => $location->name]);
            $request->merge(['email_or_phone' => $user->email]);
            $request->merge(['available' => "0"]);
            if (!empty($request->customize)) {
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
                "customize" => $booked->special == null ? '' : $booked->special,
                "name" => $booked->name,
                "location" => $booked->location,
                "email_or_phone" => $booked->email_or_phone,
                "status" => $this->status_value[$booked->status]
            ];
            return response()->json(['status' => true, 'data' => $data, 'message' => !empty($request->id)?'Rescheduled Successfully':'Booking Confirmed Successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * @OA\Get(
     * path="/api/mobile/booking/bookedList",
     * summary="Booking List",
     * description="Get all the Booking List of customer",
     * operationId="booked_details",
     * tags={"Reservation"},
     * security={{"bearerAuth":{}}},
     *  @OA\Response(
     *         response=200,
     *         description="Booking List"
     *     ),
     *  @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     *   )
     */
    public function booked_details(Request $request)
    {

        try {
            $user = $this->Customer;
            $phone = $user->phone;
            $email = $user->email;
            $booked_list = Booking::where('email_or_phone', $phone)
                                ->orWhere('email_or_phone', $email)
                                ->where('status','!=','6')
                                ->orderBy('booking_date', 'asc')
                                ->orderBy('booking_time', 'asc')
                                ->get();
            $today = Carbon::now()->format('Y-m-d H:i:s');
            $data = [];
            foreach ($booked_list as $book) {
                $user_day = $book->booking_date . ' ' . $book->booking_time;
                $type = ($user_day < $today || !in_array($book->status, ['0', '1'])) ? "Expired Slots" : "Upcoming Slots";
                $book->status = ($type == "Expired Slots") && ($book->status == '0' || $book->status == '1') ? '5' : $book->status;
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
                    'customize' => $book->special == null ? '' : $book->special,
                    'name' => $book->name,
                    'email_or_phone' => $book->email_or_phone,
                    'type' => $type,
                    'isRated' => false,
                    'rating' => null
                ];
            }
            return response()->json(['status' => true, 'data' => $data, 'message' => 'Booking List'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }

    }

        /**
     * @OA\Post(
     *     path="/api/mobile/booking/cancelBooking",
     *     operationId="cancel_booking",
     *     tags={"Reservation"},
     *     summary="Cancel Booked Table",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         description="required fields",
     *         @OA\JsonContent(
     *             @OA\Property(property="bookingId", type="string"),
     *             @OA\Property(property="reason", type="string"),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Your Reservation has been Cancelled Successfully"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="No Reservation data found / An error occurred "
     *     )
     * )
     */
    public function cancel_booking(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'bookingId' => 'required',
            'reason' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $bookedData = Booking::where('bookingId', $request->bookingId)->first();
            $data=[];
            if ($bookedData) {
                $cancelBooking = Booking::find($bookedData->id);
                $cancelBooking->status = '3';
                $cancelBooking->message = $request->reason;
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
                return response()->json(['status' => true, 'data' => $data, 'message' => 'Your Reservation has been Cancelled Successfully'], 200);
            }else{
                return response()->json(['status' => false, 'data' => $data, 'message' => 'No Reservation data found'], 400);
            }

        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
}
