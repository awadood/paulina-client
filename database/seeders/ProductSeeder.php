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
        if (env('APP_ENV') !== 'production') {
            ProductGroup::truncate();
            Product::truncate();
            ProductStock::truncate();

            ProductStock::create(['title' => 'Default', 'client_id' => 1]);

            ProductGroup::insert([
                ['name' => 'General', 'client_id' => 1],
                ['name' => 'Shampoo', 'client_id' => 1],
                ['name' => 'Olivia', 'client_id' => 1],
                ['name' => 'Lionel', 'client_id' => 1],
            ]);

            Product::factory(88)->create();
        }
    }
}
