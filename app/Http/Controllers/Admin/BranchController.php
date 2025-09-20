<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Interfaces\Admin\BranchInterface;
use App\Http\Resources\Core;
use App\Http\Requests\Admin\BranchRequest;

class BranchController extends Controller
{
    private $branchInterface;
    public function __construct(BranchInterface $branchInterface,Core $core)
    {
        $this->branchInterface = $branchInterface;
        $this->core=$core;
    }

    public function index(Request $request): View|Factory|Application
    {
         $this->core->global_gate('add_new_branch_setup_page_access');
        return view('admin-views.branch.index');
    }

    public function list(Request $request): Factory|View|Application
    {
        $this->core->global_gate('branch_setup_list_page_access');
        $search = $request['search'];
        $branches = $this->branchInterface->list($request);
        $image_path = env('IMAGE_URL');
        return view('admin-views.branch.list', compact('image_path', 'branches', 'search'));
    }

    public function store(BranchRequest $request)
    {
        $response = $this->branchInterface->store($request);
        return $response;
    }

    public function edit($id): View|Factory|Application
    {
        $response = $this->branchInterface->edit($id);
        return $response;
    }

    public function update(BranchRequest $request)
    {
        $response = $this->branchInterface->update($request);
        return $response;
    }

    public function delete(Request $request): RedirectResponse
    {
        $response = $this->branchInterface->delete($request);
        return $response;
    }
}
