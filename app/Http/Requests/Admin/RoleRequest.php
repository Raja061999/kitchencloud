<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class RoleRequest extends FormRequest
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
        $getid = explode('/', $request->requestUri);
        $id = (is_numeric(last($getid))) ? true : false;
        if (!$id) {
        return 
            [
                'name' => "required|unique:roles,name,".$request->name,
                'permissions' => "required|array"
            ];
        }else{
           return  [
                'name' => 'required|string|',
                'permissions' => 'required|array'
            ];
        }
        
    }
}
