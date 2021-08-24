<?php
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Contracts\Validation\Rule;

/**
 * Class LetterSpaceRule
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class LetterSpaceRule implements Rule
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
        return preg_match('/^[a-zA-Z .&-]*$/i', $value);
    }

    /**
     * Get the validation error message.
     * It uses the translation files for the message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.letters_spaces');
    }
}
