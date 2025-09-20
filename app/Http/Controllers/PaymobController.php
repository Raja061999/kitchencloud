<?php

namespace App\Http\Controllers;

use App\Interfaces\Web\PaymobInterface;
use Illuminate\Http\Request;


class PaymobController extends Controller
{
    private $PaymobInterface;
    public function __construct(PaymobInterface $PaymobInterface)
    {

        $this->PaymobInterface = $PaymobInterface;
    }
    public function credit()
    {
        $response = $this->PaymobInterface->credit();
        return $response;
    }

    public function getToken()
    {
        $response = $this->PaymobInterface->getToken();
        return $response;
    }

    public function createOrder($token)
    {
        $response = $this->PaymobInterface->createOrder();
        return $response;
    }

    public function getPaymentToken($order, $token)
    {
        $response = $this->PaymobInterface->getPaymentToken($order,$token);
        return $response;
    }

    public function callback(Request $request)
    {
        $response = $this->PaymobInterface->callback($request);
        return $response;
    }
}
