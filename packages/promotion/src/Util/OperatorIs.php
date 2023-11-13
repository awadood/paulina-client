<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

use Illuminate\Database\Eloquent\Model;
use PASVL\Validation\Problems\ArrayFailedValidation;

/**
 * Class OperatorIs
 * @package Paulina\Promotion\Util
 * @author Abdul Wadood
 */
class OperatorIs implements Operator
{
    /**
     * @inheritDoc
     */
    public static function getName(): string
    {
        return 'is';
    }

    /**
     * @inheritDoc
     */
    public function validateValue(array $value): void
    {
        if (count($value) !== 1) {
            $values = implode(',', $value);
            throw new ArrayFailedValidation('The operator (' . static::getName() . ') accepts only '
                . 'one number in array while given is [' . $values . ']');
        }
    }

    /**
     * @inheritDoc
     */
    public function apply(Model $customerOrProductsOrServices, array $condition, bool $outcome): bool
    {
        $applied = $customerOrProductsOrServices->id === $condition['value'][0];
        return $applied === $outcome;
    }
}
