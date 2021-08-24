<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class ServiceFactory
 * @package Database\Factories
 * @author Abdul Wadood
 */
class ServiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Service::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $minutes = $this->faker->numberBetween(15, 180);
        $originalPrice = $this->faker->randomFloat(2, 1, 500);
        $incomeSources = ['SALON', 'SPA'];
        $index = $this->faker->numberBetween(0, 1);
        $serviceGroup = $this->faker->numberBetween(1, 5);
        return [
            'name' => $this->faker->streetName,
            'duration' => $minutes - ($minutes % 15),
            'original_price' => $originalPrice,
            'cost_price' => round($originalPrice - ($originalPrice * 0.2), 2),
            'cost_notes' => $this->faker->text(),
            'commission' => $this->faker->randomDigit(),
            'additional_info' => $this->faker->text,
            'income_source_code' => $incomeSources[$index],
            'group_id' => $serviceGroup,
            'client_id' => 1,
        ];
    }
}
