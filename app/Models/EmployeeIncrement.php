<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeIncrement
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeIncrement extends AbstractLogModel
{
    protected $fillable = ['amount', 'increment_id', 'employee_id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'float',
        ];
    }

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function salaryIncrement(): BelongsTo
    {
        return $this->belongsTo(SalaryIncrement::class, 'increment_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
