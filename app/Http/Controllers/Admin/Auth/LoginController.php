<?php

namespace App\Http\Controllers\Admin\Auth;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AuthRequest;
use Illuminate\Http\Request;
use App\Interfaces\Admin\AuthenticationInterface;

class LoginController extends Controller
{
    private $service;
    public function __construct( AuthenticationInterface $service )
    {
        $this->middleware('guest:admin', ['except' => ['logout']]);
        $this->service = $service;
    }

    public function captcha($tmp)
    {
       $this->service->core->newCaptcha($tmp);
    }

    public function login()
    {
        return view('admin-views.auth.login');
    }

    public function verifyUser(AuthRequest $request)
    {

        $response= $this->service->login($request);
        return $response;
    }

    public function logout(Request $request)
    {
        auth()->guard('admin')->logout();
        return redirect()->route('admin.auth.login');
    }
}
