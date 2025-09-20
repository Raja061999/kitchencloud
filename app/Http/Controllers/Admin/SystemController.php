<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\SystemInterface;

class SystemController extends Controller
 {
    protected $system;
    public function __construct(SystemInterface $system){
        $this->system = $system;
    }

    public function fcm($id)
    {
           $response=$this->system->fcm($id);
           return $response;
    }

    public function dashboard()
    {
        $reponse=$this->system->dashboard();
        return $reponse;
    }

    public function order_stats(Request $request)
    {
       $response=$this->system->order_stats($request);
       return $response;
    }

    public function order_stats_data()
    {
       $response=$this->system->order_stats_data();
       return $response;
    }

    public function restaurant_data()
    {
       $response=$this->system->restaurant_data();
       return $response;

    }

    public function settings()
    {
       $response=$this->system->settings();
       return $response;

    }

    public function settings_update(Request $request)
    {
       $response=$this->system->settings_update($request);
       return $response;
    }

    public function settings_password_update(Request $request)
    {
        $response=$this->system->settings_password_update($request);
       return $response;

    }

    public function get_earning_statitics(Request $request)
    {
        $response=$this->system->get_earning_statitic($request);
        return $response;
    }

    public function ignore_check_order()
    {
        $response=$this->system->ignore_check_order();
        return $response;
    }
}
