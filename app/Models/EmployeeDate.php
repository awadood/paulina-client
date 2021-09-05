<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeDate
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeDate extends AbstractLogModel
{
    protected $fillable = ['date', 'notify_before_days', 'date_id', 'employee_id'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function importantDate(): BelongsTo
    {
        return $this->belongsTo(ImportantDate::class, 'date_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
