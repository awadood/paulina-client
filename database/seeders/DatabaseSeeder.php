<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Class DatabaseSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CoreConfigSeeder::class);
        $this->call(AllStatusesSeeder::class);
        $this->call(PlanSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(PackageSeeder::class);
        $this->call(UserTableSeeder::class);
        $this->call(CoaTablesSeeder::class);
        $this->call(RolesAndPermissionsSeeder::class);
        $this->call(DatesTitlesAndNamesSeeder::class);
        $this->call(WorkScheduleSeeder::class);
        $this->call(TaxSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(CEPSSeeder::class); //it does not work if it is not invoked in the last.
        $this->call(DiscountSeeder::class);
        $this->call(BookingSeeder::class);
        $this->call(PromotionSeeder::class);
    }
}
