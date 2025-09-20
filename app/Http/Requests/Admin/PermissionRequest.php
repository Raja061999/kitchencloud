<?php

namespace App\Http\Requests\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
{


    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(Request $request)
    {
        $getid = explode('/', $request->requestUri);
        $id = (is_numeric(last($getid))) ? true : false;
        // (last($getid));
        if (!$id) {
            return [
                'name' => 'required|max:255|unique:permissions,name',
            ];
        } else {
            return [
                'name' => ['required', Rule::unique('permissions', 'name')->ignore(last($getid)), 'max:255'],
            ];
        }
    }

    public function message()
    {
        return [
            'name.required' => 'Name field is required',
            'name.unique' => 'Name already exist',
        ];
    }
}
