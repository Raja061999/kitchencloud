<?php
namespace App\Interfaces\Admin;

interface ProductInterface
{

    public function variant_combination($request);
    public function get_categories($request);
    public function index();
    public function list($request);
    public function search($request);
    public function view($id);
    public function store($request);
    public function edit($id);
    public function status($request);
    public function update($request, $id);
    public function delete($request);
    public function remove_image($id, $name);
    public function bulk_import_data($request);
    public function bulk_export_data();

}