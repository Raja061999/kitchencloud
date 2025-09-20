<?php

namespace App\Interfaces\Admin;

interface CategoryInterface{

    public function index($request);

    public function sub_index($request);

    public function store($request);

    public function edit($id);

    public function status($request);

    public function update($id,$request);

    public function delete($request);
    //transform products with category and their sub categories
    public function transform_products($products);
    // transform only one product as structured
    public function transform_only_products($products);
    // transform more than one product as structured
    public function transform_only_multiple_products($products);


}
