<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\File;
use Intervention\Image\Facades\Image;

class GalleryImageSize implements Rule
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

        $allowedTolerance = 0.1; // Tolerance value to allow some error

        foreach ($values as $value) {
            // Check if each value is an uploaded file
            if (!is_uploaded_file($value)) {
                return false;
            }

            // Get the width and height of the image
            $image = Image::make($value);
            $width = $image->width();
            $height = $image->height();

            // Calculate the aspect ratio
            $aspectRatio = $width / $height;

            // Check if the aspect ratio is close to 4:3 within the tolerance
            if (abs($aspectRatio - (4 / 3)) > $allowedTolerance) {
                return false;
            }
        }

        // If all images have equal width and height, consider it valid
        return true;
    }
    
    public function message()
    {
        return 'The :attribute dimensions must be (Ratio 4:3).';
    }
}
