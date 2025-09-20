<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\EqualSingleImage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;





class BranchRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
       $id=$request->id;
                   if (!$id) {
        return [
            'name' => 'required|unique:branches,name|min:3|max:21|regex:/^(?!\s+$)/',
            'address'=>'required',
            'email' => 'required|email|unique:branches|regex:/^(?!.*\.com\.com$)/i',
            'weekday_opening_time'=>'required|different:weekday_closing_time',
            'weekday_closing_time'=>'required|after_or_equal:weekday_opening_time',
            'weekend_opening_time'=>'required|different:weekend_closing_time',
            'weekend_closing_time'=>'required|after_or_equal:weekend_opening_time',
            'latitude'=>'required',
            'longitude'=>'required',
            'coverage'=>'required',
            'number' => 'required |min:10| max:10',
            'password' => [
                'required',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&])(?=.*\d)[A-Za-z@$!%*?&\d]+$/',
            ],
            'image' => ['required', 'image', new EqualSingleImage,'max:1024'],
            'table_name'=>'required',
            'seat_count'=>'required',
        ];
    }else{
         return [
            'name' => ['required',Rule::unique('branches','name')->ignore($id),'min:3','max:21','regex:/^(?!\s+$)/'],
            'address'=>'required',
            'email' => ['required','email',Rule::unique('branches', 'email')->ignore($id),'regex:/^(?!.*\.com\.com$)/i'],
            'weekday_opening_time'=>'required|different:weekday_closing_time',
            'weekday_closing_time'=>'required|after_or_equal:weekday_opening_time',
            'weekend_opening_time'=>'required|different:weekend_closing_time',
            'weekend_closing_time'=>'required|after_or_equal:weekend_opening_time',
            'latitude'=>'required',
            'longitude'=>'required',
            'coverage'=>'required',
            'number' => 'required |min:10| max:10',
            'password' => 'nullable|min:8|max:15',
            'image' => ['image', new EqualSingleImage,'max:1024'],
            'table_name'=>'required',
            'seat_count'=>'required',
        ];

    }
    }

     public function messages()
    {
        return [
            'name.unique' => 'Name has been already taken!',
            'name.required' => 'Please enter your name.',
            'name.min'=> 'Name must be at least three characters.',
            'name.regex'=>'Please enter valid name',
            'address'=>'Please enter address',
            'weekday_opening_time.required' => 'Please enter weekday opening ime.',
            'weekday_closing_time.required'=>'Please enter weekday closing time',
            'weekend_opening_time.required'=>'Please enter weekend opening time',
            'weekend_closing_time.required'=>'Please enter weekend closing time',
            'latitude.required'=>'Please enter valid branch location',
            'longitude.required'=>'Please enter valid branch location',
            'coverage.required'=>'Please enter coverage',
            'password.regex' => 'The entered password is not valid.',
            'emai.required' => 'Please enter your email.',
            'email.regex' => 'Please enter valid email.',
            'table_name.required' => 'Please enter table name.',
            'table_name.regex' => 'Please enter valid table name.',
            'seat_count.required' => 'Please enter seat count.',
            'image.max'=>'Branch image maximum upload size is upto 1MB',
        ];
    }
}
