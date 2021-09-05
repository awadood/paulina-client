<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Class Package
 * @package App\Models
 * @author Abdul Wadood
 */
class Package extends AbstractLogModel
{
    protected $fillable = ['name', 'modified_by'];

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
    public function clients(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Client::class);
    }
}
