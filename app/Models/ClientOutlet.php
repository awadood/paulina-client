<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ClientOutlet
 * @package App\Models
 * @author Abdul Wadood
 */
class ClientOutlet extends AbstractLogModel
{
    protected $fillable = [
        'name',
        'office',
        'street',
        'postcode',
        'city',
        'country_code',
        'phone_number',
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
}
