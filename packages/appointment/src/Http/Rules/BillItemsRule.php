<?php
declare(strict_types=1);

namespace Paulina\Appointment\Http\Rules;

use Illuminate\Contracts\Validation\Rule;
use PASVL\Validation\Problems\ArrayFailedValidation;
use PASVL\Validation\ValidatorBuilder;

/**
 * It ensures that the services or products of the bill contain valid data.
 *
 * @package Paulina\Appointment\Http\Rules
 * @author Abdul Wadood
 */
class BillItemsRule implements Rule
{
    private string $message = '';

    private array $pattern;

    public function __construct()
    {
        $this->pattern = [
            '*' => [
                ":exact('service_id') or :exact('product_id')" => ':number :int :positive',
                'new_price' => ':number? :positive',
                'retail_price' => ':number? :positive',
            ],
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
