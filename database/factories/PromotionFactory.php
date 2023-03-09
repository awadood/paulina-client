<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Promotion;
use App\Models\PromotionStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class PromotionFactory
 * @package Database\Factories
 * @author Abdul Wadood
 */
class PromotionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Promotion::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $from = new Carbon();
        return [
            'name' => null,
            'description' => $this->faker->name,
            'from_date' => $from->subDay($this->faker->randomDigit() + 1)->toDateString(),
            'to_date' => $from->addDay($this->faker->randomDigit() + 7)->toDateString(),
            'uses_per_customer' => 0,
            'rules_serialized' => 'rules will be here',
            'sort_order' => 0,
            'times_used' => 0,
            'uses_per_coupon' => 0,
            'active' => true,
            'status' => PromotionStatus::SCHEDULED,
            'client_id' => 1,
        ];
    }
}
