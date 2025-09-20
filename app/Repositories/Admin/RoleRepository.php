<?php

namespace App\Repositories\Admin;


use App\Interfaces\Admin\RoleInterface;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\CentralLogics\Helpers;
use App\Http\Resources\Core;


class RoleRepository implements RoleInterface
{

    private $role;
    private $permission;
    private $helpers;
    public $core;
    public function __construct(Role $role, Permission $permission, Core $core, Helpers $helpers)
    {
        $this->role = $role;
        $this->permission = $permission;
        $this->core = $core;
        $this->helpers = $helpers;
    }
    public function index($request)
    {
        $search = $request['search'];
        $query = $this->role->with('permissions');
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $query = $query->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('name', 'like', "%{$value}%")
                        ->orWhereHas('permissions', function ($query) use ($value) {
                            $query->where('name', 'like', "%{$value}%");
                        });
                }
            });
            $query_param = ['search' => $request['search']];
        } else {
            $query_param = [];
        }

        $roles = $query->orderBy('id', 'desc')->paginate($this->helpers->getPagination())->appends($query_param);
        return view('admin-views.Role.index', compact('roles'));
    }

    public function create()
    {
        $permissions = $this->permission->select('id', 'name')->get();
        return view('admin-views.Role.create', compact('permissions'));
    }

    public function store($request)
    {
        try {
            $userWithRole = array_merge($request->all(), ['guard_name' => 'admin']);
            $admin = $this->role->create($userWithRole);
            $permissions = $this->permission->whereIn('id', $request['permissions'])->get();

            $admin->syncPermissions($permissions);
            if ($admin) {
                return $this->core->toastr(\App\CentralLogics\translate('Role Created!'), 'success', 'admin.permission.role.index');
            } else {
                return $this->core->toastr(\App\CentralLogics\translate('Role Not Created!'), 'error');
            }
        } catch (\Exception $e) {
            return $this->core->toastr(\App\CentralLogics\translate($e->getMessage()), 'error');
        }
    }
    public function show($id)
    {
        try {
            $role = $this->role->with('permissions')->findOrFail($id);
            return view('admin-views.Role.show', compact('role'));
        } catch (\Exception $e) {
            return response()->json(['Error' => $e->getMessage()]);
        }
    }
    public function edit($id)
    {
        try {
            $role = $this->role->with('permissions')->findOrFail($id);
            $permissions = $this->permission->select('id', 'name')->get();
            return view('admin-views.Role.edit', compact('role', 'permissions'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    public function update($request, $id)
    {
        try {
            $role = $this->role->findOrFail($id);
            $role->name = $request->name;
            $role->save();
            $permissions = $this->permission->whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
            return $this->core->toastr(\App\CentralLogics\translate('role and permission updated'), 'success', 'admin.permission.role.index');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
    public function destroy($id)
    {
        try {
            $role = $this->role->findOrFail($id);
            $role->permissions()->detach();
            $role->delete();
            if ($role) {
                return $this->core->toastr(\App\CentralLogics\translate('Role Deleted!'));
            } else {
                return $this->core->toastr(\App\CentralLogics\translate('Role Delete Failed!'), 'error');
            }
        } catch (\Exception $e) {
            return response()->json(['Error' => $e->getMessage()]);

        }
    }
}
