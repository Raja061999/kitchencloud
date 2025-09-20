<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CouponImageSize;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



class CouponRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(Request $request)
    {
        if(isset($request->id)){
            return [
                'title'=>'required|max:21',
                'coupon_type'=>'required',
                'code' => ['required','max:10', Rule::unique('coupons', 'code')->ignore($request->id)],
                'image' => ['image', new CouponImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                'start_date'=>'required',
                'expire_date'=>'required',
                "min_purchase"=>'required|max:10000',
                "discount_type"=>'required',
                "discount"=>'required',
                "max_discount_amt"=>'required_if:discount_type,percent',
                "termsconditions.*"=>'required',
                "max_users" => 'required|max:1000000',
            ];
        }else{
            return [
                'title'=>'required|max:21',
                'coupon_type'=>'required',
                'code' => 'required|unique:coupons,code',
                'image' => ['required', 'image', new CouponImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                'start_date'=>'required',
                'expire_date'=>'required',
                "min_purchase" => 'required|max:10000',
                "discount_type"=>'required',
                "discount"=>'required',
                "max_discount_amt" => 'required_if:discount_type,percent',
                "termsconditions"=>'required',
                "max_users" => 'required|max:1000000',
            ];

        }
    }

    public function messages()
    {
        return ['title.required'=>'Please enter title',
            'termsconditions.*.required'=>'Terms and conditions field is required',
            'termsconditions.required' => 'Terms and conditions field is required'

    ];
    }


}
