<?php

namespace App\Http\Requests\Mobile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\CentralLogics\Helpers;


class CustomerAddressRequest extends FormRequest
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

                 return [
                    'longitude'=>'integer',
                    'latitude'=>'integer',
                    'house_no'=>'required',
                    'contact_person_name' => 'required',
                    'landmark' => 'required',
                    'address_type' => 'required',
                    'address' =>'required',
                    'contact_person_number' => 'required|integer',
                   ];
    }


 protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([ 'status'=>false,
            'errors'  => $validator->errors(),
            'message' => Helpers::error_mobile_processor($validator)
        ], 422));
    }
}
