<?php

namespace App\Interfaces\Admin;

interface CouponInterface{

    public function add_new($request);
    public function store($request);
    public function edit($id);
    public function update($request, $id);
    public function status($id,$status);
    public function delete($request);


}
