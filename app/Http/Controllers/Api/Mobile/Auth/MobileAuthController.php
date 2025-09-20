<?php

namespace App\Http\Controllers\Api\Mobile\Auth;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Model\CustomerLoginActivity;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use App\Mail\sendOtpMailer;
use App\Model\Customer;
use Carbon\Carbon;

class MobileAuthController extends Controller
{
    public function __construct(
        private Customer $customer,
        private CustomerLoginActivity $customerLoginActivity,
    ) {
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/login",
     *     operationId="login",
     *     tags={"Customer Authentication"},
     *     summary="Get OTP for login",
     *     @OA\RequestBody(
     *         required=true,
     *         description="User credential",
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string",format="email"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Otp send to Email"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error sending OTP email"
     *     )
     * )
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $random = rand(1000, 9999);
            $user = $this->customer->where('email', $request->email)->first();

            if ($user) {
                $customer = $this->customer->find($user->id);
                $customer->otp = $random;
                $customer->save();
            } else {
                $customer = $this->customer;
                $customer->email = $request->email;
                $customer->otp = $random;
                $customer->is_email_verified = "1";
                $customer->save();
            }

            $mail = new sendOtpMailer($random);
            $send = Mail::to($request->email)->send($mail);

            if (!$send) {
                return response()->json(['status' => false, 'message' => 'Error sending OTP email'], 400);
            }

            return response()->json(['status' => true, 'message' => 'Otp send to Email'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }
    }
    /**
     * @OA\Post(
     *     path="/api/mobile/loginOtp",
     *     operationId="loginOtp",
     *     tags={"Customer Authentication"},
     *     summary="Verify OTP and Email for login",
     *     @OA\RequestBody(
     *         required=true,
     *         description="User credentials",
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string",format="email"),
     *             @OA\Property(property="otp", type="integer",format="number"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OTP match successfully"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid OTP"
     *     )
     * )
     */
    public function loginOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required | email',
            'otp' => 'required | min:4'
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }
        try {
            $user = $this->customer->where('email', $request->email)
                ->where('otp', $request->otp)->first();

            if ($user) {
                
                if ($user->status == "1") {
                    // return $user;
                    $token = Auth::guard('apkUser')->login($user);
                    $authorization = [
                        'type' => 'bearer',
                        'token' => $token
                    ];
                    $customerLoginActivity = $this->customerLoginActivity;
                    $customerLoginActivity->customer_id = $user->id;
                    $customerLoginActivity->token = $token;
                    $customerLoginActivity->login_time = carbon::now();
                    $customerLoginActivity->save();
                    return response()->json(
                        [
                            'status' => true,
                            'message' => 'OTP match successfully',
                            'user' => (int) $user->status,
                            'data' => $user,
                            'authorization' => $authorization,
                        ],
                        200
                    );
                }
                return response()->json(
                    [
                        'status' => true,
                        'message' => 'OTP match successfully',
                        'user' => (int) $user->status,
                        'data' => $user,
                    ],
                    200
                );
            } else {
                return response()->json(['status' => false, 'message' => 'Invalid OTP'], 400);
            }
        } catch (Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/mobile/userDetails",
     *     operationId="userDetails",
     *     tags={"Customer Authentication"},
     *     summary="Update User Details",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Update user details and get token",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="username", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation Error"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User Update successfully"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */
    public function userDetails(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'username' => 'required|regex:/^[A-Za-z\s]+$/|min:3|max:21',
            'phone' => 'required|numeric|digits:10|unique:customers,phone',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => Helpers::error_processor($validator), 'message' => Helpers::error_mobile_processor($validator)], 422);
        }

        try {
            $customer = $this->customer->find($request->id);
            $customer->username = $request->username;
            $customer->phone = $request->phone;
            $customer->is_phone_verified = "1";
            $customer->status = "1";
            $customer->save();

            if ($customer->status == "1" || $customer->status == 1) {
                $token = Auth::guard('apkUser')->login($customer);
                $authorization = [
                    'type' => 'bearer',
                    'token' => $token
                ];
                $customerLoginActivity = $this->customerLoginActivity;
                $customerLoginActivity->customer_id = $customer->id;
                $customerLoginActivity->token = $token;
                $customerLoginActivity->login_time = carbon::now();
                $customerLoginActivity->save();
            }
            $data = [
                'id' => $customer->id,
                'username' => $customer->username,
                'email' => $customer->email,
                'address' => $customer->address,
                'phone' => $customer->phone,
                'image' => $customer->image,
                'is_active' => $customer->is_active
            ];
            return response()->json(
                [
                    'status' => true,
                    'message' => 'User Update successfully',
                    'user' => (int) $customer->status,
                    'data' => $data,
                    'authorization' => $authorization
                ],
                200
            );
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }

    }
    /**
     * @OA\Post(
     *     path="/api/mobile/logout",
     *     operationId="logout",
     *     tags={"Customer Authentication"},
     *     summary="Logout session and update user logout time",
     * security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Successfully logged out"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="An error occurred"
     *     )
     * )
     */
    public function logout()
    {
        try {
            $customer = Auth::guard('apkUser')->user();
            $customerLoginActivity = CustomerLoginActivity::where('customer_id', $customer->id)->first();
            if ($customerLoginActivity) {
                // return $customerLoginActivity;
                $customerLoginActivity->update(['logout_time' => Carbon::now()]);
                $customerLoginActivity->save();
            }

            Auth::guard('apkUser')->logout();

            return response()->json(['status' => true, 'message' => 'Successfully logged out'], 200);
        } catch (\Exception $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 400);
        }

    }
}



