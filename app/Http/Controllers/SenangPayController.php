<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Model\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Interfaces\Web\SenangPayInterface;

class SenangPayController extends Controller
{
    private $SenangPayInterface;
    public function __construct(SenangPayInterface $SenangPayInterface)
    {

        $this->SenangPayInterface = $SenangPayInterface;
    }

    public function return_senang_pay(Request $request)
    {
        $response = $this->SenangPayInterface->return_senang_pay($request);
        return $response;
    }
}
