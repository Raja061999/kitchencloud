<?php

namespace App\Interfaces\Admin;

interface AttributeInterface
{

    public function index($request);

    public function store($request);

    public function update($request,$id);

    public function delete($request);


}
