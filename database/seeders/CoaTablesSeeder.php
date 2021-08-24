<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CoaLevelOne;
use App\Models\CoaLevelThree;
use App\Models\CoaLevelTwo;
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
        CoaLevelThree::truncate();
        CoaLevelTwo::truncate();
        CoaLevelOne::truncate();

        CoaLevelOne::create(['id' => 'income', 'title' => 'Income']);
        CoaLevelOne::create(['id' => 'other_income', 'title' => 'Other Income']);
        CoaLevelOne::create(['id' => 'expenditure', 'title' => 'Expenditure']);
        CoaLevelOne::create(['id' => 'non_current_assets', 'title' => 'Non Current Assets']);
        CoaLevelOne::create(['id' => 'current_assets', 'title' => 'Current Assets']);
        CoaLevelOne::create(['id' => 'equity', 'title' => 'Equity']);
        CoaLevelOne::create(['id' => 'non_current_liabilities', 'title' => 'Non Current Liabilities']);
        CoaLevelOne::create(['id' => 'current_liabilities', 'title' => 'Current Liabilities']);

        CoaLevelTwo::create(['id' => 'salon_income', 'title' => 'Salon Income', 'level_one_id' => 'income']);
        CoaLevelTwo::create(['id' => 'spa_income', 'title' => 'Spa Income', 'level_one_id' => 'income']);
        CoaLevelTwo::create(['id' => 'product_sale', 'title' => 'Product Sale', 'level_one_id' => 'income']);

        CoaLevelTwo::create([
            'id' => 'additional_charges',
            'title' => 'Additional Charges',
            'level_one_id' => 'other_income'
        ]);

        CoaLevelTwo::create([
            'id' => 'administrative_expenses',
            'title' => 'Administrative Expenses',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'commissions',
            'title' => 'Commissions',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'discount_packages',
            'title' => 'Discount Packages',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'promotions',
            'title' => 'Promotions',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'repair_and_maintenance',
            'title' => 'Repair And Maintenance',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'loss_on_disposal_of_fixed_assets',
            'title' => 'Loss On Disposal Of Fixed Assets',
            'level_one_id' => 'expenditure'
        ]);
        CoaLevelTwo::create([
            'id' => 'prior_year_adjustment',
            'title' => 'Prior Year Adjustment',
            'level_one_id' => 'expenditure'
        ]);

        CoaLevelTwo::create([
            'id' => 'property_plant_and_equipment',
            'title' => 'Property Plant And Equipment',
            'level_one_id' => 'non_current_assets'
        ]);

        CoaLevelTwo::create([
            'id' => 'employee_gratuity_fund',
            'title' => 'Employee Gratuity Fund',
            'level_one_id' => 'non_current_assets'
        ]);

        CoaLevelTwo::create([
            'id' => 'interest_on_employee_gratuity_fund',
            'title' => 'Interest On Employee Gratuity Fund',
            'level_one_id' => 'non_current_assets'
        ]);

        CoaLevelTwo::create([
            'id' => 'stock_and_stores',
            'title' => 'Stock And Stores',
            'level_one_id' => 'current_assets'
        ]);
        CoaLevelTwo::create([
            'id' => 'receivables_from_customers',
            'title' => 'Receivables From Customers',
            'level_one_id' => 'current_assets'
        ]);
        CoaLevelTwo::create([
            'id' => 'advances_deposits_and_prepayments',
            'title' => 'Advances, Deposits And Prepayments',
            'level_one_id' => 'current_assets'
        ]);
        CoaLevelTwo::create([
            'id' => 'cash_and_bank_balances',
            'title' => 'Cash And Bank Balances',
            'level_one_id' => 'current_assets'
        ]);

        CoaLevelTwo::create([
            'id' => 'capital',
            'title' => 'Capital',
            'level_one_id' => 'equity'
        ]);
        CoaLevelTwo::create([
            'id' => 'reserves',
            'title' => 'Reserves',
            'level_one_id' => 'equity'
        ]);

        CoaLevelTwo::create([
            'id' => 'staff_gratuity',
            'title' => 'Staff Gratuity',
            'level_one_id' => 'non_current_liabilities'
        ]);

        CoaLevelTwo::create(['id' => 'lease', 'title' => 'Lease', 'level_one_id' => 'current_liabilities']);
        CoaLevelTwo::create([
            'id' => 'creditors_accrual_and_other_liabilities',
            'title' => 'Creditors, Accrual And Other Liabilities',
            'level_one_id' => 'current_liabilities'
        ]);
        CoaLevelTwo::create(['id' => 'tax_payable', 'title' => 'Tax Payable', 'level_one_id' => 'current_liabilities']);

        CoaLevelThree::create([
            'id' => 'salon_service',
            'title' => 'Salon Service',
            'level_one_id' => 'income',
            'level_two_id' => 'salon_income',
        ]);

        CoaLevelThree::create([
            'id' => 'spa_service',
            'title' => 'Spa Service',
            'level_one_id' => 'income',
            'level_two_id' => 'spa_income',
        ]);

        CoaLevelThree::create([
            'id' => 'product_sale',
            'title' => 'Product Sale',
            'level_one_id' => 'income',
            'level_two_id' => 'product_sale',
        ]);

        CoaLevelThree::create([
            'id' => 'additional_charges',
            'title' => 'Additional Charges',
            'level_one_id' => 'other_income',
            'level_two_id' => 'additional_charges',
        ]);
        CoaLevelThree::create([
            'id' => 'home_service_charges',
            'title' => 'Home Service Charges',
            'level_one_id' => 'other_income',
            'level_two_id' => 'additional_charges',
        ]);

        CoaLevelThree::create([
            'id' => 'staff salaries and wages',
            'title' => 'Staff Salaries And Wages',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'employees_overtime',
            'title' => 'Employees Overtime',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'gratuity',
            'title' => 'Gratuity',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'interest_of_gratuity',
            'title' => 'Interest of Gratuity',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'bonuses',
            'title' => 'Bonuses',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'electricity',
            'title' => 'Electricity',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'fuel_charges',
            'title' => 'Fuel Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'fare_charges',
            'title' => 'Fare Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'service_charges',
            'title' => 'Service Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'administrative_charges',
            'title' => 'Administrative Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'marketing',
            'title' => 'Marketing',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'printing_and_stationery',
            'title' => 'Printing And Stationery',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'audit_fee',
            'title' => 'Audit Fee',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'bank_charges',
            'title' => 'Bank Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'uniforms',
            'title' => 'Uniforms',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'medical_expenses',
            'title' => 'Medical Expenses',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'rent',
            'title' => 'Rent',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'depreciation',
            'title' => 'Depreciation',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'legal_charges',
            'title' => 'Legal Charges',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);
        CoaLevelThree::create([
            'id' => 'miscellaneous',
            'title' => 'Miscellaneous',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'administrative_expenses',
        ]);

        CoaLevelThree::create([
            'id' => 'salon_service_commission',
            'title' => 'Salon Service Commission',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'commissions',
        ]);
        CoaLevelThree::create([
            'id' => 'spa_service_commission',
            'title' => 'Spa Service Commission',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'commissions',
        ]);
        CoaLevelThree::create([
            'id' => 'product_sale_commission',
            'title' => 'Product Sale Commission',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'commissions',
        ]);

        CoaLevelThree::create([
            'id' => 'discount',
            'title' => 'Discount',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'discount_packages',
        ]);

        CoaLevelThree::create([
            'id' => 'promotion',
            'title' => 'Promotion',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'promotions',
        ]);

        CoaLevelThree::create([
            'id' => 'electric_equipments',
            'title' => 'Electric Equipments',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'sanitary',
            'title' => 'Sanitary',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'furniture',
            'title' => 'Furniture',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'building_expense',
            'title' => 'Building Expense',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'gas_equipments',
            'title' => 'Gas Equipments',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'kitchen_equipments',
            'title' => 'Kitchen Equipments',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'telephone_equipments',
            'title' => 'Telephone Equipments',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'computers',
            'title' => 'Computers',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'vehicle',
            'title' => 'Vehicle',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);
        CoaLevelThree::create([
            'id' => 'generators',
            'title' => 'Generators',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'repair_and_maintenance',
        ]);

        CoaLevelThree::create([
            'id' => 'loss_on_disposal_of_fixed_assets',
            'title' => 'Loss On Disposal Of Fixed Assets',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'loss_on_disposal_of_fixed_assets',
        ]);

        CoaLevelThree::create([
            'id' => 'prior_year_adjustment',
            'title' => 'Prior Year Adjustment',
            'level_one_id' => 'expenditure',
            'level_two_id' => 'prior_year_adjustment',
        ]);

        CoaLevelThree::create([
            'id' => 'office_equipments',
            'title' => 'Office Equipments',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);
        CoaLevelThree::create([
            'id' => 'building',
            'title' => 'Building',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);
        CoaLevelThree::create([
            'id' => 'computer_equipments',
            'title' => 'Computer Equipments',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);
        CoaLevelThree::create([
            'id' => 'vehicles',
            'title' => 'Vehicles',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);
        CoaLevelThree::create([
            'id' => 'furniture_fixture',
            'title' => 'Furniture/Fixture',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);
        CoaLevelThree::create([
            'id' => 'sale_of_fixed_assets',
            'title' => 'Sale of Fixed Assets',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'property_plant_and_equipment',
        ]);

        CoaLevelThree::create([
            'id' => 'employee_gratuity_fund',
            'title' => 'Employee Gratuity Fund',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'employee_gratuity_fund',
        ]);

        CoaLevelThree::create([
            'id' => 'interest_on_employee_gratuity_fund',
            'title' => 'Interest On Employee Gratuity Fund',
            'level_one_id' => 'non_current_assets',
            'level_two_id' => 'interest_on_employee_gratuity_fund',
        ]);

        CoaLevelThree::create([
            'id' => 'stationary',
            'title' => 'Stationary',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'stock_and_stores',
        ]);
        CoaLevelThree::create([
            'id' => 'products',
            'title' => 'Products',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'stock_and_stores',
        ]);
        CoaLevelThree::create([
            'id' => 'salon_equipments',
            'title' => 'Salon Equipments',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'stock_and_stores',
        ]);
        CoaLevelThree::create([
            'id' => 'spa_equipments',
            'title' => 'Spa Equipments',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'stock_and_stores',
        ]);

        CoaLevelThree::create([
            'id' => 'consider_good',
            'title' => 'Consider Good',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'receivables_from_customers',
        ]);
        CoaLevelThree::create([
            'id' => 'consider_doubtful',
            'title' => 'Consider Doubtful',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'receivables_from_customers',
        ]);
        CoaLevelThree::create([
            'id' => 'provision_for_doubtful_debts',
            'title' => 'Provision For Doubtful Debts',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'receivables_from_customers',
        ]);
        CoaLevelThree::create([
            'id' => 'unpaid_cheque',
            'title' => 'Unpaid Cheque',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'receivables_from_customers',
        ]);
        CoaLevelThree::create([
            'id' => 'considered_bad_debts',
            'title' => 'Considered Bad Debts',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'receivables_from_customers',
        ]);

        CoaLevelThree::create([
            'id' => 'advance_to_staff',
            'title' => 'Advance to Staff',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'advances_deposits_and_prepayments',
        ]);

        CoaLevelThree::create([
            'id' => 'cash_at_bank',
            'title' => 'Cash at Bank',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'cash_and_bank_balances',
        ]);
        CoaLevelThree::create([
            'id' => 'cash_in_hand',
            'title' => 'Cash in hand',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'cash_and_bank_balances',
        ]);
        CoaLevelThree::create([
            'id' => 'online_transfer',
            'title' => 'Online Transfer',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'cash_and_bank_balances',
        ]);
        CoaLevelThree::create([
            'id' => 'petty_cash',
            'title' => 'Petty Cash',
            'level_one_id' => 'current_assets',
            'level_two_id' => 'cash_and_bank_balances',
        ]);

        CoaLevelThree::create([
            'id' => 'opening_balance',
            'title' => 'Opening Balance',
            'level_one_id' => 'equity',
            'level_two_id' => 'capital',
        ]);
        CoaLevelThree::create([
            'id' => 'surplus_deficit_for_the_year',
            'title' => 'Surplus/Deficit for the year',
            'level_one_id' => 'equity',
            'level_two_id' => 'capital',
        ]);

        CoaLevelThree::create([
            'id' => 'capital_reserve',
            'title' => 'Capital Reserve',
            'level_one_id' => 'equity',
            'level_two_id' => 'reserves',
        ]);
        CoaLevelThree::create([
            'id' => 'other_reserve',
            'title' => 'Other Reserve',
            'level_one_id' => 'equity',
            'level_two_id' => 'reserves',
        ]);

        CoaLevelThree::create([
            'id' => 'opening_balance_of_gratuity',
            'title' => 'Opening Balance of Gratuity',
            'level_one_id' => 'non_current_liabilities',
            'level_two_id' => 'staff_gratuity',
        ]);
        CoaLevelThree::create([
            'id' => 'opening_balance_of_interest',
            'title' => 'Opening Balance of Interest',
            'level_one_id' => 'non_current_liabilities',
            'level_two_id' => 'staff_gratuity',
        ]);
        CoaLevelThree::create([
            'id' => 'interest_for_the_year',
            'title' => 'Interest for the year',
            'level_one_id' => 'non_current_liabilities',
            'level_two_id' => 'staff_gratuity',
        ]);
        CoaLevelThree::create([
            'id' => 'provision_for_the_year',
            'title' => 'Provision for the year',
            'level_one_id' => 'non_current_liabilities',
            'level_two_id' => 'staff_gratuity',
        ]);

        CoaLevelThree::create([
            'id' => 'building_lease',
            'title' => 'Building Lease',
            'level_one_id' => 'current_liabilities',
            'level_two_id' => 'lease',
        ]);

        CoaLevelThree::create([
            'id' => 'staff_bonus_payable',
            'title' => 'Staff Bonus Payable',
            'level_one_id' => 'current_liabilities',
            'level_two_id' => 'creditors_accrual_and_other_liabilities',
        ]);
        CoaLevelThree::create([
            'id' => 'audit_fee_payable',
            'title' => 'Audit Fee Payable',
            'level_one_id' => 'current_liabilities',
            'level_two_id' => 'creditors_accrual_and_other_liabilities',
        ]);

        CoaLevelThree::create([
            'id' => 'vat_payable',
            'title' => 'VAT Payable',
            'level_one_id' => 'current_liabilities',
            'level_two_id' => 'tax_payable',
        ]);
    }
}
