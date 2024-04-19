<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Promotion
 * @package App\Models
 * @author Abdul Wadood
 */
class Promotion extends AbstractLogModel
{
    protected $fillable = [
        'name',
        'description',
        'from_date',
        'to_date',
        'uses_per_customer',
        'rules_serialized',
        'sort_order',
        'times_used',
        'uses_per_coupon',
        'active',
        'status',
        'client_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_date' => 'date:Y-m-d H:i:s',
            'to_date' => 'date:Y-m-d H:i:s',
        ];
    }

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'promotion_customer')
            ->withPivot('times_used')
            ->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(PromotionCoupon::class);
    }
}
