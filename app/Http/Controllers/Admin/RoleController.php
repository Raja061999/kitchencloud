<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Core;
use Illuminate\Http\Request;
use App\Interfaces\Admin\RoleInterface;
use App\Http\Requests\Admin\RoleRequest;
class RoleController extends Controller
{

    protected $role;
    public function __construct(RoleInterface $role,public Core $core){
        $this->role = $role;
    }

    public function index(Request $request)
    {
        $this->core->global_gate('roles_list_page_access');
        $response=$this->role->index($request);
        return $response;
    }

    public function create()
    {
        $this->core->global_gate('add_roles_access');
        $response=$this->role->create();
        return $response;
    }

    public function store(RoleRequest $request)
    {
        $response=$this->role->store($request);
        return $response;
    }

    public function show($id)
    {
        $response=$this->role->show($id);
        return $response;
    }

    public function edit($id)
    {
        $this->core->global_gate('edit_roles_access');
        $response=$this->role->edit($id);
        return $response;
    }

    public function update(RoleRequest $request, $id)
    {
        $response=$this->role->update($request,$id);
        return $response;
    }

    public function destroy($id)
    {
        $response=$this->role->destroy($id);
        return $response;
    }
}
