<?php

declare(strict_types=1);

namespace App\Models;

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
}
