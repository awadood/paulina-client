<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CoaLevel3
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevel3 extends AbstractModel
{
    public const SALON_SERVICE = 'salon_service';

    public const SPA_SERVICE = 'spa_service';

    public const PACKAGE_SALE = 'package_sale';

    public const PRODUCT_SALE = 'product_sale';

    public const ADMINISTRATIVE_CHARGES = 'administrative_charges';
    public const AUDIT_FEE = 'audit_fee';
    public const BANK_CHARGES_CREDIT_CARD = 'bank_charges_credit_card';
    public const BANK_CHARGES_DEBIT_CARD = 'bank_charges_debit_card';
    public const BANK_CHARGES_OTHERS = 'bank_charges_others';
    public const BONUSES = 'bonuses';
    public const DEPRECIATION = 'depreciation';
    public const ELECTRICITY = 'electricity';
    public const EMPLOYEES_OVERTIME = 'employees_overtime';
    public const FARE_CHARGES = 'fare_charges';
    public const FUEL_CHARGES = 'fuel_charges';
    public const GRATUITY = 'gratuity';
    public const INTEREST_OF_GRATUITY = 'interest_of_gratuity';
    public const LEGAL_CHARGES = 'legal_charges';
    public const MEDICAL_EXPENSES = 'medical_expenses';
    public const MISCELLANEOUS = 'miscellaneous';
    public const PRINTING_AND_STATIONERY = 'printing_and_stationery';
    public const RENT = 'rent';
    public const SERVICE_CHARGES = 'service_charges';
    public const SALARIES_AND_WAGES = 'salaries_and_wages';
    public const UNIFORMS = 'uniforms';

    public const PRODUCT_SALES_COMMISSION = 'product_sales_commission';
    public const SALON_SERVICE_COMMISSION = 'salon_service_commission';
    public const SPA_SERVICE_COMMISSION = 'spa_service_commission';

    public const DISCOUNT = 'discount';

    public const DISPOSAL_OF_FIXED_ASSETS = 'disposal_of_fixed_assets';

    public const MARKETING_PROJECTS = 'marketing_projects';

    public const PRIOR_YEAR_ADJUSTMENT = 'prior_year_adjustment';

    public const PROMOTION = 'promotion';

    public const BUILDING_EXPENSE = 'building_expense';
    public const COMPUTERS = 'computers';
    public const ELECTRIC_EQUIPMENTS = 'electric_equipments';
    public const FURNITURE = 'furniture';
    public const GAS_EQUIPMENTS = 'gas_equipments';
    public const GENERATORS = 'generators';
    public const KITCHEN_EQUIPMENTS = 'kitchen_equipments';
    public const SANITARY = 'sanitary';
    public const TELEPHONE_EQUIPMENTS = 'telephone_equipments';
    public const VEHICLE = 'vehicle';

    public const EMPLOYEE_GRATUITY_FUND = 'employee_gratuity_fund';

    public const INTEREST_ON_GRATUITY_FUND = 'interest_on_gratuity_fund';

    public const BUILDING = 'building';
    public const COMPUTER_EQUIPMENTS = 'computer_equipments';
    public const FURNITURE_OR_FIXTURE = 'furniture_or_fixture';
    public const OFFICE_EQUIPMENTS = 'office_equipments';
    public const SALE_OF_FIXED_ASSETS = 'sale_of_fixed_assets';
    public const VEHICLES = 'vehicles';

    public const ADVANCE_TO_STAFF = 'advance_to_staff';

    public const CASH_IN_DRAWER = 'cash_in_drawer';
    public const PETTY_CASH = 'petty_cash';

    public const CHEQUE = 'cheque';
    public const CREDIT_CARD = 'credit_card';
    public const DEBIT_CARD = 'debit_card';
    public const ONLINE_TRANSFER = 'online_transfer';

    public const CONSIDER_DOUBTFUL = 'consider_doubtful';
    public const CONSIDER_GOOD = 'consider_good';
    public const CONSIDERED_BAD_DEBTS = 'considered_bad_debts';
    public const PROVISION_FOR_DOUBTFUL_DEBTS = 'provision_for_doubtful_debts';
    public const UNPAID_CHEQUE = 'unpaid_cheque';

    public const PRODUCTS = 'products';
    public const SALON_EQUIPMENTS = 'salon_equipments';
    public const SPA_EQUIPMENTS = 'spa_equipments';
    public const STATIONARY = 'stationary';

    public const OPENING_BALANCE = 'opening_balance';
    public const SURPLUS_OR_DEFICIT_FOR_THE_YEAR = 'surplus_or_deficit_for_the_year';

    public const CAPITAL_RESERVE = 'capital_reserve';
    public const OTHER_RESERVE = 'other_reserve';

    public const OPENING_BALANCE_OF_GRATUITY = 'opening_balance_of_gratuity';
    public const OPENING_BALANCE_OF_INTEREST = 'opening_balance_of_interest';
    public const INTEREST_FOR_THE_YEAR = 'interest_for_the_year';
    public const PROVISION_FOR_THE_YEAR = 'provision_for_the_year';

    public const AUDIT_FEE_PAYABLE = 'audit_fee_payable';
    public const STAFF_BONUS_PAYABLE = 'staff_bonus_payable';

    public const BUILDING_LEASE = 'building_lease';

    public const GST_PAYABLE = 'gst_payable';
    public const VAT_PAYABLE = 'vat_payable';
    public const OTHER_TAXES_PAYABLE = 'other_taxes_payable';

    protected $fillable = ['title', 'level_one_id', 'level_two_id'];

    protected $table = 'coa_level_3';

    protected $keyType = 'string';

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelTwo(): BelongsTo
    {
        return $this->belongsTo(CoaLevelTwo::class, 'level_two_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelOne(): BelongsTo
    {
        return $this->belongsTo(CoaLevelOne::class, 'level_one_id');
    }
}
