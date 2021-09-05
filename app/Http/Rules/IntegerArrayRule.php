<?php
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Contracts\Validation\Rule;
use PASVL\Validation\Problems\ArrayFailedValidation;
use PASVL\Validation\ValidatorBuilder;

/**
 * It ensures that the array is either empty or contains integer value.
 *
 * @package App\Http\Rules
 * @author Abdul Wadood
 */
class IntegerArrayRule implements Rule
{
    private string $message = '';

    private array $pattern = ['*' => ':number :int :positive'];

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
