<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\PermissionInterface;
use Gate;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Core;
use App\Http\Requests\Admin\PermissionRequest;

class PermissionController extends Controller
{
    private $core;
    private $permission;

    public function __construct(PermissionInterface $permission, Core $core){
        $this->permission = $permission;
        $this->core = $core;
    }

    public function index(Request $request)
    {
        $this->core->global_gate('permission_list_page_access');

        $response=$this->permission->index($request);
        return $response;

    }

    public function create()
    {
        $this->core->global_gate('add_permission_access');

        $response=$this->permission->create();
        return $response;

    }

    public function store(PermissionRequest $request)
    {
        $response=$this->permission->store($request);
        return $response;

    }

    public function edit($id)
    {
        $this->core->global_gate('edit_permission_access');

        $response=$this->permission->edit($id);
        return $response;
    }

    public function update($id,Request $request)
    {
        $response=$this->permission->update($id,$request);
        return $response;
    }

    public function destroy($id)
    {
        $response=$this->permission->destroy($id);
        return $response;
    }
}
