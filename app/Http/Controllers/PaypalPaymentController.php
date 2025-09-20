<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Common\PayPalModel;
use PayPal\Rest\ApiContext;
use App\Interfaces\Web\PaypalPaymentInterface;

class PaypalPaymentController extends Controller
{

    private $PaypalPaymentInterface;
    public function __construct(PaypalPaymentInterface $PaypalPaymentInterface)
    {
        $this->PaypalPaymentInterface = $PaypalPaymentInterface;
        $paypal_conf = Config::get('paypal');
        $this->_api_context = new ApiContext(new OAuthTokenCredential(
                $paypal_conf['client_id'],
                $paypal_conf['secret'])
        );
        $this->_api_context->setConfig($paypal_conf['settings']);
    }

    public function payWithpaypal(Request $request)
    {
        $response = $this->PaypalPaymentInterface->payWithpaypal($request);
        return $response;
    }

    public function getPaymentStatus(Request $request)
    {
        $response = $this->PaypalPaymentInterface->getPaymentStatus($request);
        return $response;
    }
}
