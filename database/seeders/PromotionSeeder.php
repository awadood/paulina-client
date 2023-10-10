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
            Promotion::create($this->freeHairCutAndBlowdryWithEveryHairColor(1, 21, PromotionStatus::ONGOING));
            Promotion::create($this->fiftyOffBilliage(5, 16, PromotionStatus::ONGOING));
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

    private function fiftyOffBilliage($start, $end, $status): array
    {
        $from = new Carbon();
        return [
            'id' => 2,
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
}
