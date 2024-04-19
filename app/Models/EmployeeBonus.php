<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeBonus
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeBonus extends AbstractLogModel
{
    protected $fillable = ['amount', 'bonus_id', 'employee_id',];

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
    public function salaryBonus(): BelongsTo
    {
        return $this->belongsTo(SalaryBonus::class, 'bonus_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
