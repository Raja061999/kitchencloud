<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\BannerImageSize;
use App\Rules\CategoryImageSize;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
            if ($request->has('parent_id')) {
                return [
                    'name.*' => 'required|max:255',
                ];
            } else {
                return [
                    'name.*' => 'required|max:255',
                    'image' => ['required', 'image', new CategoryImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                    'banner_image' => ['required', 'image', new BannerImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                ];
            }
        } else {
            if ($request->has('parent_id')) {
                return [
                    'name.*' => [
                        'required',
                        'max:255',
                        Rule::unique('categories', 'name')->where(function ($query) use($request)  {
                            $query->where('position', 1);
                            $query->where('parent_id', $request->parent_id);
                        })->ignore(last($getid)),
                    ],
                    'image' => ['image', new CategoryImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                    'banner_image' => ['image', new BannerImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                ];
            }else{
            return [
                'name.*' => ['required', Rule::unique('categories', 'name')->ignore(last($getid)), 'max:255'],
                'image' => ['image', new CategoryImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
                'banner_image' => ['image', new BannerImageSize, 'mimes:jpg,png,jpeg,tif,tiff', 'max:1024'],
            ];
        }
        }
    }
    public function messages()
    {
        return [
            'name.max' => 'Name is too long!',
            'name.*.required' => 'Name is required',
            'name.*.unique' => 'Name already exist',
            'image.max' => 'Category image maximum upload size is upto 1MB',
            'banner_image.max' => 'Banner image maximum upload size is upto 1MB',
        ];
    }
}
