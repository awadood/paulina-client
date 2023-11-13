<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class SalaryBonus
 * @package App\Models
 * @author Abdul Wadood
 */
class SalaryBonus extends AbstractLogModel
{
    protected $fillable = ['title', 'client_id'];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employeeBonuses(): HasMany
    {
        return $this->hasMany(EmployeeBonus::class, 'bonus_id');
    }
}
