<?php

namespace App\Models;

class EmployeeSalary extends AbstractModel
{
    protected $casts = [
        'personal_pay' => 'float',
        'total_increments' => 'float',
        'total_allowances' => 'float',
        'total_deductions' => 'float',
        'income_tax' => 'float',
        'revised_salary' => 'float',
        'running_basic_pay' => 'float',
        'net_salary' => 'float',
        'overtime_rate' => 'float',
    ];
}
