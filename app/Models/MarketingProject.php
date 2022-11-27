<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class MarketingProject
 * @package App\Models
 * @author Abdul Wadood
 */
class MarketingProject extends AbstractLogModel
{
    protected $fillable = ['name', 'notes', 'total_expense', 'date', 'client_id'];

    protected $casts = ['total_expense' => 'float'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
