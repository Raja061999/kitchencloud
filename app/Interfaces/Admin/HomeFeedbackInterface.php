<?php

namespace App\Interfaces\Admin;

interface HomeFeedbackInterface{

    public function index($request);
    public function homefeedback($request);
    public function status($request);
    public function store($request);

}
