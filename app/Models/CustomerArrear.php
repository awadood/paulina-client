<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class CustomerArrear
 * @package App\Models
 * @author Abdul Wadood
 */
class CustomerArrear extends AbstractLogModel
{
    protected $fillable = [
        'received_amount',
        'receivable_amount',
        'is_adjustment',
        'cashbook_id',
        'bill_id',
        'customer_id',
    ];

    protected $casts = [
        'received_amount' => 'float',
        'receivable_amount' => 'float',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function cashbook(): HasOne
    {
        return $this->hasOne(Cashbook::class);
    }
}
