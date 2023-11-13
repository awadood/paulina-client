<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class WorkSchedule
 * @package App\Models
 * @author Abdul Wadood
 */
class WorkSchedule extends AbstractLogModel
{
    protected $fillable = [
        'title',
        'effective_from',
        'effective_to',
        'day_name',
        'active',
        'selector',
        'client_id',
    ];

    /**
     * the booted method to register model events
     */
    protected static function booted()
    {
        static::deleting(function (WorkSchedule $workSchedule) {
            $workSchedule->workHours()->delete();
        });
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
    public function workHours(): HasMany
    {
        return $this->hasMany(WorkHour::class);
    }
}
