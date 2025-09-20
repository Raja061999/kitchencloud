<?php

namespace App\Repositories\Admin;

use App\Model\User;
use App\Model\Admin;
use App\Interfaces\Admin\UserInterface;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Mail;
use App\Mail\userCreationMail;
use App\Http\Resources\Core;
class UserRepository implements UserInterface{

    public $user;
    private $core;
    public function __construct(User $user, Core $core){
        $this->user = $user;
        $this->core=$core;
    }

    public function index($request)
    {
        $search = $request['search'];
        $query = Admin::with('roles');
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $query = $query->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('f_name', 'like', "%{$value}%")
                        ->orWhere('l_name', 'like', "%{$value}%")
                        ->orWhere('phone', 'like', "%{$value}%")
                        ->orWhere('email', 'like', "%{$value}%")
                        ->orWhereHas('roles', function ($query) use ($value) {
                            $query->where('name', 'like', "%{$value}%");
                        });
                }
            });
            $query_param = ['search' => $request['search']];
        } else {
            $query_param = [];
        }

        $admins = $query->orderBy('id', 'desc')->paginate($this->core->getPagination())->appends($query_param);
        return view('admin-views.User.index', ['users' => $admins]);
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin-views.User.create',compact('roles'));
    }

    public function store($request)
    {
        try {
            $password = rand(000000,999999);
            $fullName = $request->f_name.' '.$request->l_name;
            $passwordSend = new userCreationMail($password,$fullName);
            $sendMail = Mail::to($request->email)->send($passwordSend);

            $mergedArray = array_merge($request->all(),['password'=>bcrypt($password)]);
            $user = Admin::create($mergedArray);
            $roles = Role::whereIn('id',$request->roles)->get();
            $user->syncRoles($roles);
            if($user){
                return $this->core->toastr('User Created','success','admin.permission.user.index');
            }
            else{
                return $this->core->toastr('User Created failed','error');
            }
        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()]);
        }
    }
    public function edit($id)
    {
        try {
            $user = Admin::with('roles')->findOrFail($id);
            $allRoles = Role::where('guard_name','admin')->get();
            return view('admin-views.User.edit',compact('allRoles','user'));
        } catch (\Exception $e) {
            return response()->json(['error'=>$e->getMessage()]);
        }
    }
    public function update($request,$id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->update($request->all());
            $admin->syncRoles($request->roles);
            return $this->core->toastr('User updated','success','admin.permission.user.index');
        } catch (\Exception $e) {
            return $this->core->toastr($e->getMessage(),'error');
        }
    }
    public function destroy($id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $admin->roles()->detach();
            $admin->delete();
            if($admin){
                return $this->core->toastr('User Deleted!');
            }
            else{
                return $this->core->toastr('User Delete Failed!','error');
            }
            return back();
        } catch (\Exception $e) {
            return response()->json(['Error'=>$e->getMessage()]);

        }
    }
}
