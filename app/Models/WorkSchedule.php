<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class WorkSchedule
 * @package App\Models
 * @author Abdul Wadood
 */
class WorkSchedule extends Model
{
    use HasFactory;
    use LogsActivity;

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

    /**
     * @return \Spatie\Activitylog\LogOptions
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => "This model has been {$eventName}")
            ->useLogName(config('activitylog.default_log_name'));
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
