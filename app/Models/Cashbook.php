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
    public const TX_CRV = 'CRV';
    public const TX_CPV = 'CPV';
    public const TX_BRV = 'BRV';
    public const TX_BPV = 'BPV';
    public const TX_JV = 'JV';

    protected $fillable = [
        'voucher_number',
        'tx_type',
        'tx_date',
        'tx_year_month',
        'narration',
        'cheque_number',
        'bank_name',
        'bank_branch',
        'user_name',
        'is_adjustment',
        'bookings_serialized',
        'discount_serialized',
        'promotion_serialized',
        'products_serialized',
        'customer_id',
        'user_id',
        'client_id',
    ];

    protected $casts = [
        'dr_amount' => 'float',
        'cr_amount' => 'float',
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
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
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
