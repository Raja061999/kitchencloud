<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\EqualImageSize;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
class ProductRequest extends FormRequest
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
    public function rules()
    {
        return [
            'name' => 'required|unique:products',
            'category_id' => 'required',
            'images' => ['required', 'array', new EqualImageSize],
            'total_stock' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'sub_category_id' => 'required',
            'name.required' => 'Product name is required!',
            'category_id.required' => 'Category  is required!',
            'sub_category_id.required' => 'Sub category  is required!',
            'full_description.required' => 'Required Full Description',
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors(),
        ],200));
    }
}
