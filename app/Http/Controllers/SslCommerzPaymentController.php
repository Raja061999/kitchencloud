<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Library\SslCommerz\SslCommerzNotification;
use App\Model\Order;
use Brian2694\Toastr\Facades\Toastr;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Interfaces\Web\SslCommerzPaymentInterface;

class SslCommerzPaymentController extends Controller
{
    private $SslCommerzPaymentInterface;
    public function __construct(SslCommerzPaymentInterface $SslCommerzPaymentInterface){
        $this->SslCommerzPaymentInterface = $SslCommerzPaymentInterface;
    }

    public function index(Request $request)
    {
        $response = $this->SslCommerzPaymentInterface->index($request);
        return $response;
    }

    public function success(Request $request)
    {
        $response = $this->SslCommerzPaymentInterface->success($request);
        return $response;
    }

    public function fail(Request $request)
    {
        $response = $this->SslCommerzPaymentInterface->fail($request);
        return $response;
    }

    public function cancel(Request $request)
    {
        $response = $this->SslCommerzPaymentInterface->cancel($request);
        return $response;
    }

    public function ipn(Request $request)
    {
        $response = $this->SslCommerzPaymentInterface->ipn($request);
        return $response;
    }

}
