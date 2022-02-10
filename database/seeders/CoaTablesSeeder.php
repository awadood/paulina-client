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

        foreach ($this->coaLevelOne() as $head) {
            CoaLevelOne::create($head);
        }

        foreach ($this->coaLevelTwo() as $head) {
            CoaLevelTwo::create(['id' => $head[0], 'title' => $head[1], 'level_one_id' => $head[2]]);
        }

        foreach ($this->coaLevelThree() as $head) {
            CoaLevelThree::create([
                'id' => $head[0],
                'title' => $head[1],
                'level_one_id' => $head[2],
                'level_two_id' => $head[3],
            ]);
        }
    }

    /**
     * @return \string[][]
     */
    private function coaLevelOne(): array
    {
        return [
            ['id' => 'income', 'title' => 'Income'],
            ['id' => 'other_income', 'title' => 'Other Income'],
            ['id' => 'expenditure', 'title' => 'Expenditure'],
            ['id' => 'non_current_assets', 'title' => 'Non Current Assets'],
            ['id' => 'current_assets', 'title' => 'Current Assets'],
            ['id' => 'equity', 'title' => 'Equity'],
            ['id' => 'non_current_liabilities', 'title' => 'Non Current Liabilities'],
            ['id' => 'current_liabilities', 'title' => 'Current Liabilities'],
        ];
    }

    /**
     * @return \string[][]
     */
    private function coaLevelTwo(): array
    {
        return [
            ['product_sale', 'Product Sale', 'income'],
            ['salon_income', 'Salon Income', 'income'],
            ['spa_income', 'Spa Income', 'income'],

            ['additional_charges', 'Additional Charges', 'other_income'],

            ['administrative_expenses', 'Administrative Expenses', 'expenditure'],
            ['commissions', 'Commissions', 'expenditure'],
            ['discount_packages', 'Discount Packages', 'expenditure'],
            ['loss_on_disposal', 'Disposal Of Fixed Assets', 'expenditure'],
            ['prior_year_adjustment', 'Prior Year Adjustment', 'expenditure'],
            ['promotions', 'Promotions', 'expenditure'],
            ['repair_and_maintenance', 'Repair And Maintenance', 'expenditure'],

            ['employee_gratuity_fund', 'Employee Gratuity Fund', 'non_current_assets'],
            ['interest', 'Interest', 'non_current_assets'],
            ['property_and_equipment', 'Property And Equipment', 'non_current_assets'],

            ['advances_and_deposits_and_prepayments', 'Advances And Deposits And Prepayments', 'current_assets'],
            ['cash_and_bank_balances', 'Cash And Bank Balances', 'current_assets'],
            ['receivables_from_customers', 'Receivables From Customers', 'current_assets'],
            ['stock_and_stores', 'Stock And Stores', 'current_assets'],

            ['capital', 'Capital', 'equity'],
            ['reserves', 'Reserves', 'equity'],

            ['staff_gratuity', 'Staff Gratuity', 'non_current_liabilities'],

            ['creditors_and_accrual_and_others', 'Creditors And Accrual And Others', 'current_liabilities'],
            ['lease', 'Lease', 'current_liabilities'],
            ['tax_payable', 'Tax Payable', 'current_liabilities'],
        ];
    }

    /**
     * @return \string[][]
     */
    private function coaLevelThree(): array
    {
        return [
            ['product_sale', 'Product Sale', 'income', 'product_sale'],

            ['salon_service', 'Salon Service', 'income', 'salon_income'],

            ['spa_service', 'Spa Service', 'income', 'spa_income'],

            ['additional_charges', 'Additional Charges', 'other_income', 'additional_charges'],

            ['administrative_charges', 'Administrative Charges', 'expenditure', 'administrative_expenses'],
            ['audit_fee', 'Audit Fee', 'expenditure', 'administrative_expenses'],
            ['bank_charges_credit_card', 'Bank Charges Credit Card', 'expenditure', 'administrative_expenses'],
            ['bank_charges_debit_card', 'Bank Charges Debit Card', 'expenditure', 'administrative_expenses'],
            ['bank_charges_Others', 'Bank Charges Others', 'expenditure', 'administrative_expenses'],
            ['bonuses', 'Bonuses', 'expenditure', 'administrative_expenses'],
            ['depreciation', 'Depreciation', 'expenditure', 'administrative_expenses'],
            ['electricity', 'Electricity', 'expenditure', 'administrative_expenses'],
            ['employees_overtime', 'Employees Overtime', 'expenditure', 'administrative_expenses'],
            ['fare_charges', 'Fare Charges', 'expenditure', 'administrative_expenses'],
            ['fuel_charges', 'Fuel Charges', 'expenditure', 'administrative_expenses'],
            ['gratuity', 'Gratuity', 'expenditure', 'administrative_expenses'],
            ['interest_of_gratuity', 'Interest of Gratuity', 'expenditure', 'administrative_expenses'],
            ['legal_charges', 'Legal Charges', 'expenditure', 'administrative_expenses'],
            ['marketing', 'Marketing', 'expenditure', 'administrative_expenses'],
            ['medical_expenses', 'Medical Expenses', 'expenditure', 'administrative_expenses'],
            ['miscellaneous', 'Miscellaneous', 'expenditure', 'administrative_expenses'],
            ['printing_and_stationery', 'Printing And Stationery', 'expenditure', 'administrative_expenses'],
            ['rent', 'Rent', 'expenditure', 'administrative_expenses'],
            ['service_charges', 'Service Charges', 'expenditure', 'administrative_expenses'],
            ['staff salaries and wages', 'Staff Salaries And Wages', 'expenditure', 'administrative_expenses'],
            ['uniforms', 'Uniforms', 'expenditure', 'administrative_expenses'],

            ['product_sales_commission', 'Product Sale Commission', 'expenditure', 'commissions'],
            ['salon_service_commission', 'Salon Service Commission', 'expenditure', 'commissions'],
            ['spa_service_commission', 'Spa Service Commission', 'expenditure', 'commissions'],

            ['custom_discount', 'Custom Discount', 'expenditure', 'discount_packages'],
            ['discount', 'Discount', 'expenditure', 'discount_packages'],

            ['disposal_of_fixed_assets', 'Disposal Of Fixed Assets', 'expenditure', 'loss_on_disposal'],

            ['prior_year_adjustment', 'Prior Year Adjustment', 'expenditure', 'prior_year_adjustment'],

            ['promotion', 'Promotion', 'expenditure', 'promotions'],

            ['building_expense', 'Building Expense', 'expenditure', 'repair_and_maintenance'],
            ['computers', 'Computers', 'expenditure', 'repair_and_maintenance'],
            ['electric_equipments', 'Electric Equipments', 'expenditure', 'repair_and_maintenance'],
            ['furniture', 'Furniture', 'expenditure', 'repair_and_maintenance'],
            ['gas_equipments', 'Gas Equipments', 'expenditure', 'repair_and_maintenance'],
            ['generators', 'Generators', 'expenditure', 'repair_and_maintenance'],
            ['kitchen_equipments', 'Kitchen Equipments', 'expenditure', 'repair_and_maintenance'],
            ['sanitary', 'Sanitary', 'expenditure', 'repair_and_maintenance'],
            ['telephone_equipments', 'Telephone Equipments', 'expenditure', 'repair_and_maintenance'],
            ['vehicle', 'Vehicle', 'expenditure', 'repair_and_maintenance'],

            ['employee_gratuity_fund', 'Employee Gratuity Fund', 'non_current_assets', 'employee_gratuity_fund'],

            ['interest_on_gratuity_fund', 'Interest On Gratuity Fund', 'non_current_assets', 'interest'],

            ['building', 'Building', 'non_current_assets', 'property_and_equipment'],
            ['computer_equipments', 'Computer Equipments', 'non_current_assets', 'property_and_equipment'],
            ['furniture_or_fixture', 'Furniture or Fixture', 'non_current_assets', 'property_and_equipment'],
            ['office_equipments', 'Office Equipments', 'non_current_assets', 'property_and_equipment'],
            ['sale_of_fixed_assets', 'Sale of Fixed Assets', 'non_current_assets', 'property_and_equipment'],
            ['vehicles', 'Vehicles', 'non_current_assets', 'property_and_equipment'],

            ['advance_to_staff', 'Advance to Staff', 'current_assets', 'advances_and_deposits_and_prepayments'],

            ['cash_at_bank', 'Cash at Bank', 'current_assets', 'cash_and_bank_balances'],
            ['cash_in_hand', 'Cash in hand', 'current_assets', 'cash_and_bank_balances'],
            ['online_transfer', 'Online Transfer', 'current_assets', 'cash_and_bank_balances'],
            ['petty_cash', 'Petty Cash', 'current_assets', 'cash_and_bank_balances'],

            ['consider_doubtful', 'Consider Doubtful', 'current_assets', 'receivables_from_customers'],
            ['consider_good', 'Consider Good', 'current_assets', 'receivables_from_customers'],
            ['considered_bad_debts', 'Considered Bad Debts', 'current_assets', 'receivables_from_customers'],
            ['provision_for_doubtful_debts', 'Provision For Doubtful Debts', 'current_assets', 'receivables_from_customers'],
            ['unpaid_cheque', 'Unpaid Cheque', 'current_assets', 'receivables_from_customers'],

            ['products', 'Products', 'current_assets', 'stock_and_stores'],
            ['salon_equipments', 'Salon Equipments', 'current_assets', 'stock_and_stores'],
            ['spa_equipments', 'Spa Equipments', 'current_assets', 'stock_and_stores'],
            ['stationary', 'Stationary', 'current_assets', 'stock_and_stores'],

            ['opening_balance', 'Opening Balance', 'equity', 'capital'],
            ['surplus_or_deficit_for_the_year', 'Surplus or Deficit for the year', 'equity', 'capital'],

            ['capital_reserve', 'Capital Reserve', 'equity', 'reserves'],
            ['other_reserve', 'Other Reserve', 'equity', 'reserves'],

            ['opening_balance_of_gratuity', 'Opening Balance of Gratuity', 'non_current_liabilities', 'staff_gratuity'],
            ['opening_balance_of_interest', 'Opening Balance of Interest', 'non_current_liabilities', 'staff_gratuity'],
            ['interest_for_the_year', 'Interest for the year', 'non_current_liabilities', 'staff_gratuity'],
            ['provision_for_the_year', 'Provision for the year', 'non_current_liabilities', 'staff_gratuity'],

            ['audit_fee_payable', 'Audit Fee Payable', 'current_liabilities', 'creditors_and_accrual_and_others'],
            ['staff_bonus_payable', 'Staff Bonus Payable', 'current_liabilities', 'creditors_and_accrual_and_others'],

            ['building_lease', 'Building Lease', 'current_liabilities', 'lease'],

//            ['gst_payable', 'GST Payable', 'current_liabilities', 'tax_payable'],
//            ['vat_payable', 'VAT Payable', 'current_liabilities', 'tax_payable'],
            ['tax_payable', 'Tax Payable', 'current_liabilities', 'tax_payable'],
        ];
    }
}
