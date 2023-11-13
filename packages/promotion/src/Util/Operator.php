<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

use Illuminate\Database\Eloquent\Model;

/**
 * The pluggable operators must implement this interface. Currently, there are
 * six operators supported.
 *
 * @package App\Util
 * @author Abdul Wadood
 */
interface Operator
{
    /**
     * An operator must provide its name for config file.
     * @return string
     */
    public static function getName(): string;

    /**
     * It validates the value before the operator is applied. It makes sure
     * whether the value is valid to be processed.
     *
     * @param array $value
     * @throws \PASVL\Validation\Problems\ArrayFailedValidation
     */
    public function validateValue(array $value): void;

    /**
     * It performs the checks for the operator on the given value and returns
     * true if the operator is applied successfully otherwise returns false.
     *
     * @param Model $customerOrProductsOrServices must have three keys services, products, customer
     * @param array $condition
     * @return bool
     */
    public function apply(Model $customerOrProductsOrServices, array $condition, bool $outcome): bool;
}
