<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class SalaryDeduction
 * @package App\Models
 * @author Abdul Wadood
 */
class SalaryDeduction extends AbstractLogModel
{
    protected $fillable = ['title', 'gratuity', 'client_id'];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employeeDeductions(): HasMany
    {
        return $this->hasMany(EmployeeDeduction::class, 'deduction_id');
    }
}
