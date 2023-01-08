<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoaLevel1;
use App\Models\CoaLevel2;
use App\Models\CoaLevel3;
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
        CoaLevel3::truncate();
        CoaLevel2::truncate();
        CoaLevel1::truncate();

        $level1 = [];
        $level2 = [];
        $level3 = [];
        foreach ($this->accountHeads() as $l1) {
            $level1[] = ['id' => $l1['id'], 'title' => $l1['title']];
            /** @var array $l1 */
            foreach ($l1['levelTwo'] as $l2) {
                $level2[] = ['id' => $l2['id'], 'title' => $l2['title'], 'level_one_id' => $l1['id']];
                /** @var array $l2 */
                foreach ($l2['levelThree'] as $l3) {
                    $level3[] = ['id' => $l3['id'], 'title' => $l3['title'], 'level_two_id' => $l2['id'], 'level_one_id' => $l1['id']];
                }
            }
        }

        CoaLevel1::insert($level1);
        CoaLevel2::insert($level2);
        CoaLevel3::insert($level3);
    }

    /**
     * @return \string[][]
     */
    private function accountHeads(): array
    {
        return [
            ['id' => 'income', 'title' => 'Income', 'levelTwo' => [
                ['id' => 'salon_income', 'title' => 'Salon Income', 'levelThree' => [
                    ['id' => 'salon_service', 'title' => 'Salon Service'],
                ]],
                ['id' => 'spa_income', 'title' => 'Spa Income', 'levelThree' => [
                    ['id' => 'spa_service', 'title' => 'Spa Service'],
                ]],
            ]],

            ['id' => 'other_income', 'title' => 'Other Income', 'levelTwo' => [
                ['id' => 'packages_income', 'title' => 'Packages Income', 'levelThree' => [
                    ['id' => 'package_sale', 'title' => 'Package Sale'],
                ]],
                ['id' => 'products_income', 'title' => 'Products Income', 'levelThree' => [
                    ['id' => 'product_sale', 'title' => 'Product Sale'],
                ]],
            ]],

            ['id' => 'expenditure', 'title' => 'Expenditure', 'levelTwo' => [
                ['id' => 'administrative_expenses', 'title' => 'Administrative Expenses', 'levelThree' => [
                    ['id' => 'administrative_charges',   'title' => 'Administrative Charges'],
                    ['id' => 'audit_fee',                'title' => 'Audit Fee'],
                    ['id' => 'bank_charges_credit_card', 'title' => 'Bank Charges Credit Card'],
                    ['id' => 'bank_charges_debit_card',  'title' => 'Bank Charges Debit Card'],
                    ['id' => 'bank_charges_others',      'title' => 'Bank Charges Others'],
                    ['id' => 'bonuses',                  'title' => 'Bonuses'],
                    ['id' => 'depreciation',             'title' => 'Depreciation'],
                    ['id' => 'electricity',              'title' => 'Electricity'],
                    ['id' => 'employees_overtime',       'title' => 'Employees Overtime'],
                    ['id' => 'fare_charges',             'title' => 'Fare Charges'],
                    ['id' => 'fuel_charges',             'title' => 'Fuel Charges'],
                    ['id' => 'gratuity',                 'title' => 'Gratuity'],
                    ['id' => 'interest_of_gratuity',     'title' => 'Interest of Gratuity'],
                    ['id' => 'legal_charges',            'title' => 'Legal Charges'],
                    ['id' => 'medical_expenses',         'title' => 'Medical Expenses'],
                    ['id' => 'miscellaneous',            'title' => 'Miscellaneous'],
                    ['id' => 'printing_and_stationery',  'title' => 'Printing And Stationery'],
                    ['id' => 'rent',                     'title' => 'Rent'],
                    ['id' => 'service_charges',          'title' => 'Service Charges'],
                    ['id' => 'salaries_and_wages',       'title' => 'Salaries And Wages'],
                    ['id' => 'uniforms',                 'title' => 'Uniforms'],
                ]],
                ['id' => 'commissions', 'title' => 'Commissions', 'levelThree' => [
                    ['id' => 'product_sales_commission',    'title' => 'Product Sale Commission'],
                    ['id' => 'salon_service_commission',    'title' => 'Salon Service Commission'],
                    ['id' => 'spa_service_commission',      'title' => 'Spa Service Commission'],
                ]],
                ['id' => 'discount_packages', 'title' => 'Discount Packages', 'levelThree' => [
                    ['id' => 'discount', 'title' => 'Discount'],
                ]],
                ['id' => 'loss_on_disposal', 'title' => 'Disposal Of Fixed Assets', 'levelThree' => [
                    ['id' => 'disposal_of_fixed_assets', 'title' => 'Disposal Of Fixed Assets'],
                ]],
                ['id' => 'marketing_expenses', 'title' => 'Marketing Expenses', 'levelThree' => [
                    ['id' => 'marketing_projects', 'title' => 'Marketing Projects'],
                ]],
                ['id' => 'prior_year_adjustment', 'title' => 'Prior Year Adjustment', 'levelThree' => [
                    ['id' => 'prior_year_adjustment', 'title' => 'Prior Year Adjustment'],
                ]],
                ['id' => 'promotions', 'title' => 'Promotions', 'levelThree' => [
                    ['id' => 'promotion', 'title' => 'Promotion'],
                ]],
                ['id' => 'repair_and_maintenance', 'title' => 'Repair And Maintenance', 'levelThree' => [
                    ['id' => 'building_expense',     'title' => 'Building Expense'],
                    ['id' => 'computers',            'title' => 'Computers'],
                    ['id' => 'electric_equipments',  'title' => 'Electric Equipments'],
                    ['id' => 'furniture',            'title' => 'Furniture'],
                    ['id' => 'gas_equipments',       'title' => 'Gas Equipments'],
                    ['id' => 'generators',           'title' => 'Generators'],
                    ['id' => 'kitchen_equipments',   'title' => 'Kitchen Equipments'],
                    ['id' => 'sanitary',             'title' => 'Sanitary'],
                    ['id' => 'telephone_equipments', 'title' => 'Telephone Equipments'],
                    ['id' => 'vehicle',              'title' => 'Vehicle'],
                ]],
            ]],

            ['id' => 'non_current_assets', 'title' => 'Non Current Assets', 'levelTwo' => [
                ['id' => 'employee_gratuity_fund', 'title' => 'Employee Gratuity Fund', 'levelThree' => [
                    ['id' => 'employee_gratuity_fund', 'title' => 'Employee Gratuity Fund'],
                ]],
                ['id' => 'interest', 'title' => 'Interest', 'levelThree' => [
                    ['id' => 'interest_on_gratuity_fund', 'title' => 'Interest On Gratuity Fund'],
                ]],
                ['id' => 'property_and_equipment', 'title' => 'Property And Equipment', 'levelThree' => [
                    ['id' => 'building',             'title' => 'Building'],
                    ['id' => 'computer_equipments',  'title' => 'Computer Equipments'],
                    ['id' => 'furniture_or_fixture', 'title' => 'Furniture or Fixture'],
                    ['id' => 'office_equipments',    'title' => 'Office Equipments'],
                    ['id' => 'sale_of_fixed_assets', 'title' => 'Sale of Fixed Assets'],
                    ['id' => 'vehicles',             'title' => 'Vehicles'],
                ]],
            ]],

            ['id' => 'current_assets', 'title' => 'Current Assets', 'levelTwo' => [
                ['id' => 'advances_and_deposits', 'title' => 'Advances And Deposits', 'levelThree' => [
                    ['id' => 'advance_to_staff', 'title' => 'Advance to Staff'],
                ]],
                ['id' => 'cash_balances', 'title' => 'Cash Balances', 'levelThree' => [
                    ['id' => 'cash_in_drawer',  'title' => 'Cash in Drawer'],
                    ['id' => 'petty_cash',      'title' => 'Petty Cash'],
                ]],
                ['id' => 'bank_balances', 'title' => 'Bank Balances', 'levelThree' => [
                    ['id' => 'cheque',          'title' => 'Cheque'],
                    ['id' => 'credit_card',     'title' => 'Credit Card'],
                    ['id' => 'debit_card',      'title' => 'Debit Card'],
                    ['id' => 'online_transfer', 'title' => 'Online Transfer'],
                ]],
                ['id' => 'receivables_from_customers', 'title' => 'Receivables From Customers', 'levelThree' => [
                    ['id' => 'consider_doubtful',            'title' => 'Consider Doubtful'],
                    ['id' => 'consider_good',                'title' => 'Consider Good'],
                    ['id' => 'considered_bad_debts',         'title' => 'Considered Bad Debts'],
                    ['id' => 'provision_for_doubtful_debts', 'title' => 'Provision For Doubtful Debts'],
                    ['id' => 'unpaid_cheque',                'title' => 'Unpaid Cheque'],
                ]],
                ['id' => 'stock_and_stores', 'title' => 'Stock And Stores', 'levelThree' => [
                    ['id' => 'products',         'title' => 'Products'],
                    ['id' => 'salon_equipments', 'title' => 'Salon Equipments'],
                    ['id' => 'spa_equipments',   'title' => 'Spa Equipments'],
                    ['id' => 'stationary',       'title' => 'Stationary'],
                ]],
            ]],

            ['id' => 'equity', 'title' => 'Equity', 'levelTwo' => [
                ['id' => 'capital', 'title' => 'Capital', 'levelThree' => [
                    ['id' => 'opening_balance',                 'title' => 'Opening Balance'],
                    ['id' => 'surplus_or_deficit_for_the_year', 'title' => 'Surplus or Deficit for the year'],
                ]],
                ['id' => 'reserves', 'title' => 'Reserves', 'levelThree' => [
                    ['id' => 'capital_reserve', 'title' => 'Capital Reserve'],
                    ['id' => 'other_reserve',   'title' => 'Other Reserve'],
                ]],
            ]],

            ['id' => 'non_current_liabilities', 'title' => 'Non Current Liabilities', 'levelTwo' => [
                ['id' => 'staff_gratuity', 'title' => 'Staff Gratuity', 'levelThree' => [
                    ['id' => 'opening_balance_of_gratuity', 'title' => 'Opening Balance of Gratuity'],
                    ['id' => 'opening_balance_of_interest', 'title' => 'Opening Balance of Interest'],
                    ['id' => 'interest_for_the_year',       'title' => 'Interest for the year'],
                    ['id' => 'provision_for_the_year',      'title' => 'Provision for the year'],
                ]],
            ]],

            ['id' => 'current_liabilities', 'title' => 'Current Liabilities', 'levelTwo' => [
                ['id' => 'creditors_and_accrual_and_others', 'title' => 'Creditors And Accrual And Others', 'levelThree' => [
                    ['id' => 'audit_fee_payable',   'title' => 'Audit Fee Payable'],
                    ['id' => 'staff_bonus_payable', 'title' => 'Staff Bonus Payable'],
                ]],
                ['id' => 'lease', 'title' => 'Lease', 'levelThree' => [
                    ['id' => 'building_lease', 'title' => 'Building Lease'],
                ]],
                ['id' => 'tax_payable', 'title' => 'Tax Payable', 'levelThree' => [
                    ['id' => 'gst_payable',         'title' => 'GST Payable'],
                    ['id' => 'vat_payable',         'title' => 'VAT Payable'],
                    ['id' => 'other_taxes_payable', 'title' => 'Other Taxes Payable'],
                ]],
            ]],

        ];
    }
}
