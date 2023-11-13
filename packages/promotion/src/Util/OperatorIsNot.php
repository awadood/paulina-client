<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

use Illuminate\Database\Eloquent\Model;
use PASVL\Validation\Problems\ArrayFailedValidation;

/**
 * Class OperatorIsNot
 * @package Paulina\Promotion\Util
 * @author Abdul Wadood
 */
class OperatorIsNot implements Operator
{
    /**
     * @inheritDoc
     */
    public static function getName(): string
    {
        return 'is not';
    }

    /**
     * @inheritDoc
     */
    public function validateValue(array $value): void
    {
        if (count($value) !== 1) {
            throw new ArrayFailedValidation('The value [' . implode(',', $value)
                . '] must be a single number for operator ' . static::getName());
        }
    }

    /**
     * @inheritDoc
     */
    public function apply(Model $customerOrProductsOrServices, array $condition, bool $outcome): bool
    {
        $applied = $customerOrProductsOrServices->id !== $condition['value'][0];
        return $applied === $outcome;
    }
}
