<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Class CustomerFactory
 * @package Database\Factories
 * @author Abdul Wadood
 */
class CustomerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Customer::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name,
            'contact_number' => $this->faker->numerify('##########'),
            'email' => $this->faker->email,
            'profession' => $this->faker->title,
            'dob' => '2022-01-01',
            'nationality' => 'Pakistani',
            'conditions' => $this->faker->text(100),
            'group_id' => 1,
            'client_id' => 1,
        ];
    }
}
