<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Promotion

This package facilitates designing a promotion.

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
```
