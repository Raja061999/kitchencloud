<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\Web\PaystackInterface;


class PaystackController extends Controller
{
    private $PaystackInterface;
    public function __construct(PaystackInterface $PaystackInterface)
    {

        $this->PaystackInterface = $PaystackInterface;
    }
    public function redirectToGateway(Request $request)
    {
        $response = $this->PaystackInterface->redirectToGateway($request);
        return $response;
    }

    public function handleGatewayCallback()
    {
        $response = $this->PaystackInterface->handleGatewayCallback();
        return $response;
    }
}
