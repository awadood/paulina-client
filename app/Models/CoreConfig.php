<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CoreConfig
 * @package App\Models
 * @author Abdul Wadood
 */
class CoreConfig extends AbstractModel
{
    public const CURRENCY = 'CURRENCY';
    public const FY_START_MONTH = 'FISCAL_YEAR_START_MONTH';
    public const MONTH_CLOSING_DATE = 'MONTH_CLOSING_DATE';
    public const TIME_SLOT_LENGTH = 'TIME_SLOT_LENGTH';
    public const TIME_ZONE = 'TIME_ZONE';
    public const COLOR_CODE = 'COLOR_CODE';
    public const SPAN_RATE_CC = 'CREDIT_CARD_RATE';
    public const SPAN_RATE_DC = 'DEBIT_CARD_RATE';
    public const GST_RATE = 'GST_RATE';
    public const VAT_RATE = 'VAT_RATE';

    protected $fillable = ['code', 'label', 'default_value', 'required_by_client', 'active', 'notes'];

    protected $table = 'core_config';

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coreConfigData(): HasMany
    {
        return $this->hasMany(CoreConfigData::class);
    }
}
