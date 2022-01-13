<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\ProductStock;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProductStock::truncate();
        ProductGroup::truncate();

        ProductStock::create(['title' => 'Default', 'client_id' => 1]);
        ProductGroup::create(['name' => 'General', 'client_id' => 1]);

        if (env('APP_ENV') !== 'production') {
            Product::truncate();

            ProductGroup::insert([
                ['name' => 'Shampoo', 'client_id' => 1],
                ['name' => 'Olivia', 'client_id' => 1],
                ['name' => 'Lionel', 'client_id' => 1],
            ]);

            Product::factory(88)->create();
        }
    }
}
