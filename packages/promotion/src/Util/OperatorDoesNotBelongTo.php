<?php

declare(strict_types=1);

namespace Paulina\Promotion\Util;

use Illuminate\Database\Eloquent\Model;
use PASVL\Validation\Problems\ArrayFailedValidation;

/**
 * Class OperatorDoesNotBelongTo
 * @package Paulina\Promotion\Util
 * @author Abdul Wadood
 */
class OperatorDoesNotBelongTo implements Operator
{
    /**
     * @inheritDoc
     */
    public static function getName(): string
    {
        return 'does not belong to';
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
        $applied = !in_array($customerOrProductsOrServices->group->id, $condition['value']);
        return $applied === $outcome;
    }
}
