<?php

namespace App\Http\Controllers;

use App\Interfaces\Web\FlutterwaveInterface;


class FlutterwaveController extends Controller
{

    private $FlutterwaveInterface;
    public function __construct(FlutterwaveInterface $FlutterwaveInterface)
    {

        $this->FlutterwaveInterface = $FlutterwaveInterface;
    }

    public function initialize()
    {
        $response = $this->FlutterwaveInterface->initialize();
        return $response;
    }

    public function callback()
    {
        $response = $this->FlutterwaveInterface->callback();
        return $response;
    }
}
