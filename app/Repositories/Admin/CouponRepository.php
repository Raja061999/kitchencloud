<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\CouponInterface;
use App\Model\Coupon;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\Core;




class CouponRepository implements CouponInterface
{
    private $coupon;
    private $core;
    public function __construct(Coupon $coupon, Core $core)
    {
          $this->coupon=$coupon;
          $this->core = $core;
    }

    public function add_new($request)
    {
        $search = $request['search'];
        $coupons=$this->core->search($request,$this->coupon, ['title', 'code']);
        return view('admin-views.coupon.index', compact('coupons', 'search'));
    }

    public function store($request)
    {
        $request->validate([
            'code' => 'required',
            'title' => 'required',
            'start_date' => 'required',
            'expire_date' => 'required',
            'discount' => 'required',
            'max_users' => 'required',
        ]);

        if ($request->discount_type == 'amount' && $request->min_purchase < $request->discount){
            toastr()->error(translate('Discount amount won’t be more than min purchase.'));
            return back()->withInput();
        }
        if ($request->discount_type == 'percent'  && $request->min_purchase < $request->max_discount_amt) {
            toastr()->error(translate('Max Discount amount won’t be more than min purchase.'));
            return back()->withInput();
        }
          //image upload
        if (!empty($request->image)) {
            $coupon_filePath = "coupon/";
            $image_name = $this->core->imageStatus($coupon_filePath, $request->image);
        } else {
            $image_name = 'def.png';
        }
        $data = $request->input('termsconditions');
        $myArray = explode(',', $data);
        $encoded =  json_encode($myArray, true);

        DB::table('coupons')->insert([
            'title' => $request->title,
            'code' => $request->code,
            'limit' => $request->limit,
            'image'=>$image_name,
            'termscondition'=>$encoded,
            'coupon_type' => $request->coupon_type,
            'start_date' => $request->start_date,
            'expire_date' => $request->expire_date,
            'min_purchase' => $request->min_purchase != null ? $request->min_purchase : null,
            'max_discount_amt' => $request->max_discount_amt != null ? $request->max_discount_amt : null,
            'discount' => $request->discount_type == 'amount' ? $request->discount : $request['discount'],
            'discount_type' => $request->discount_type,
            'max_users' => $request->max_users,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

       toastr()->success(translate('Coupon added successfully!'));
        return back();
    }

        public function edit($id)
    {
        $coupon = $this->coupon->where(['id' => $id])->first();
          $image_path = env('IMAGE_URL');
        $termsconditions = str_replace(['[', ']', '"'], '', $coupon->termscondition);
        return view('admin-views.coupon.edit', compact('coupon','image_path', 'termsconditions'));
    }

    public function update($request, $id)
    {
        $request->validate([
            'code' => 'required',
            'title' => 'required',
            'start_date' => 'required',
            'expire_date' => 'required',
            'discount' => 'required',
            'max_users' => 'required',
        ]);

        if ($request->discount_type == 'amount' && $request->min_purchase < $request->discount){
            toastr()->error(translate('Discount amount won’t be more than min purchase.'));
            return back()->withInput();
        }
        if($request->discount_type == 'percent'  && $request->min_purchase < $request->max_discount_amt){
            toastr()->error(translate('Max Discount amount won’t be more than min purchase.'));
            return back()->withInput();
        }
            $coupon_filePath = "coupon/";

        $data = $request->input('termsconditions');
        $data = implode(',', $data);
        $myArray = explode(',', $data);
        $encoded =  json_encode($myArray, true);

         $coupon=$this->coupon->find($id);
         $coupon->title=$request->title;
         $coupon->code=$request->code;
         $coupon->limit=$request->limit;
         $coupon->image = $request->has('image') ? $this->core->imageStatus($coupon_filePath, $request->file('image')) : $coupon->image;
         $coupon->coupon_type=$request->coupon_type;
         $coupon->termscondition = $encoded;
         $coupon->start_date=$request->start_date;
         $coupon->expire_date=$request->expire_date;
         $coupon->min_purchase=$request->min_purchase != null ? $request->min_purchase : null;
         $coupon->max_discount_amt=$request->max_discount_amt != null ? $request->max_discount_amt : null;
         $coupon->discount=$request->discount_type == 'amount' ? $request->discount : $request['discount'];
         $coupon->discount_type=$request->discount_type;
         $coupon->max_users=$request->max_users;
         $coupon->updated_at= now();
         $coupon->save();
        toastr()->success(translate('Coupon update'));
        return redirect()->route('admin.coupon.add-new');
    }

        public function status($id,$status)
    {
        $coupon = $this->coupon->find($id);
        $coupon->status = $status;
        $coupon->save();
        toastr()->success(translate('Coupon status updated!'));
        return redirect()->route('admin.coupon.add-new');
    }

        public function delete($request)
    {
        $coupon = $this->coupon->find($request->id);
        $coupon->delete();
        toastr()->success('Coupon removed!');
        return redirect()->route('admin.coupon.add-new');
    }



}
