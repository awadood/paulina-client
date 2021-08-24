<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class EmployeeGratuityDemand
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeGratuityDemand extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'amount',
        'demanded_at',
        'reason',
        'approved_by_manager',
        'amount_approved_by_manager',
        'approved_by_owner',
        'amount_approved_by_owner',
        'deduction_per_month',
        'total_installments',
        'manager_approved_at',
        'owner_approved_at',
        'service_duration_in_months',
        'pending_loan',
        'can_avail_upto',
        'total_gratuity_amount',
        'manager_id',
        'owner_id',
        'employee_id',
    ];

    public $timestamps = false;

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
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
