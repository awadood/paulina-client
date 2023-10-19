<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

/**
 * Class ProductFactory
 * @package Database\Factories
 * @author Abdul Wadood
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->firstName,
            'barcode' => Str::random(),
            'size' => Str::random(),
            'color' => $this->faker->colorName,
            'usage' => Str::random(),
            'company' => Str::random(),
            'company_contact' => $this->faker->phoneNumber,
            'group_id' => Arr::random([1, 2, 3, 4]),
            'tax_class_id' => 1,
            'client_id' => 1,
        ];
    }
}
