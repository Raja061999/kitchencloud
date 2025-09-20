<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\Web\InternalPointPayInterface;


class InternalPointPayController extends Controller
{

    private $InternalPointPayInterface;
    public function __construct(InternalPointPayInterface $InternalPointPayInterface)
    {
        $this->InternalPointPayInterface = $InternalPointPayInterface;
    }

    public function payment(Request $request)
    {
        $response = $this->InternalPointPayInterface->payment($request);
        return $response;
    }
}
