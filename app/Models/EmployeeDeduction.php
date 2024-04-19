<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeDeduction
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeDeduction extends AbstractLogModel
{
    protected $fillable = ['amount', 'deduction_id', 'employee_id'];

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
    public function salaryDeduction(): BelongsTo
    {
        return $this->belongsTo(SalaryDeduction::class, 'deduction_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
