<?php

declare(strict_types=1);

namespace Paulina\Booking\Http\Rules;

use Illuminate\Contracts\Validation\Rule;
use PASVL\Validation\Problems\ArrayFailedValidation;
use PASVL\Validation\ValidatorBuilder;

/**
 * It ensures that the other taxes of the bill contain valid data.
 *
 * @package Paulina\Booking\Http\Rules
 * @author Abdul Wadood
 */
class OtherTaxRule implements Rule
{
    private string $message = '';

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
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        try {
            $builder = ValidatorBuilder::forArray($this->pattern);
            $builder->build()->validate($value);
            return true;
        } catch (ArrayFailedValidation $ex) {
            $this->message = $ex->getMessage();
        }
        return false;
    }

    /**
     * returns the error message for rules. no need for translation messages.
     *
     * @return string
     */
    public function message()
    {
        return $this->message;
    }
}
