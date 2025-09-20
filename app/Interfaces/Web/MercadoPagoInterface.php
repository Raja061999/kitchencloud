<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface MercadoPagoInterface{

    public function index(Request $request);
    public function make_payment(Request $request);
    public function get_test_user(Request $request);
}

