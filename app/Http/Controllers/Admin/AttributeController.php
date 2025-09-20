<?php

namespace App\Http\Controllers\Admin;

use App\Interfaces\Admin\AttributeInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AttributeRequest;
use Illuminate\Http\Request;
use App\Http\Resources\Core;
class AttributeController extends Controller
{
    private $service;
    private $core;

    public function __construct(AttributeInterface $service,Core $core) {
        $this->service = $service;
        $this->core =$core;
    }

    function index(Request $request)
    {
        $this->core->global_gate('view_attribute_table_access');

        $response = $this->service->index($request);
        return $response;
    }

    public function store(AttributeRequest $request)
    {

        $reponse = $this->service->store($request);
        return $reponse;
    }

    public function edit($id)
    {
        $attribute = $this->service->attribute->withoutGlobalScopes()->with('translations')->find($id);
        return view('admin-views.attribute.edit', compact('attribute'));
    }

    public function update(AttributeRequest $request, $id)
    {
        $response = $this->service->update($request,$id);
        return $response;
    }

    public function delete(Request $request)
    {
        $response = $this->service->delete($request);
        return $response;
    }
}
