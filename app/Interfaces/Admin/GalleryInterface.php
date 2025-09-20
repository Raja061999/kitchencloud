<?php
namespace App\Interfaces\Admin;

interface GalleryInterface
{

    public function index($request); // Gallary index page
    public function edit($id); 
    public function update($request, $id);
    public function store($request);
    public function status($request);
    public function delete($request);
    public function sub_index($request);
    public function save($request);
    public function edit_gallery($id);
    public function update_gallery($request, $id);
    public function remove_image($id, $name);
    public function delete_gallery($request);


}
