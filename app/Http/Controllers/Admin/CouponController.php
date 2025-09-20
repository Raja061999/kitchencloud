<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Coupon;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Admin\CouponRepository;
use App\Http\Requests\Admin\CouponRequest;


class CouponController extends Controller
{
    private $service;
    public function __construct(
        private Coupon $coupon, CouponRepository $service
    ){
        $this->service=$service;
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function add_new(Request $request)
    {
                $response = $this->service->add_new($request);
                  return $response;

    }

    public function store(CouponRequest $request)
    {
                  $response = $this->service->store($request);
                  return $response;
    }

    public function edit($id)
    {
        $response=$this->service->edit($id);
        return $response;
    }

    public function update(CouponRequest $request, $id)
    {
         $response=$this->service->update($request,$id);
        return $response;

    }

    public function status($id,$status)
    {
        $response = $this->service->status($id,$status);
        return $response;
    }

    public function delete(Request $request)
    {
         $response = $this->service->delete($request);
        return $response;

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function details(Request $request): JsonResponse
    {
        $coupon = $this->coupon->find($request->id);

        return response()->json([
            'view' => view('admin-views.coupon.details', compact('coupon'))->render(),
        ]);
    }

}
