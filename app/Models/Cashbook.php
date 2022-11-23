<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Cashbook
 * @package App\Models
 * @author Abdul Wadood
 */
class Cashbook extends AbstractLogModel
{
    protected $fillable = [
        'voucher_number',
        'narration',
        'tx_date',
        'tx_year_month',
        'cheque_number',
        'bank_name',
        'bank_branch',
        'user_name',
        'is_adjustment',
        'bookings_serialized',
        'discount_serialized',
        'promotion_serialized',
        'payment_option_code',
        'customer_id',
        'user_id',
        'client_id',
    ];

    // Lifecycle

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->voucher_number = Cashbook::where('client_id', $model->client_id)
                ->where('tx_date', $model->tx_date)
                ->max('voucher_number') + 1;
        });
    }

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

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
    public function paymentOption(): BelongsTo
    {
        return $this->belongsTo(PaymentOption::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function entries(): HasMany
    {
        return $this->hasMany(CashbookEntry::class);
    }
}
