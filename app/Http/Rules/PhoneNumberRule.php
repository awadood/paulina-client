<?php
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

/**
 * Class PhoneNumberRule
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class PhoneNumberRule implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return preg_match('/^[0-9]*$/i', $value)
                && Str::length($value) >= 9 && Str::length($value) <= 14;
    }

    /**
     * Get the validation error message.
     * It uses the translation files for the message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.phone_number');
    }
}
