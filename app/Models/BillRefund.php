<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class BillRefund
 * @package App\Models
 * @author Abdul Wadood
 */
class BillRefund extends AbstractLogModel
{
    protected $fillable = [
        'refund_date',
        'subtotal',
        'discount',
        'promotion',
        'tax',
        'total_refunded',
        'notes',
        'user_name',
        'booking_serialized',
        'discount_serialized',
        'promotion_serialized',
        'product_serialized',
        'tax_serialized',
        'package_serialized',
        'bill_id',
        'package_id',
        'user_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}
