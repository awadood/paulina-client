<p align="center" style="padding-top: 50px; padding-bottom: 50px">
<a href="https://paulina.care" target="_blank"><img src="../../public/full-logo.svg" width="400"></a></p>

## About Promotion

This package allows to manage a promotion and defines the criteria to apply a promotion.

> If conditions are left blank while designing a promotion, apply discount right away on all sold items.

> If actions does not contain any services or products, the discount will be applied on all the sold items.

> If more than one rules are applicable on the sold items, it implies that the promotion is wrongly designed. Therefore, the first matching rule is always applied.

The design of a promotion contains rules. Each rule is comprised of Conditions, Operators, Discount Types, Discount Options, and Actions.

### Conditions

-   Combine Conditions
-   Service
-   Product
-   Customer
-   Payment Method

### Operators

| Type              | Label              |
| ----------------- | ------------------ |
| [SINGLE_VALUE]    | is                 |
| [SINGLE_VALUE]    | is not             |
| [ARRAY]           | is one of          |
| [ARRAY]           | is not one of      |
| [SINGLE_GROUP_ID] | belongs to         |
| [SINGLE_GROUP_ID] | does not belong to |

### Discount Types

-   Fixed amount discount
-   Percentage discount
-   New price discount

### Discount Options

-   All items
-   Services
-   Products

### Actions

-   Apply _**TYPE**_ of _**VALUE**_ on _**OPTION**_ _**MULTISELECT_PRODUCTS_SERVICES**_
-   Apply _FIXED AMOUNT | PERCENTAGE_ of _100_ on Service1, Service2
-   Apply _FIXED AMOUNT | PERCENTAGE_ of _100_ on Product1, Product2

## Work Flow

> Leave conditions blank if discount to apply right away on all sold items.

```
If the sold items matches any of the following rule(s)
    |
    Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- Add Condition
    |
    |- Apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   |- If __TYPE__
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

```
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   |- __TYPE__ of __VALUE__ on __SERVICE__ _________________
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
    + Add Rule
```

````
If the sold items matches any of the following rule(s)
    |
    |- If __ANY__ of the conditions are __TRUE__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   |- If __TYPE__ __OPERATOR__ __MULTISELECT|SINGLESELECT__    X
    |   |
    |   Add Condition
    |
    |- Then apply discount(s)
    |   |
    |   |- __TYPE__ of __VALUE__ on __SERVICE__ _________________
    |   |
    |   |- __TYPE__ of __VALUE__ on __PRODUCT__ _________________
    |   |
    |   Add Discount
    |
    |- DELETE RULE
    |
    |
   ``` + Add Rule

````

If the sold items matches any of the following rule(s)
|
|
|- If ANY of these conditions are TRUE
| |
| |
| |
| |
| |
| +
|
|
|- Apply the discount(s)
| |
| |-  
 | |
| |
| |
| |
| +  
 |
|
| + Add Rule

```

```

If the sold items matches any of the following rule(s)
| +
If ANY of these conditions are TRUE
|  
 | If SERVICE _is_ S1
|  
 | If SERVICE _is one of_ S2, S3
|
| If CUSTOMER _belongs to_ GENERAL GROUP
|
| If ALL of these conditions are TRUE
|
| If SERVICE _is one of_ the services of GROUP
|
| If PRODUCT _belongs to_ GROUP

        Apply Action
        Apply dicount on S1, S2, S3, S4


    If SERVICE *is one of* the services of GROUP

        Apply Action


    If PRODUCT *belongs to* GROUP
        Apply Action

```


#### SAMPLE PROMOTIONS

50% off on billiage
```

If the sold items matches any of the following rule(s)
|
|- If **ANY** of the conditions are **TRUE** X
| |
| |- If **TYPE** **OPERATOR** **MULTISELECT|SINGLESELECT** X
| |
| |- If **TYPE** **OPERATOR** **MULTISELECT|SINGLESELECT** X
| |
| Add Condition
|
|- Then apply discount(s)
| |
| |- **TYPE** of **VALUE** on **SERVICE** **\*\*\*\***\_**\*\*\*\***
| |
| |- **TYPE** of **VALUE** on **PRODUCT** **\*\*\*\***\_**\*\*\*\***
| |
| Add Discount
|
|- DELETE RULE
|
| + Add Rule

````

## Promotion Rules

The rules for a promotion look like

```php
<?php
declare(strict_types=1);

$promotionRules = [
    [
        'conditions' => [
            [
                'type' => 'rule_condition_combine',
                'aggregator' => 'all',
                'value' => true,
                'conditions' => [
                    [
                        'type' => 'rule_condition_service',
                        'operator' => 'belongs to',
                        'value' => [1],
                    ],
                    [
                        'type' => 'rule_condition_product',
                        'operator' => 'belongs to',
                        'value' => [2],
                    ],
                    [
                        'type' => 'rule_condition_combine',
                        'aggregator' => 'any',
                        'value' => true,
                        'conditions' => [
                            [
                                'type' => 'rule_condition_customer',
                                'operator' => 'is one of',
                                'value' => [
                                    72,
                                    42,
                                ],
                            ],
                            [
                                'type' => 'rule_condition_customer',
                                'operator' => 'does not belong to',
                                'value' => [1],
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'actions' => [
            [
                'discount_type' => 'fixed',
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
    [
        'conditions' => [
            [
                'type' => 'rule_condition_combine',
                'value' => true,
                'aggregator' => 'all',
                'conditions' => [
                    [
                        'type' => 'rule_condition_service',
                        'operator' => 'belongs to',
                        'value' => [1],
                    ],
                ],
            ],
        ],
        'actions' => [
            [
                'discount_type' => 'percentage',
                'discount_value' => 50,
                'services' => ['all'],
            ],
        ],
    ],
    [
        'conditions' => [
            [
                'type' => 'rule_condition_combine',
                'value' => true,
                'aggregator' => 'any',
                'conditions' => [
                    [
                        'type' => 'rule_condition_service',
                        'operator' => 'belongs to',
                        'value' => [1],
                    ],
                    [
                        'type' => 'rule_condition_product',
                        'operator' => 'belongs to',
                        'value' => [1],
                    ],
                    [
                        'type' => 'rule_condition_customer',
                        'operator' => 'is one of',
                        'value' => [
                            72,
                            42,
                        ],
                    ],
                ],
            ],
        ],
        'actions' => [
            [
                'discount_type' => 'percentage',
                'discount_value' => 30,
                'services' => [
                    'groups' => [
                        1,
                    ]
                ],
            ],
        ],
    ],
];
````
