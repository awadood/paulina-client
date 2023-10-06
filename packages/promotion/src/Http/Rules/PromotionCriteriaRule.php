<?php

declare(strict_types=1);

namespace Paulina\Promotion\Http\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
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
class PromotionCriteriaRule implements ValidationRule
{
    private array $rulesPattern;
    private array $combineConditionPattern;
    private array $singleConditionPattern;
    private array $actionPattern;

    public function __construct()
    {
        $this->rulesPattern = [
            '!' => ['conditions' => ':any', 'actions' => ['!' => ':any', '*' => ':any']],
            '*' => ['conditions' => ':any', 'actions' => ['!' => ':any', '*' => ':any']],
        ];

        $discounts = implode('|', [
            Constant::ACTION_DISCOUNT_TYPE_FIXED,
            Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
            Constant::ACTION_DISCOUNT_TYPE_NEW_PRICE,
        ]);
        $this->actionPattern = [
            'discount_type' => ":string :regexp('/^($discounts)$/')",
            'discount_value' => ':number :positive',
            'on' => ':exact("products") or :exact("services")',
            ':exact("products") or :exact("services")' => [
                'group_ids?' => [
                    '!' => ':number :int :positive',
                    '*' => ':number :int :positive',
                ],
                'ids?' => [
                    '!' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
                    '*' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
                ],
            ],
        ];

        $aggregators = implode('|', [Constant::AGGREGATOR_ALL, Constant::AGGREGATOR_ANY]);
        $aggregatorRegex = '/^(' . $aggregators . ')$/';
        $this->combineConditionPattern = [
            'type' => ":string :regexp('/^(" . Constant::CONDITION_COMBINE . ")$/')",
            'aggregator' => ":string :regexp('$aggregatorRegex')",
            'value' => ':bool',
            'conditions?' => ['!' => ':any', '*' => ':any'],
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
                '!' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
                '*' => ':number :int :positive or :string :regexp(\'/^(' . Constant::AGGREGATOR_ALL . ')$/\')',
            ],
        ];
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $this->validateRules($value);

            foreach ($value as $rule) {
                $this->validateAction($rule['actions']);
                $this->validateCondition($rule['conditions']);
            }
        } catch (ArrayFailedValidation $ex) {
            $fail(trans('validation.promotion_rules'));
        }
    }

    /**
     * validates the array of rules as per the set pattern.
     *
     * @param array $conditions
     * @throws \PASVL\Validation\Problems\ArrayFailedValidation
     */
    private function validateRules(array $rules): void
    {
        $builderRules = ValidatorBuilder::forArray($this->rulesPattern);
        $builderRules->build()->validate($rules);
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
