<?php

namespace App\Repositories\Admin;



use App\Http\Resources\Core;
use App\Interfaces\Admin\AuthenticationInterface;
use App\CentralLogics\Helpers;

class AuthenticationRepository implements AuthenticationInterface
{

    private $auth;

    public $core;

    public function __construct(Core $core)
    {
        $this->core = $core;
        $this->auth = auth('admin');
    }

    public function login($request)
    {
        //recaptcha validation
        // $recaptcha = Helpers::get_business_settings('recaptcha');

        // if (isset($recaptcha) && $recaptcha['status'] == 1) {
        //     $request->validate([
        //         'g-recaptcha-response' => [
        //             function ($attribute, $value, $fail) {
        //                 $secret_key = Helpers::get_business_settings('recaptcha')['secret_key'];
        //                 $response = $value;
        //                 $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . $secret_key . '&response=' . $response;
        //                 $response = \file_get_contents($url);
        //                 $response = json_decode($response);
        //                 if (!$response->success) {
        //                     $fail(\App\CentralLogics\translate('ReCAPTCHA Failed'));
        //                 }
        //             },
        //         ],
        //     ]);
        // } else {
            if (strtolower($request->default_captcha_value) != strtolower(Session('default_captcha_code'))) {
                session()->forget('default_captcha_code');
                return back()->withErrors(\App\CentralLogics\translate('Captcha Failed'));
            }
        // }

        if (session()->has('default_captcha_code')) {
            session()->forget('default_captcha_code');
        }

        if ($this->auth->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->back()->withInput($request->only('email', 'remember'))
            ->withErrors(['Credentials does not match.']);
    }

}