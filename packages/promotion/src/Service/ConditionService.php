<?php

declare(strict_types=1);

namespace Paulina\Promotion\Service;

use Paulina\Promotion\Util\Constant;

/**
 * Class ConditionService
 * @package Paulina\Promotion\Service
 * @author Abdul Wadood
 */
class ConditionService
{
    private array $singleConditions = [
        Constant::CONDITION_CUSTOMER,
        Constant::CONDITION_PRODUCT,
        Constant::CONDITION_SERVICE,
    ];

    /**
     * it finds if the rule criteria is applicable to sold items. if there
     * is no criteria for the promotion meaning no conditions are given, then
     * the promotion is applicable for all.
     *
     * @param array $cart
     * @param array $conditions
     * @param string|null $aggregator
     * @param bool|null $outcome
     * @return bool|null
     */
    public function evaluate(array $cart, array $conditions, string $aggregator = null, bool $outcome = null): bool|null
    {
        $applicable = count($conditions) === 0 ? true : null;

        foreach ($conditions as $condition) {
            if ($condition['type'] === Constant::CONDITION_COMBINE) {
                $evaluated = $this->evaluate(
                    $cart,
                    $condition['conditions'],
                    $condition['aggregator'],
                    $condition['value'],
                );

                $aggregator = $aggregator ?? $condition['aggregator'];
                $applicable = $this->aggregate($aggregator, $applicable, $evaluated);
            }

            if (in_array($condition['type'], $this->singleConditions)) {
                $operatorClass = config('promotion.operators.' . $condition['operator']);
                /** @var \Paulina\Promotion\Util\Operator $operator */
                $operator = app()->make($operatorClass);

                $applied = false;
                foreach ($cart[$condition['type']] as $customerOrProductsOrServices) {
                    $applied = $operator->apply($customerOrProductsOrServices, $condition, $outcome);
                    if ($applied) {
                        break;
                    }
                }
                $applicable = $this->aggregate($aggregator, $applicable, $applied);
            }
        }
        return (bool) $applicable;
    }

    /**
     * @param string $aggregator
     * @param bool $applicable
     * @param bool $applied
     * @return bool
     */
    private function aggregate(string $aggregator, ?bool $applicable, bool $applied): bool
    {
        if ($aggregator === Constant::AGGREGATOR_ALL) {
            return $applicable === null ? $applied : $applicable && $applied;
        }

        if ($aggregator === Constant::AGGREGATOR_ANY) {
            return $applicable === null ? $applied : $applicable || $applied;
        }

        return false;
    }
}
