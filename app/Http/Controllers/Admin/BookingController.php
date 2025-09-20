<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BookingRequest;
use Illuminate\Http\Request;
use App\Interfaces\Admin\BookingInterface;
use App\Http\Resources\Core;
class BookingController extends Controller
{
    private $core;

    private $service;

    public function __construct(BookingInterface $service, Core $core){
        $this->service=$service;
        $this->core=$core;
    }

    public function index(Request $request)
    {
        $this->core->global_gate('all_gallery_page_access');

         $response = $this->service->index($request);
        return $response;
    }


    public function changeStatus($id, $status)
    {
        $response = $this->service->changeStatus($id, $status);
        return $response;
    }
    public function create()
    {
       $response = $this->service->create();
        return $response;
    }

    public function fetchData(Request $request, $id, $date, $time, $seats)
    {
        $response=$this->service->fetchData($request, $id, $date, $time, $seats);
        return $response;
    }

    public function store(BookingRequest $request)
    {
        $response=$this->service->store($request);
        return $response;
    }

    public function edit($id)
    {
        $response=$this->service->edit($id);
        return $response;
    }

    public function update(BookingRequest $request, $id)
    {
       $response=$this->service->update($request,$id);
       return $response;
    }

    public function destroy($id)
    {
        $response=$this->service->destroy($id);
        return $response;
    }

    public function incomplete(Request $request){

        $this->core->global_gate('booking_incomplete_page_access');
        $reponse=$this->service->incomplete($request);
        return $reponse;

    }

    public function pending(Request $request){

        $this->core->global_gate('booking_pending_page_access');
        $reponse=$this->service->pending($request);
        return $reponse;

    }

    public function confirmed(Request $request){

        $this->core->global_gate('booking_confirmed_page_access');
         $response=$this->service->confirmed($request);
         return $response;
    }

    public function reschedule(Request $request){

        $this->core->global_gate('booking_reschedule_page_access');
        $reponse=$this->service->reschedule($request);
        return $reponse;

    }

    public function closed(Request $request){
       $response=$this->service->closed($request);
       return $response;
    }

    public function rejected(Request $request){
      $this->core->global_gate('rejected_booking_page_access');
      $response=$this->service->rejected($request);
       return $response;
    }

    public function cancelled(Request $request){
        $this->core->global_gate('cancelled_booking_page_access');
        $response=$this->service->cancelled($request);
       return $response;
    }
}
