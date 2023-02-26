<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Customer
 * @package App\Models
 * @author Abdul Wadood
 */
class Customer extends AbstractLogModel
{
    protected $fillable = [
        'name',
        'contact_number',
        'email',
        'profession',
        'dob',
        'nationality',
        'booking_allowed',
        'conditions',    //it may contain skin/hair conditions
        'notes',    //any particular notes about customer which are not related to bookings.
        'group_id',
        'client_id',
    ];

    // Lifecycle

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->group_id = CustomerGroup::where('default', true)
                ->where('client_id', $model->client_id)
                ->first()
                ->id;
        });
    }

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class, 'group_id');
    }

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
    public function promotions(): BelongsToMany
    {
        return $this->belongsToMany(Promotion::class, 'promotion_customer')
            ->withPivot('times_used')
            ->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function cashbooks(): BelongsToMany
    {
        return $this->belongsToMany(Cashbook::class)->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function couponUses(): HasMany
    {
        return $this->hasMany(PromotionCouponUse::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function arrears(): HasMany
    {
        return $this->hasMany(CustomerArrear::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile(): HasOne
    {
        return $this->hasOne(CustomerProfile::class);
    }
}
