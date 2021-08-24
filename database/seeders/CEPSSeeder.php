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

        ServiceGroup::factory(5)->create();
        Service::factory(100)->create();
        CustomerGroup::create(['name' => 'General', 'client_id' => 1]);
        Customer::factory(50)->create();
        Employee::factory(10)->create();
    }
}
