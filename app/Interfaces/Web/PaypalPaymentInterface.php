<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface PaypalPaymentInterface{

    public function payWithpaypal(Request $request);
    public function getPaymentStatus(Request $request);
}
