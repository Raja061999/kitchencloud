<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\GalleryRequest;
use App\Interfaces\Admin\GalleryInterface;
use App\Http\Resources\Core;


class GalleryController extends Controller
{

    //Category
    private $galleryinterface;
    public $core;

    public function __construct(GalleryInterface $galleryinterface,Core $core)
    {
        $this->galleryinterface = $galleryinterface;
        $this->core=$core;
    }

    function index(Request $request)
    {
        $this->core->global_gate('gallery_view_page_access');

        $response = $this->galleryinterface->index($request);
        return $response;
    }

    public function edit($id)
    {
        $response = $this->galleryinterface->edit($id);
        return $response;
    }

    public function update(Request $request, $id)
    {
        $response = $this->galleryinterface->update($request, $id);
        return $response;
    }

    public function store(Request $request)
    {
        $response = $this->galleryinterface->store($request);
        return $response;

    }

    public function status(Request $request)
    {
        $response = $this->galleryinterface->status($request);
        return $response;

    }

    public function delete(Request $request)
    {
        $response = $this->galleryinterface->delete($request);
        return $response;
    }

    function sub_index(Request $request)
    {
        $this->core->global_gate('gallery_view_page_access');

        $response = $this->galleryinterface->sub_index($request);
        return $response;
    }

    public function save(GalleryRequest $request)
    {
        $response = $this->galleryinterface->save($request);
        return $response;

    }

    public function edit_gallery($id)
    {
        $response = $this->galleryinterface->edit_gallery($id);
        return $response;
    }

    public function update_gallery(GalleryRequest $request, $id)
    {
        $response = $this->galleryinterface->update_gallery($request, $id);
        return $response;
    }

    public function remove_image($id, $name)
    {
        $response = $this->galleryinterface->remove_image($id, $name);
        return $response;
    }

    public function delete_gallery(Request $request)
    {
        $response = $this->galleryinterface->delete_gallery($request);
        return $response;
    }

}
