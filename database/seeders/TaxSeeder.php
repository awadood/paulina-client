<?php

namespace Database\Seeders;

use App\Models\TaxCalculation;
use App\Models\TaxClass;
use App\Models\TaxRate;
use App\Models\TaxRule;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TaxClass::insert([
            ['name' => 'Taxable Services or Products', 'client_id' => 1],
            ['name' => 'Retail Customer', 'client_id' => 1],
        ]);
        TaxRule::create([
            'code' => 'Retail Customer - Taxable Services or Products Rate',
            'priority' => 1,
            'position' => 1,
            'client_id' => 1
        ]);
        TaxRate::insert([
            [
                'code' => 'GST Rate',
                'amount' => 15,
                'is_percentage' => true,
                'refundable' => true,
                'country_code' => '*',
                'region_code' => '*',
                'post_code' => '*',
            ],
            [
                'code' => 'POS Rate',
                'amount' => 1,
                'is_percentage' => false,
                'refundable' => false,
                'country_code' => '*',
                'region_code' => '*',
                'post_code' => '*',
            ],
        ]);
        TaxCalculation::insert([
            ['tax_rate_id' => 1, 'tax_rule_id' => 1, 'customer_tax_class_id' => 2, 'service_or_product_tax_class_id' => 1],
            ['tax_rate_id' => 2, 'tax_rule_id' => 1, 'customer_tax_class_id' => 2, 'service_or_product_tax_class_id' => 1],
        ]);
    }
}
