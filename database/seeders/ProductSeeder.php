<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\ProductStock;
use App\Models\ProductStockItem;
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
        ProductGroup::create(['name' => 'General', 'default' => true, 'client_id' => 1]);

        if (env('APP_ENV') !== 'production') {
            Product::truncate();

            ProductGroup::insert([
                ['name' => 'Shampoo', 'client_id' => 1],
                ['name' => 'Olivia', 'client_id' => 1],
                ['name' => 'Lionel', 'client_id' => 1],
            ]);

            Product::factory(88)->create();

            ProductStockItem::insert([
                [
                    'cost_price' => 400,
                    'retail_price' => 1500,
                    'sales_commission' => 35,
                    'notes' => null,
                    'quantity' => 700,
                    'notify_stock_quantity' => 5,
                    'product_id' => 1,
                    'product_stock_id' => 1,
                ],
                [
                    'cost_price' => 300,
                    'retail_price' => 800,
                    'sales_commission' => 80,
                    'notes' => null,
                    'quantity' => 2000,
                    'notify_stock_quantity' => 6,
                    'product_id' => 2,
                    'product_stock_id' => 1,
                ],
            ]);
        }
    }
}
