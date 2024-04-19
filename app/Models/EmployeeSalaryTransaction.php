<?php

namespace App\Models;

class EmployeeSalaryTransaction extends AbstractModel
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'personal_pay' => 'float',
            'total_increments' => 'float',
            'total_allowances' => 'float',
            'total_deductions' => 'float',
            'total_overtime' => 'float',
            'total_income_tax' => 'float',
            'net_salary' => 'float',
        ];
    }
}
