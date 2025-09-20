<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface InternalPointPayInterface{

    public function payment(Request $request);
}

