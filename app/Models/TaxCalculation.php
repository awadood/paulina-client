<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class TaxCalculation
 * @package App\Models
 * @author Abdul Wadood
 */
class TaxCalculation extends AbstractLogModel
{
    protected $fillable = [
        'tax_rate_id',
        'tax_rule_id',
        'customer_tax_class_id',
        'service_or_product_tax_class_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rule(): BelongsTo
    {
        return $this->belongsTo(TaxRule::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customerTaxClass(): BelongsTo
    {
        return $this->belongsTo(TaxClass::class, 'customer_tax_class_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function serviceOrProductTaxClass(): BelongsTo
    {
        return $this->belongsTo(TaxClass::class, 'service_or_product_tax_class_id');
    }
}
