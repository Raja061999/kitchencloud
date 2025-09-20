<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\CategoryInterface;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Resources\Core;


class CategoryController extends Controller
{
    private $service;
    public  $core;

    public function __construct(CategoryInterface $service, Core $core)
    {
        $this->service = $service;
        $this->core=$core;
    }

    function index(Request $request)
    {
        $this->core->global_gate('product_create_category_access');

        $response = $this->service->index($request);
        return $response;

    }

    function sub_index(Request $request)
    {
        $this->core->global_gate('product_create_subcategory_access');

        $response = $this->service->sub_index($request);
        return $response;

    }
    function sub_category_index()
    {
        return view('admin-views.category.index');
    }

    function store(CategoryRequest $request)
    {
        $response = $this->service->store($request);
        return $response;
    }

    public function edit($id)
    {
        $response = $this->service->edit($id);
        return $response;
    }

    public function status(Request $request)
    {
        $response = $this->service->status($request);
        return $response;
    }

    public function update(CategoryRequest $request, $id)
    {
        $response = $this->service->update($id, $request);
        return $response;
    }

    public function delete(Request $request)
    {
        $response = $this->service->delete($request);
        return $response;
    }
}
