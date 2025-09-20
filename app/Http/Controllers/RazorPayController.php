<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\Web\RazorPayInterface;

class RazorPayController extends Controller
{
    private $RazorPayInterface;
    public function __construct(RazorPayInterface $RazorPayInterface)
    {

        $this->RazorPayInterface = $RazorPayInterface;
    }
    public function payWithRazorpay()
    {
        $response = $this->RazorPayInterface->payWithRazorpay();
        return $response;

    }

    public function payment(Request $request)
    {
        $response = $this->RazorPayInterface->payment($request);
        return $response;
    }

}
