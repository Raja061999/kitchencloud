<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface PaystackInterface{

    public function redirectToGateway(Request $request);
    public function handleGatewayCallback();
}
