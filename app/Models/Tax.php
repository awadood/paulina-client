<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Tax
 * @package App\Models
 * @author Abdul Wadood
 */
class Tax extends AbstractLogModel
{
    protected $fillable = [
        'name',
        'amount',
        'is_percentage',
        'active',
        'client_id',
    ];

    protected $casts = ['amount' => 'float'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
