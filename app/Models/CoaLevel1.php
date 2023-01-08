<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoaLevel1
 * @package App\Models
 * @author Abdul Wadood
 */
class CoaLevel1 extends AbstractModel
{
    public const INCOME = 'income';
    public const OTHER_INCOME = 'other_income';
    public const EXPENDITURE = 'expenditure';
    public const NON_CURRENT_ASSETS = 'non_current_assets';
    public const CURRENT_ASSETS = 'current_assets';
    public const EQUITY = 'equity';
    public const NON_CURRENT_LIABILITIES = 'non_current_liabilities';
    public const CURRENT_LIABILITIES = 'current_liabilities';

    protected $fillable = ['title'];

    protected $table = 'coa_level_1';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelTwo(): HasMany
    {
        return $this->hasMany(CoaLevelTwo::class, 'level_one_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function levelThree(): HasMany
    {
        return $this->hasMany(CoaLevelThree::class, 'level_one_id');
    }
}
