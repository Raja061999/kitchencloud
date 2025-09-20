<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\GalleryImageSize;
use Illuminate\Http\Request;

class GalleryRequest extends FormRequest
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
            return [
                'category' => 'required',
                'gallery_image' => ['required', 'array', new GalleryImageSize],
                'captions' => ['required', 'max:255', 'regex:/^[A-Za-z]+([ ]?[A-Za-z0-9]+[!@#$%^&*()_+|~=`{}\[\]:";\'<>?,.\/\\\\-]*)*$/'],
            ];
        }else{
            return [
                'category' => 'required',
                'gallery_image' => ['array', new GalleryImageSize],
                'captions' => ['required', 'max:255', 'regex:/^[A-Za-z]+([ ]?[A-Za-z0-9]+[!@#$%^&*()_+|~=`{}\[\]:";\'<>?,.\/\\\\-]*)*$/'],
            ];
        }
        
    }
    public function messages()
    {   
        return [
            'captions.regex' => 'Please enter the valid captions.',
            'captions.max'=> 'Name is too long!',
        ] ;
    }
}
