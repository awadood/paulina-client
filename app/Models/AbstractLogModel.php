<?php

declare(strict_types=1);

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * It uses the trait Spatie\Activitylog\Traits\LogsActivity to record eloquent
 * events. The events created, updated, and deleted are monitored by default.
 * Note that deleted event is triggered only if the object is retrived. For 
 * example, User::find(1)->delete() will trigger event deleted while the code
 * User::where(1)->delete() will not trigger deleted.
 *
 * @package App\Models
 * @author Abdul Wadood
 */
abstract class AbstractLogModel extends AbstractModel
{
    use LogsActivity;

    /**
     * @return \Spatie\Activitylog\LogOptions
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->descriptionForEvent($eventName))
            ->useLogName($this->logName());
    }

    /**
     * The description for activity log.
     *
     * @param string $eventName
     * @return string
     */
    public function descriptionForEvent(string $eventName): string
    {
        return 'This model has been ' . $eventName;
    }

    /**
     * The log name for activity log.
     *
     * @return string
     */
    public function logName(): string
    {
        return config('activitylog.default_log_name');
    }
}
