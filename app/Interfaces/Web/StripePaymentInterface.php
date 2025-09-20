<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface StripePaymentInterface{

    public function payment_process_3d();
    public function success();
    public function fail();
}
