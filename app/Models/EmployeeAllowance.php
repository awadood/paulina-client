<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeAllowance
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeAllowance extends AbstractLogModel
{
    protected $fillable = ['amount', 'allowance_id', 'employee_id'];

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
    public function salaryAllowance(): BelongsTo
    {
        return $this->belongsTo(SalaryAllowance::class, 'allowance_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
