<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoaL1Head;
use App\Models\CoaL2Head;
use App\Models\CoaL3Head;
use Illuminate\Database\Seeder;

/**
 * Class CoaTablesSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class CoaTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CoaL3Head::truncate();
        CoaL2Head::truncate();
        CoaL1Head::truncate();
        CoaL1Head::create(['id' => 'income', 'title' => 'Income']);
        CoaL1Head::create(['id' => 'other_income', 'title' => 'Other Income']);
        CoaL1Head::create(['id' => 'expenditure', 'title' => 'Expenditure']);
        CoaL1Head::create(['id' => 'non_current_assets', 'title' => 'Non Current Assets']);
        CoaL1Head::create(['id' => 'current_assets', 'title' => 'Current Assets']);
        CoaL1Head::create(['id' => 'equity', 'title' => 'Equity']);
        CoaL1Head::create(['id' => 'non_current_liabilities', 'title' => 'Non Current Liabilities']);
        CoaL1Head::create(['id' => 'current_liabilities', 'title' => 'Current Liabilities']);

        CoaL2Head::create(['id' => 'salon_income', 'title' => 'Salon Income', 'level_one_id' => 'income']);
        CoaL2Head::create(['id' => 'spa_income', 'title' => 'Spa Income', 'level_one_id' => 'income']);
        CoaL2Head::create(['id' => 'product_sale', 'title' => 'Product Sale', 'level_one_id' => 'income']);

        CoaL2Head::create([
            'id' => 'additional_charges',
            'title' => 'Additional Charges',
            'level_one_id' => 'other_income'
        ]);

        CoaL2Head::create([
            'id' => 'administrative_expenses',
            'title' => 'Administrative Expenses',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'commissions',
            'title' => 'Commissions',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'discount_packages',
            'title' => 'Discount Packages',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'promotions',
            'title' => 'Promotions',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'repair_and_maintenance',
            'title' => 'Repair And Maintenance',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'loss_on_disposal_of_fixed_assets',
            'title' => 'Loss On Disposal Of Fixed Assets',
            'level_one_id' => 'expenditure'
        ]);
        CoaL2Head::create([
            'id' => 'prior_year_adjustment',
            'title' => 'Prior Year Adjustment',
            'level_one_id' => 'expenditure'
        ]);

        CoaL2Head::create([
            'id' => 'property_plant_and_equipment',
            'title' => 'Property Plant And Equipment',
            'level_one_id' => 'non_current_assets'
        ]);

        CoaL2Head::create([
            'id' => 'stock_and_stores',
            'title' => 'Stock And Stores',
            'level_one_id' => 'current_assets'
        ]);
        CoaL2Head::create([
            'id' => 'receivables_from_customers',
            'title' => 'Receivables From Customers',
            'level_one_id' => 'current_assets'
        ]);
        CoaL2Head::create([
            'id' => 'advances,_d
            eposits_and_prepayments', 'title' => 'Advances, Deposits And Prepayments',
            'level_one_id' => 'current_assets'
        ]);
        CoaL2Head::create([
            'id' => 'cash_and_bank_balances',
            'title' => 'Cash And Bank Balances',
            'level_one_id' => 'current_assets'
        ]);

        CoaL2Head::create([
            'id' => 'capital',
            'title' => 'Capital',
            'level_one_id' => 'equity'
        ]);
        CoaL2Head::create([
            'id' => 'reserves',
            'title' => 'Reserves',
            'level_one_id' => 'equity'
        ]);

        CoaL2Head::create([
            'id' => 'staff_gratuity',
            'title' => 'Staff Gratuity',
            'level_one_id' => 'non_current_liabilities'
        ]);

        CoaL2Head::create(['id' => 'lease', 'title' => 'Lease', 'level_one_id' => 'current_liabilities']);
        CoaL2Head::create([
            'id' => 'creditors_accrual_and_other_liabilities',
            'title' => 'Creditors, Accrual And Other Liabilities',
            'level_one_id' => 'current_liabilities'
        ]);
        CoaL2Head::create(['id' => 'tax_payable', 'title' => 'Tax Payable', 'level_one_id' => 'current_liabilities']);
    }
}
