<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\Web\BkashPaymentInterface;

class BkashPaymentController extends Controller
{

    private $BkashPaymentInterface;
    public function __construct(BkashPaymentInterface $BkashPaymentInterface)
    {
        $this->BkashPaymentInterface = $BkashPaymentInterface;
    }

    public function getToken()
    {
        $response = $this->BkashPaymentInterface->getToken();
        return $response;
    }

    public function createPayment(Request $request)
    {
        $response = $this->BkashPaymentInterface->createPayment($request);
        return $response;
    }

    public function executePayment(Request $request)
    {
        $response = $this->BkashPaymentInterface->executePayment($request);
        return $response;
    }

    public function queryPayment(Request $request)
    {
        $response = $this->BkashPaymentInterface->queryPayment($request);
        return $response;
    }

    public function bkashSuccess(Request $request)
    {
        $response = $this->BkashPaymentInterface->bkashSuccess($request);
        return $response;
    }
}
