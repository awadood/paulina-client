<?php

declare(strict_types=1);

namespace Paulina\Promotion\Tests\Service;

use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Service;
use App\Models\ServiceGroup;
use Illuminate\Support\Collection;
use Paulina\Promotion\Service\ConditionService;
use Paulina\Promotion\Util\Constant;
use Paulina\Promotion\Util\OperatorBelongsTo;
use Paulina\Promotion\Util\OperatorDoesNotBelongTo;
use Paulina\Promotion\Util\OperatorIs;
use Paulina\Promotion\Util\OperatorIsNot;
use Paulina\Promotion\Util\OperatorIsNotOneOf;
use Paulina\Promotion\Util\OperatorIsOneOf;
use Tests\TestCase;

/**
 * Class ConditionServiceTest
 * @package Paulina\Promotion\Tests\Service
 * @author Abdul Wadood
 */
class ConditionServiceTest extends TestCase
{
    private Collection $services;
    private Collection $products;
    private Customer $customer;

    /**
     * Prepares cart items
     * service group1 --> service1, service2
     * service group2 --> service3, service4
     * service group3 --> service5, service6
     *
     * product group1 --> product1, product2
     * product group2 --> product3, product4
     *
     * customer group1 --> customer1
     */
    protected function setUp(): void
    {
        parent::setUp();

        $serviceGroup1 = new ServiceGroup();
        $serviceGroup1->id = 1;
        $serviceGroup2 = new ServiceGroup();
        $serviceGroup2->id = 2;
        $serviceGroup3 = new ServiceGroup();
        $serviceGroup3->id = 3;

        $service1 = new Service();
        $service1->group = $serviceGroup1;
        $service1->id = 1;
        $service2 = new Service();
        $service2->group = $serviceGroup1;
        $service2->id = 2;
        $service3 = new Service();
        $service3->group = $serviceGroup2;
        $service3->id = 3;
        $service4 = new Service();
        $service4->group = $serviceGroup2;
        $service4->id = 4;
        $service5 = new Service();
        $service5->group = $serviceGroup3;
        $service5->id = 5;
        $service6 = new Service();
        $service6->group = $serviceGroup3;
        $service6->id = 6;

        $productGroup1 = new ProductGroup();
        $productGroup1->id = 1;
        $productGroup2 = new ProductGroup();
        $productGroup2->id = 2;

        $product1 = new Product();
        $product1->group = $productGroup1;
        $product1->id = 1;
        $product2 = new Product();
        $product2->group = $productGroup1;
        $product2->id = 2;
        $product3 = new Product();
        $product3->group = $productGroup2;
        $product3->id = 3;
        $product4 = new Product();
        $product4->group = $productGroup2;
        $product4->id = 4;

        $customerGroup = new CustomerGroup();
        $customerGroup->id = 1;

        $this->customer = new Customer();
        $this->customer->group = $customerGroup;
        $this->customer->id = 1;

        $this->services = new Collection([$service1, $service2, $service3, $service4, $service5, $service6]);
        $this->products = new Collection([$product1, $product2, $product3, $product4]);
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluate()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => 'all',
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                            [
                                'type' => 'rule_condition_product',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [2],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => 'any',
                                'value' => true,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [72, 42],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorDoesNotBelongTo::getName(),
                                        'value' => [1],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => 100,
                        'services' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $this->products->all();
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertFalse($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    public function testEvaluateWhenNoConditionIsGiven()
    {
        $rules = [
            [
                'conditions' => [],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $this->products->all();
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluateWithCombineConditionInBetweenTwoSingleConditions()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => 'all',
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => 'any',
                                'value' => true,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [72, 42],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorDoesNotBelongTo::getName(),
                                        'value' => [1],
                                    ],
                                ],
                            ],
                            [
                                'type' => 'rule_condition_product',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [2],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => 100,
                        'services' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $this->products->all();
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertFalse($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluateWithCombineConditionInBetweenTwoSingleConditionsAndAllFalse()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => 'all',
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => 'all',
                                'value' => false,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [72, 42],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorDoesNotBelongTo::getName(),
                                        'value' => [1],
                                    ],
                                ],
                            ],
                            [
                                'type' => 'rule_condition_product',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [2],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => 100,
                        'services' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $this->products->all();
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluateWithCombineConditionInBetweenTwoSingleConditionsAndNestedCombine()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => 'all',
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => 'all',
                                'value' => false,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [72, 42],
                                    ],
                                    [
                                        'type' => 'rule_condition_combine',
                                        'aggregator' => 'all',
                                        'value' => false,
                                        'conditions' => [
                                            [
                                                'type' => 'rule_condition_customer',
                                                'operator' => OperatorDoesNotBelongTo::getName(),
                                                'value' => [1],
                                            ],
                                        ],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorDoesNotBelongTo::getName(),
                                        'value' => [1],
                                    ],
                                ],
                            ],
                            [
                                'type' => 'rule_condition_product',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [2],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => 100,
                        'services' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $this->products->all();
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluateAllOperatorsInRule()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1, 2, 3, 4],
                            ],
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorIsNot::getName(),
                                'value' => [1]
                            ],
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorDoesNotBelongTo::getName(),
                                'value' => [2],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => Constant::AGGREGATOR_ANY,
                                'value' => false,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_product',
                                        'operator' => OperatorIsNotOneOf::getName(),
                                        'value' => [4, 5],
                                    ],
                                    [
                                        'type' => 'rule_condition_product',
                                        'operator' => OperatorIs::getName(),
                                        'value' => [1],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [1, 2, 3, 4],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                    [
                        'discount_type' => 'percentage',
                        'discount_value' => 100,
                        'services' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];
        $products = new Collection([$this->products->get(1)]);
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $products;
        $cart[Constant::CONDITION_SERVICE] = $this->services;
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluateTwoRulesApplicable()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1, 2, 3, 4],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                    ],
                ],
            ],
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1, 2, 3, 4],
                            ],
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorIsNot::getName(),
                                'value' => [1],
                            ],
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorDoesNotBelongTo::getName(),
                                'value' => [2],
                            ],
                            [
                                'type' => 'rule_condition_combine',
                                'aggregator' => Constant::AGGREGATOR_ANY,
                                'value' => false,
                                'conditions' => [
                                    [
                                        'type' => 'rule_condition_product',
                                        'operator' => OperatorIsNotOneOf::getName(),
                                        'value' => [4, 5],
                                    ],
                                    [
                                        'type' => 'rule_condition_product',
                                        'operator' => OperatorIs::getName(),
                                        'value' => [1],
                                    ],
                                    [
                                        'type' => 'rule_condition_customer',
                                        'operator' => OperatorIsOneOf::getName(),
                                        'value' => [1, 2, 3, 4],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_FIXED,
                        'discount_value' => 100,
                        'products' => [
                            'groups' => [1, 2],
                            1,
                            2,
                            3,
                        ],
                    ],
                ],
            ],
        ];

        $products = new Collection([$this->products->get(1)]);
        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = $products;
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        foreach ($rules as $rule) {
            self::assertTrue($service->evaluate($cart, $rule[Constant::RULE_CONDITIONS]));
        }
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluate50OffServiceGroup1AndFreeService3and4WithServiceGroup3()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
                        'discount_value' => 50,
                        'services' => [
                            'groups' => [1],
                        ],
                    ],
                ],
            ],
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [3],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
                        'discount_value' => 100,
                        'services' => [3, 4],
                    ],
                ],
            ],
        ];

        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = [];
        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(0)];
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
        self::assertFalse($service->evaluate($cart, $rules[1][Constant::RULE_CONDITIONS]));

        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(1)];
        $cart[Constant::CONDITION_PRODUCT] = [$this->products->all()];
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
        self::assertFalse($service->evaluate($cart, $rules[1][Constant::RULE_CONDITIONS]));

        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(2), $this->services->get(3)];
        self::assertFalse($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
        self::assertFalse($service->evaluate($cart, $rules[1][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluate150ForAllServicesExceptService3()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorIsNot::getName(),
                                'value' => [3],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_NEW_PRICE,
                        'discount_value' => 150,
                        'services' => [1, 2, 4, 5, 6],
                    ],
                ],
            ],
        ];

        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = [];
        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(0), $this->services->get(1)];
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluate150ForAllProductsExceptProductGroup1()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_product',
                                'operator' => OperatorDoesNotBelongTo::getName(),
                                'value' => [1],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_NEW_PRICE,
                        'discount_value' => 150,
                    ],
                ],
            ],
        ];

        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = [$this->products->get(0), $this->products->get(2)];
        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(0), $this->services->get(1)];
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }

    /**
     * @group rule-conditions
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function testEvaluate40OffService3And60OffService5WithServiceGroup1()
    {
        $rules = [
            [
                'conditions' => [
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => Constant::AGGREGATOR_ALL,
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_service',
                                'operator' => OperatorBelongsTo::getName(),
                                'value' => [1],
                            ],
                        ],
                    ],
                ],
                'actions' => [
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
                        'discount_value' => 40,
                        'services' => [3],
                    ],
                    [
                        'discount_type' => Constant::ACTION_DISCOUNT_TYPE_PERCENTAGE,
                        'discount_value' => 60,
                        'services' => [5],
                    ],
                ],
            ],
        ];

        $service = new ConditionService();
        $cart[Constant::CONDITION_CUSTOMER] = [$this->customer];
        $cart[Constant::CONDITION_PRODUCT] = [];
        $cart[Constant::CONDITION_SERVICE] = $this->services->all();
        self::assertTrue($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));

        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(2), $this->services->get(3)];
        self::assertFalse($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));

        $cart[Constant::CONDITION_SERVICE] = [$this->services->get(4), $this->services->get(5)];
        self::assertFalse($service->evaluate($cart, $rules[0][Constant::RULE_CONDITIONS]));
    }
}
