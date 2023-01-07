<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Package
 * @package App\Models
 * @author Abdul Wadood
 */
class Package extends AbstractLogModel
{
    protected $fillable = ['name'];

    /**
     * @inheritDoc
     */
    public function descriptionForEvent(string $eventName): string
    {
        return $this->name . ' has been ' . $eventName;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
