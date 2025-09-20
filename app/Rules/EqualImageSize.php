<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class EqualImageSize implements Rule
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
 public function passes($attribute, $values)
    {
        // Check if $values is an array
        if (!is_array($values)) {
            return false;
        }

        foreach ($values as $value) {
            // Check if each value is an uploaded file
            if (!is_uploaded_file($value)) {
                return false;
            }

            // Get the width and height of the image
            $image = Image::make($value);
            $width = $image->width();
            $height = $image->height();
            // Check if width and height are equal
            // if ($width !== $height) {
            //     return false;
            // }
            if (abs(($width / $height) - (4 / 3)) > 0.01) {
                return false;
            }
        }

        // If all images have equal width and height, consider it valid
        return true;
    }
    public function message()
    {
        return 'The :attribute dimensions must be equal (4:3).';
    }
}
