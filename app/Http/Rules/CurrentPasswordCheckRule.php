<?php

declare(strict_types=1);

namespace App\Http\Rules;

use Closure;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Class CurrentPasswordCheckRule
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class CurrentPasswordCheckRule implements ValidationRule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!Hash::check($value, auth()->user()->password)) {
            $fail(__('The current password field does not match your password'));
        }
    }
}
