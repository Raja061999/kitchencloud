<?php

namespace App\Http\Requests\Admin;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class UserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules(Request $request)
    {
        $getid = explode('/', $request->requestUri);
        $id = (is_numeric(last($getid))) ? true : false;
        if (!$id) {
         return [
                'f_name' => 'required|string|min:3|max:21|regex:/^(?!\s+$)/',
                'l_name' => 'required|string|max:21|regex:/^(?!\s+$)/',
                'phone' => [
                    'required',
                    'numeric',
                    'min:9',
                    'unique:admins,phone'
                ],
                'email' => [
                    'required',
                    'email',
                    'unique:admins,email'

                ],
                'roles' => 'required',
            ];

        }else{
             return [
                'f_name' => 'required|string|min:3|max:21|regex:/^(?!\s+$)/',
                'l_name' => 'required|string|max:21|regex:/^(?!\s+$)/',
                'phone' => [
                    'required',
                    'numeric',
                    'min:9',
                    Rule::unique('admins', 'phone')->ignore(last($getid)),
                ],
                'email' => [
                    'required',
                    'email',
                  Rule::unique('admins', 'email')->ignore(last($getid)),
                ],
                'roles' => 'required',
            ];

        }
    }

      public function messages()
    {
        return [
            'f_name.required' => 'Please enter your first name.',
            'f_name.regex'=>'Please enter valid first name',
            'f_name.min'=>'first name must be above three character',
            'l_name.required' => 'Please enter your last name.',
            'l_name.regex'=>'Please enter valid last name',
            'email.required' => 'Please enter your email.',
            'email.regex' => 'Please enter valid email.',
            'phone.required' => 'Please enter your phone number.',
            'phone.min' => 'phone number nust be above nine character.',
            'roles.required' => 'Please enter role.',
        ];
    }
}
