<?php
namespace App\Interfaces\Admin;

interface BookingInterface{


    public function index($request);

    public function create();

    public function changeStatus($id,$status);


    public function fetchData( $request, $id, $date, $time, $seats);

    public function store( $request);


    public function edit($id);


    public function update($request, $id);


    public function destroy($id);

    public function incomplete($request);

    public function pending($request);

    public function confirmed($request);

    public function closed($request);

    public function rejected($request);

    public function cancelled($request);


}
