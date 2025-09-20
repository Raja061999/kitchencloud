<?php

namespace App\Interfaces\Admin;

interface PermissionInterface{
    public function index($request);
    public function create();
    public function store($request);
    public function edit($id);
    public function update($id,$request);
    public function destroy($id);
}
