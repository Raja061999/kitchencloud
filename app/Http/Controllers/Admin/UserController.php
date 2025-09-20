<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Admin\UserInterface;
use App\Http\Requests\Admin\UserRequest;
use App\Http\Resources\Core;
class UserController extends Controller
{
    protected $user;
    private $core;
    public function __construct(UserInterface $user,Core $core){
        $this->user = $user;
        $this->core=$core;
    }

    public function index(Request $request)
    {
        $this->core->global_gate('user_list_page_access');

        $response=$this->user->index($request);
        return $response;
    }

    public function create()
    {
        $this->core->global_gate('add_user_access');
        $response=$this->user->create();
        return $response;
    }


    public function store(UserRequest $request)
    {
        $response=$this->user->store($request);
        return $response;
    }

    public function edit($id)
    {
        $response=$this->user->edit($id);
        return $response;
    }

    public function update(UserRequest $request, $id)
    {
        $response=$this->user->update($request,$id);
        return $response;
    }


    public function destroy($id)
    {
        $response=$this->user->destroy($id);
        return $response;
    }
}
