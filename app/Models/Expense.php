<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Expense
 * @package App\Models
 * @author Abdul Wadood
 */
class Expense extends AbstractLogModel
{

    protected $fillable = ['name', 'description', 'active', 'client_id'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
