<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use MercadoPago\SDK;
use MercadoPago\Payment;
use MercadoPago\Payer;
use App\Model\Order;
use App\CentralLogics\Helpers;
use App\Interfaces\Web\MercadoPagoInterface;

class MercadoPagoController extends Controller
{

    private $MercadoPagoInterface;
    public function __construct(MercadoPagoInterface $MercadoPagoInterface)
    {

        $this->MercadoPagoInterface = $MercadoPagoInterface;
    }

    public function index(Request $request)
    {
        $response = $this->MercadoPagoInterface->index($request);
        return $response;
    }
    public function make_payment(Request $request)
    {
        $response = $this->MercadoPagoInterface->make_payment($request);
        return $response;

    }

    public function get_test_user(Request $request)
    {
        $response = $this->MercadoPagoInterface->get_test_user($request);
        return $response;

    }
}
