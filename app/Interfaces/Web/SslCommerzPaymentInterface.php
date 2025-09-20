<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface SslCommerzPaymentInterface{

    public function index(Request $request);
    public function success(Request $request);
    public function fail(Request $request);
    public function cancel(Request $request);
    public function ipn(Request $request);
}
