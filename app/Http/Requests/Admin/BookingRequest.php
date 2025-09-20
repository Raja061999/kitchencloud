<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
             'name' => 'required|min:3|max:21|regex:/^(?!\s+$)/',
            'location_id' => 'required',
            // 'customize' => 'required',
            'email_or_mobile' => [
                'required',
                'regex:/^(?:[0-9]{10}|[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4})$/',
            ],
            'no_of_seat' => 'required',
            'seat_date' => 'required',
            'seat_time' => 'required'
        ];


    }
     public function messages()
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.regex'=>'Please enter valid name',
            'name.min'=>'name must be above three two character',
            'location_id.required' => 'Please enter location.',
            'customize.required'=>'Please enter customize',
            'email_or_mobile.required' => 'Please enter your email or mobile number.',
            'email_or_mobile.regex' => 'Please enter valid email or mobile number.',
            'no_of_seat.required' => 'Please enter seat.',
            'seat_date.required' => 'Please enter date.',
            'seat_time.required' => 'Please enter time.',
        ];
    }
}
