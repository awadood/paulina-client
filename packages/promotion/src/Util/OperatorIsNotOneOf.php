<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

use Illuminate\Database\Eloquent\Model;
use PASVL\Validation\Problems\ArrayFailedValidation;

/**
 * Class OperatorIsNotOneOf
 * @package Paulina\Promotion\Util
 * @author Abdul Wadood
 */
class OperatorIsNotOneOf implements Operator
{
    /**
     * @inheritDoc
     */
    public static function getName(): string
    {
        return 'is not one of';
    }

    /**
     * @inheritDoc
     */
    public function validateValue(array $value): void
    {
        if (empty($value)) {
            throw new ArrayFailedValidation('The operator(' . static::getName() . ') does not accept empty value');
        }
    }

    /**
     * @inheritDoc
     */
    public function apply(Model $customerOrProductsOrServices, array $condition, bool $outcome): bool
    {
        $applied = !in_array($customerOrProductsOrServices->id, $condition['value']);
        return $applied === $outcome;
    }
}
