<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class DeliveryIdentityImage implements Rule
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
            if (abs(($width / $height) - (1 / 2)) > 0.01) {
                return false;
            }
        }

        // If all images have equal width and height, consider it valid
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The validation error message.';
    }
}
