<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class PromotionCoupon
 * @package App\Models
 * @author Abdul Wadood
 */
class PromotionCoupon extends AbstractLogModel
{
    protected $fillable = ['code', 'usage_limit', 'usage_per_customer', 'times_used', 'expiry', 'promotion_id'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function couponUses(): HasMany
    {
        return $this->hasMany(PromotionCouponUse::class);
    }
}
