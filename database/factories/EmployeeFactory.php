<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Class EmployeeFactory
 * @package Database\Factories
 * @author Abdul Wadood
 */
class EmployeeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'resident_id' => Str::random(10),
            'legal_name' => $this->faker->name,
            'calling_name' => $this->faker->firstName,
            'legal_designation' => Str::random(15),
            'dob' => '2022-01-01',
            'nationality' => 'Pakistan',
            'contact_number' => $this->faker->phoneNumber,
            'has_dependants' => false,
            'employee_number' => Str::random(5),
            'joining_date' => $this->faker->date,
            'termination_date' => $this->faker->date,
            'termination_reason' => Str::substr($this->faker->text, '0', 50),
            'email' => $this->faker->email,
            'address' => $this->faker->address,
            'emergency_contact_person' => $this->faker->name,
            'emergency_contact_number' => $this->faker->phoneNumber,
            'additional_info' => 'development purpose',
            'photo' => null,
            'specialist' => false, //$this->faker->boolean,
            'gender' => 'Female',
            'department_id' => 1,
            'education_level_id' => 1,
            'designation_id' => 1,
            //'user_id' => 4, //assuming no user for employees
            'registered_by' => 3,
            'modified_by' => 3,
            'client_id' => $this->faker->randomDigit() % 2 + 1,
        ];
    }
}
