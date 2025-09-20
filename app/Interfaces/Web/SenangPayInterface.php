<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface SenangPayInterface{

    public function return_senang_pay(Request $request);
}
