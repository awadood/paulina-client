<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use PASVL\Validation\Problems\ArrayFailedValidation;
use PASVL\Validation\ValidatorBuilder;

/**
 * It ensures that the other taxes of the bill contain valid data.
 *
 * @package Paulina\Booking\Http\Rules
 * @author Abdul Wadood
 */
class OtherTaxRule implements ValidationRule
{
    private array $pattern;

    public function __construct()
    {
        $this->pattern = [
            'gst' => ':number? :positive',
            'vat' => ':number? :positive',
            'other' => [
                '*' => [
                    'id' => ':number :int :positive',
                    'amount' => ':number :positive',
                ],
            ],
            'total_tax' => ':number? :positive',
        ];
    }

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
        try {
            $builder = ValidatorBuilder::forArray($this->pattern);
            $builder->build()->validate($value);
        } catch (ArrayFailedValidation $ex) {
            $fail($ex->getMessage());
        }
    }
}
