<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;


class CouponImageSize implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // Check if the value is an uploaded file
        if (is_uploaded_file($value)) {
            // Get the width and height of the image
            $image = Image::make($value);
            $width = $image->width();
            $height = $image->height();

            if (abs(($width / $height) - (4/3)) > 0.01) {
                return false;
            }
        }

        // If the value is not an uploaded file, consider it valid
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute dimensions must be ( Ratio 4:3 ).';
    }
}
