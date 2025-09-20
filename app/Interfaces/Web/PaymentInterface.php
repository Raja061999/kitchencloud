<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface PaymentInterface{

    public function payment($request);
    public function success();
    public function fail();
}
