<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class CoreConfigData
 * @package App\Models
 * @author Abdul Wadood
 */
class CoreConfigData extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = ['config_value', 'core_config_code', 'client_id'];

    /**
     * @return \Spatie\Activitylog\LogOptions
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly($this->fillable)
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn (string $eventName) => $this->core_config_code . ' has been ' . $eventName)
            ->useLogName(config('activitylog.default_log_name'));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function coreConfig(): BelongsTo
    {
        return $this->belongsTo(CoreConfig::class);
    }
}
