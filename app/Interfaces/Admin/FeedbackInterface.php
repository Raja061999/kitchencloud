<?php

namespace App\Interfaces\Admin;

interface FeedbackInterface{

    public function index($request);
    public function edit($request,$id);
    public function update($request,$id);
    public function feedback($request);
    public function destroy($id);
    public function store($request);

}
