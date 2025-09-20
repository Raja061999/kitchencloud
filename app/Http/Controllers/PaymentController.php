<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\Web\PaymentInterface;

class PaymentController extends Controller
{
    private $service;


    public function __construct(PaymentInterface $service){
        $this->service = $service;
    }
    public function payment(Request $request)
    {
        $response = $this->service->payment($request);
        return $response;
    }

    public function success()
    {
        $response = $this->service->success();
        return $response;
    }

    public function fail()
    {
        $response = $this->service->fail();
        return $response;
    }
}
