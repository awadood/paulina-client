<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerGroup;
use App\Models\Employee;
use App\Models\Service;
use App\Models\ServiceGroup;
use Illuminate\Database\Seeder;

/**
 * Class CEPSSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class CEPSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Service::truncate();
        ServiceGroup::truncate();
        Customer::truncate();
        CustomerGroup::truncate();
        Employee::truncate();

        ServiceGroup::create(['name' => 'No Group Assigned', 'client_id' => 1]);
        if (env('APP_ENV') !== 'production') {
            ServiceGroup::factory(5)->create();
            Service::factory(100)->create();
            CustomerGroup::create(['name' => 'General', 'client_id' => 1]);
            Customer::factory(50)->create();

            //create employees along with their services

            $employees = Employee::factory(10)->create();
            foreach ($employees as $key => $employee) {
                $services = [];
                for ($i = 2; $i < 9; $i++) {
                    $services[] = ($key + 1) * 6 + $i;
                }
                $employee->services()->sync($services);
            }
        }
    }
}
