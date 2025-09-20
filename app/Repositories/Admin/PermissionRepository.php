<?php

namespace App\Repositories\Admin;


use App\Interfaces\Admin\PermissionInterface;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\Core;

class PermissionRepository implements PermissionInterface
{
    private $core;
    private $permission;
    private $columns;
    public function __construct(Permission $permission, Core $core)
    {
        $this->core = $core;
        $this->columns = ['name'];
        $this->permission = $permission;
    }
    public function index($request)
    {
        try {
            $search = $request['search'];
            $permissions = $this->core->search($request, $this->permission, $this->columns);
            return view('admin-views.Permission.index', compact('permissions', 'search'));
        } catch (\Exception $e) {
            return $this->core->message(false, $e->getMessage(), 400);
        }
    }
    public function create()
    {
        return view('admin-views.Permission.create');
    }
    public function store($request)
    {
        try {
            $permissionData = array_merge($request->all(), ['guard_name' => 'admin']);
            $Permission = $this->permission->create($permissionData);
            if ($Permission) {
                return $this->core->toastr($this->core->translate('Permission Added !!'), 'success', 'admin.permission.permission.index');
            }
        } catch (\Exception $e) {
            return $this->core->message(false, $e->getMessage(), 400);
        }
    }
    public function edit($id)
    {
        $permission = $this->permission->findOrFail($id);
        return view('admin-views.Permission.edit', compact('permission'));
    }
    public function update($id, $request)
    {
        try {
            $this->permission->findOrFail($id)->update($request->all());
            return $this->core->toastr($this->core->translate('Permission updated!'));

        } catch (\Throwable $th) {
            return back()->with('error', 'An error occurred while updating the permission.');
        }
    }
    public function destroy($id)
    {
        try {

            if ($this->permission->findorFail($id)->delete()) {

                return $this->core->toastr($this->core->translate('Permission Removed!'), 'success', 'admin.permission.permission.index');

            } else {
                return $this->core->toastr($this->core->translate('Failed to Remove Permission!'), 'error', 'admin.permission.permission.index');
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

}
