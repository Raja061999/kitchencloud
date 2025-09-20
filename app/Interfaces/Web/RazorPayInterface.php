<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface RazorPayInterface{

    public function payWithRazorpay();
    public function payment(Request $request);
}
