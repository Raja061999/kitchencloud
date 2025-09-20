<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Model\BusinessSetting;
use App\Model\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Charge;
use Stripe\Stripe;
use App\Interfaces\Web\StripePaymentInterface;


class StripePaymentController extends Controller
{

    private $StripePaymentInterface;
    public function __construct(StripePaymentInterface $StripePaymentInterface)
    {
        $this->StripePaymentInterface = $StripePaymentInterface;
    }

    public function payment_process_3d()
    {
        $response = $this->StripePaymentInterface->payment_process_3d();
        return $response;
    }

    public function success()
    {
        $response = $this->StripePaymentInterface->success();
        return $response;
    }

    public function fail()
    {
        $response = $this->StripePaymentInterface->fail();
        return $response;
    }
}
