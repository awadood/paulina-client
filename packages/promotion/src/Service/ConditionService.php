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
     * it finds if the rule criteria is applicable to sold items.
     *
     * @param array $cart
     * @param array $conditions
     * @param string|null $aggregator
     * @param bool|null $outcome
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function evaluate(array $cart, array $conditions, string $aggregator = null, bool $outcome = null): bool
    {
        $applicable = null;

        foreach ($conditions as $condition) {
            if ($condition['type'] === Constant::CONDITION_COMBINE) {
                $evaluated = $this->evaluate(
                    $cart,
                    $condition['conditions'],
                    $condition['aggregator'],
                    $condition['value'],
                );

                $aggregator = $aggregator ?? $condition['aggregator'];
                $applicable = $this->$aggregator($applicable, $evaluated);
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
                $applicable = $this->$aggregator($applicable, $applied);
            }
        }
        return $applicable;
    }

    /**
     * @param bool $applicable
     * @param bool $applied
     * @return bool
     */
    private function all(?bool $applicable, bool $applied): bool
    {
        return $applicable === null ? $applied : $applicable && $applied;
    }

    /**
     * @param bool $applicable
     * @param bool $applied
     * @return bool
     */
    private function any(?bool $applicable, bool $applied): bool
    {
        return $applicable === null ? $applied : $applicable || $applied;
    }
}
