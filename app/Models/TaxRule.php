<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class TaxRule
 * @package App\Models
 * @author Abdul Wadood
 */
class TaxRule extends AbstractLogModel
{
    protected $fillable = [
        'code',
        'priority',
        'position',
        'calculate_subtotal',
        'active',
        'client_id',
    ];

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
