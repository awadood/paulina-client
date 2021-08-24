<?php
declare(strict_types=1);

namespace Paulina\Promotion\Http\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Arr;
use PASVL\Validation\Problems\ArrayFailedValidation;
use PASVL\Validation\ValidatorBuilder;
use Paulina\Promotion\Util\Constant;
use Paulina\Promotion\Util\Operator;

/**
 * The promotion rules must satisfy the pattern defined in this class. The
 * sample rules array is mentioned in the readme.md file.
 *
 * If more than one rules are applicable on the sold items, it implies that
 * the promotion is wrongly designed. Therefore, the first matching rule is
 * always applied.
 *
 * If actions does not contain any services or products, the discount will
 * be applied on all the sold items.
 *
 * @package Paulina\Promotion\Rules
 * @author Abdul Wadood
 */
class PromotionCriteriaRule implements Rule
{
    private string $message = '';

    private array $singleConditionPattern;
    private array $combineConditionPattern;
    private array $actionPattern;

    public function __construct()
    {
        $aggregators = implode('|', [Constant::AGGREGATOR_ALL, Constant::AGGREGATOR_ANY]);
        $aggregatorRegex = '/^(' . $aggregators . ')$/';
        $this->combineConditionPattern = [
            'type' => ":string :regexp('/^(" . Constant::CONDITION_COMBINE . ")$/')",
            'aggregator' => ":string :regexp('$aggregatorRegex')",
            'value' => ':bool',
            'conditions?' => ['*' => ':any'],
        ];

        $conditions = implode('|', [
            Constant::CONDITION_SERVICE,
            Constant::CONDITION_PRODUCT,
            Constant::CONDITION_CUSTOMER,
        ]);
        $operators = implode('|', array_keys(config('promotion.operators')));
        $typeRegex = '/^(' . $conditions . ')$/';
        $operatorRegex = '/^(' . $operators . ')$/';
        $this->singleConditionPattern = [
            'type' => ":string :regexp('$typeRegex')",
            'operator' => ":string :regexp('$operatorRegex')",
            'value' => [
                '*' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
            ],
        ];

        $discounts = implode('|', [
            Constant::ACTION_DISCOUNT_TYPE_FIXED,
            Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
        ]);
        $this->actionPattern = [
            'discount_type' => ":string :regexp('/^($discounts)$/')",
            'discount_value' => ':number :positive',
            'products?' => [
                'groups?' => ['*' => ':number :int :positive'],
                '*' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
            ],
            'services?' => [
                'groups?' => ['*' => ':number :int :positive'],
                '*' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
            ],
        ];
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function passes($attribute, $value)
    {
        try {
            foreach ($value as $rule) {
                $this->validateCondition($rule['conditions']);
                $this->validateAction($rule['actions']);
            }
            return true;
        } catch (ArrayFailedValidation $ex) {
            $this->message = $ex->getMessage();
            return false;
        }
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

    /**
     * validates a condition as per the set pattern.
     *
     * @param array $conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     * @throws \PASVL\Validation\Problems\ArrayFailedValidation
     */
    private function validateCondition(array $conditions): void
    {
        $builderSingle = ValidatorBuilder::forArray($this->singleConditionPattern);
        $builderCombine = ValidatorBuilder::forArray($this->combineConditionPattern);
        $validatorSingle = $builderSingle->build();
        $validatorCombine = $builderCombine->build();
        foreach ($conditions as $condition) {
            if ($condition['type'] === Constant::CONDITION_COMBINE) {
                $validatorCombine->validate($condition);
            } else {
                $validatorSingle->validate($condition);

                //validate if the value for the given operator is valid
                $this->validateValue($condition);
            }

            if (Arr::exists($condition, 'conditions')) {
                $this->validateCondition($condition['conditions']);
            }
        }
    }

    /**
     * validates an action as per the set pattern.
     *
     * @param array $actions
     * @throws \PASVL\Validation\Problems\ArrayFailedValidation
     */
    private function validateAction(array $actions): void
    {
        $builderAction = ValidatorBuilder::forArray($this->actionPattern);
        $validatorAction = $builderAction->build();
        foreach ($actions as $action) {
            $validatorAction->validate($action);
        }
    }

    /**
     * It lets the operator to validate the value for the given condition
     *
     * @param array $condition
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     * @throws \PASVL\Validation\Problems\ArrayFailedValidation
     */
    private function validateValue(array $condition): void
    {
        $operatorClass = config('promotion.operators.' . $condition['operator']);
        $operator = app()->make($operatorClass);
        if ($operator instanceof Operator) {
            $operator->validateValue($condition['value']);
        } else {
            throw new ArrayFailedValidation('The value ' . $condition['value'] . 'is rejected by operator');
        }
    }
}
