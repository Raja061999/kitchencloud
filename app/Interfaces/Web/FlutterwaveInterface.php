<?php

namespace App\Interfaces\Web;

use Illuminate\Http\Request;

interface FlutterwaveInterface{

    public function initialize();
    public function callback();
}

