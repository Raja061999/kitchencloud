<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface PaymobInterface{

    public function credit();
    public function getToken();
    public function createOrder($token);
    public function getPaymentToken($order,$token);
    public function cURL($url, $json);
    public function GETcURL($url);
    public function callback(Request $request);
}

