<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Discount;
use Illuminate\Database\Seeder;

/**
 * Class PackageSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class DiscountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Discount::truncate();

        Discount::create([
            'name' => '10% Off',
            'amount' => '10',
            'discount_type_code' => 'PERCENTAGE',
            'customer_group_id' => null,
            'client_id' => 1,
        ]);
        if (env('APP_ENV') !== 'production') {
            Discount::create([
                'name' => 'Student Discount',
                'amount' => '75',
                'discount_type_code' => 'FIXED',
                'customer_group_id' => null,
                'client_id' => 1,
            ]);
        }
    }
}
