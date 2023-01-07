<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Package
 * @package App\Models
 * @author Abdul Wadood
 */
class Plan extends AbstractLogModel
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
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }
}
