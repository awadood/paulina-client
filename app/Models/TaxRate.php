<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class TaxRate
 * @package App\Models
 * @author Abdul Wadood
 */
class TaxRate extends AbstractLogModel
{
    protected $fillable = [
        'code',
        'amount',
        'is_percentage',
        'refundable',
        'country_code',
        'region_code',
        'post_code',
        'zip_is_range',
        'zip_from',
        'zip_to',
        'active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'float',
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
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function calculations(): HasMany
    {
        return $this->hasMany(TaxCalculation::class);
    }
}
