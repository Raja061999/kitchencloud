<?php

namespace App\Interfaces\Admin;

interface UserInterface{

    public function index($request);
    public function create();
    public function store($request);
    public function edit($id);
    public function update($request,$id);
    public function destroy($id);
}
