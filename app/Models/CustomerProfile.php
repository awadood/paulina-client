<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CustomerProfile
 * @package App\Models
 * @author Abdul Wadood
 */
class CustomerProfile extends AbstractLogModel
{
    protected $fillable = [
        'total_booking_services',
        'canceled_booking_services',
        'refunded_booking_services',
        'total_purchased_products',
        'total_payments',
        'outstanding_balance',
        'customer_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
