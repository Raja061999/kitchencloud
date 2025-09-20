<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AttributeRequest extends FormRequest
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
        // (last($getid));
        if (!$id) {
        return [
            'name' => 'required|max:255|unique:attributes,name',
        ];

    }else{
            return [
                'name' => ['required',Rule::unique('attributes','name')->ignore(last($getid)),'max:255'],
            ];
    }
}

    public function message()
    {
        return[
            'name.required' => 'Name field is required',
            'name.unique' => 'Name already exist',
        ];
    }
}
