<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class SalaryIncrement
 * @package App\Models
 * @author Abdul Wadood
 */
class SalaryIncrement extends AbstractLogModel
{
    protected $fillable = ['title', 'client_id'];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employeeIncrements(): HasMany
    {
        return $this->hasMany(EmployeeIncrement::class, 'increment_id');
    }
}
