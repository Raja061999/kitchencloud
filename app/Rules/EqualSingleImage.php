<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class EqualSingleImage implements Rule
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

            // Check if width and height are equal
            return $width === $height;
        }

        // If the value is not an uploaded file, consider it valid
        return true;
    }

    public function message()
    {
        return 'The :attribute dimensions must be equal (width = height).';
    }
}
