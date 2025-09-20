<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface BkashPaymentInterface{

    public function getToken();
    public function createPayment(Request $request);
    public function executePayment(Request $request);
    public function queryPayment(Request $request);
    public function bkashSuccess(Request $request);
}

