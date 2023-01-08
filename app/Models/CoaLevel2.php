<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoaLevel2
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevel2 extends AbstractModel
{
    public const SALON_INCOME = 'salon_income';
    public const SPA_INCOME = 'spa_income';

    public const PACKAGES_INCOME = 'packages_income';
    public const PRODUCTS_INCOME = 'products_income';

    public const ADMINISTRATIVE_EXPENSES = 'administrative_expenses';
    public const COMMISSIONS = 'commissions';
    public const DISCOUNT_PACKAGES = 'discount_packages';
    public const LOSS_ON_DISPOSAL = 'loss_on_disposal';
    public const MARKETING_EXPENSES = 'marketing_expenses';
    public const PRIOR_YEAR_ADJUSTMENT = 'prior_year_adjustment';
    public const PROMOTIONS = 'promotions';
    public const REPAIR_AND_MAINTENANCE = 'repair_and_maintenance';

    public const EMPLOYEE_GRATUITY_FUND = 'employee_gratuity_fund';
    public const INTEREST = 'interest';
    public const PROPERTY_AND_EQUIPMENT = 'property_and_equipment';

    public const ADVANCES_AND_DEPOSITS = 'advances_and_deposits';
    public const CASH_BALANCES = 'cash_balances';
    public const BANK_BALANCES = 'bank_balances';
    public const RECEIVABLES_FROM_CUSTOMERS = 'receivables_from_customers';
    public const STOCK_AND_STORES = 'stock_and_stores';

    public const CAPITAL = 'capital';
    public const RESERVES = 'reserves';

    public const STAFF_GRATUITY = 'staff_gratuity';

    public const CREDITORS_AND_ACCRUAL_AND_OTHERS = 'creditors_and_accrual_and_others';
    public const LEASE = 'lease';
    public const TAX_PAYABLE = 'tax_payable';

    protected $fillable = ['title', 'level_one_id'];

    protected $table = 'coa_level_2';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function levelOne(): BelongsTo
    {
        return $this->belongsTo(CoaLevelOne::class, 'level_one_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelThree(): HasMany
    {
        return $this->hasMany(CoaLevelThree::class, 'level_two_id');
    }
}
