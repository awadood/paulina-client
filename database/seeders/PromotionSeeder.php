<?php

namespace Database\Seeders;

use App\Models\Promotion;
use App\Models\PromotionStatus;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (env('APP_ENV') !== 'production') {
            Promotion::truncate();

            // Promotion::factory(12)->create();
            Promotion::create($this->freeHairCutAndBlowdryWithEveryHairColor(1, 28, PromotionStatus::ONGOING));
            Promotion::create($this->fiftyPercentOffBilliage(2, 35, PromotionStatus::ONGOING));
            Promotion::create($this->twentyPercentOffServicesAndFivePercentOffProductsForGeneralCustomer(
                3,
                25,
                PromotionStatus::ONGOING
            ));
            Promotion::create($this->twelveOffManiAndPediAndAllShampooAt100(2, 30, PromotionStatus::ONGOING));
        }
    }

    private function freeHairCutAndBlowdryWithEveryHairColor($start, $end, $status): array
    {
        $from = new Carbon();
        return [
            'name' => null,
            'description' => 'free hair cut and blow dry with every hair color',
            'from_date' => $from->subDay($start)->toDateString(),
            'to_date' => $from->addDay($end)->toDateString(),
            'uses_per_customer' => 0,
            'rules_serialized' => serialize([
                0 => [
                    'conditions' => [
                        0 => [
                            'type' => 'rule_condition_combine',
                            'aggregator' => 'all',
                            'value' => true,
                            'conditions' => [
                                0 => [
                                    'type' => 'rule_condition_service',
                                    'operator' => 'belongs to',
                                    'value' => [
                                        0 => 6,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'actions' => [
                        0 => [
                            'discount_type' => 'percentage',
                            'discount_value' => '100',
                            'on' => 'services',
                            'services' => [
                                'group_ids' => [
                                    0 => 3,
                                    1 => 7,
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
            'sort_order' => 0,
            'times_used' => 0,
            'uses_per_coupon' => 0,
            'active' => true,
            'status' => $status,
            'client_id' => 1,
        ];
    }

    private function fiftyPercentOffBilliage($start, $end, $status): array
    {
        $from = new Carbon();
        return [
            'description' => '50% off Billiage',
            'from_date' => $from->subDay($start)->toDateString(),
            'to_date' => $from->addDay($end)->toDateString(),
            'uses_per_customer' => 0,
            'active' => true,
            'rules_serialized' => serialize([
                0 => [
                    'conditions' => [],
                    'actions' => [
                        0 => [
                            'discount_type' => 'percentage',
                            'discount_value' => '50',
                            'on' => 'services',
                            'services' => [
                                'group_ids' => [
                                    0 => 2,
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
            'sort_order' => 0,
            'times_used' => 0,
            'uses_per_coupon' => 0,
            'active' => true,
            'status' => $status,
            'client_id' => 1,
        ];
    }

    private function twentyPercentOffServicesAndFivePercentOffProductsForGeneralCustomer($start, $end, $status): array
    {
        $from = new Carbon();
        return [
            'name' => null,
            'description' => '20% off services and 5% off products for general customers',
            'from_date' => $from->subDay($start)->toDateString(),
            'to_date' => $from->addDay($end)->toDateString(),
            'uses_per_customer' => 0,
            'rules_serialized' => serialize([
                0 => [
                    'conditions' => [
                        0 => [
                            'type' => 'rule_condition_combine',
                            'aggregator' => 'all',
                            'value' => true,
                            'conditions' => [
                                0 => [
                                    'type' => 'rule_condition_customer',
                                    'operator' => 'belongs to',
                                    'value' => [
                                        0 => 1,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'actions' => [
                        0 => [
                            'discount_type' => 'percentage',
                            'discount_value' => '20',
                            'on' => 'services',
                            'services' => [
                                'group_ids' => [
                                    0 => 1,
                                    1 => 2,
                                    2 => 3,
                                    3 => 4,
                                    4 => 5,
                                    5 => 6,
                                    6 => 7,
                                    7 => 8,
                                    8 => 9,
                                    9 => 10,
                                    10 => 11,
                                    11 => 12,
                                    12 => 13,
                                    13 => 14,
                                    14 => 15,
                                    15 => 16,
                                    16 => 17,
                                    17 => 18,
                                    18 => 19,
                                ],
                            ],
                        ],
                        1 => [
                            'discount_type' => 'percentage',
                            'discount_value' => '5',
                            'on' => 'products',
                            'products' => [
                                'group_ids' => [0 => 1, 1 => 2, 2 => 3, 3 => 4],
                            ],
                        ],
                    ],
                ],
            ]),
            'sort_order' => 0,
            'times_used' => 0,
            'uses_per_coupon' => 0,
            'active' => true,
            'status' => $status,
            'client_id' => 1,
        ];
    }

    private function twelveOffManiAndPediAndAllShampooAt100($start, $end, $status): array
    {
        $from = new Carbon();
        return [
            'name' => null,
            'description' => '12 off mani pedi and all shampoo at 100',
            'from_date' => $from->subDay($start)->toDateString(),
            'to_date' => $from->addDay($end)->toDateString(),
            'uses_per_customer' => 0,
            'rules_serialized' => serialize([
                0 => [
                    'conditions' => [],
                    'actions' => [
                        0 => [
                            'discount_type' => 'fixed',
                            'discount_value' => '12',
                            'on' => 'services',
                            'services' => [
                                'group_ids' => [0 => 10],
                                'ids' => [
                                    0 => 201,
                                    1 => 202,
                                    2 => 203,
                                    3 => 204,
                                    4 => 205,
                                    5 => 206,
                                    6 => 207,
                                    7 => 208,
                                    8 => 209,
                                    9 => 210,
                                    10 => 211,
                                    11 => 212,
                                    12 => 213,
                                ],
                            ],
                        ],
                        1 => [
                            'discount_type' => 'new_price',
                            'discount_value' => '100',
                            'on' => 'products',
                            'products' => [
                                'group_ids' => [0 => 2],
                            ],
                        ],
                    ],
                ],
            ]),
            'sort_order' => 0,
            'times_used' => 0,
            'uses_per_coupon' => 0,
            'active' => true,
            'status' => $status,
            'client_id' => 1,
        ];
    }
}
