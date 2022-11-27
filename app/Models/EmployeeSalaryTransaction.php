<?php

namespace App\Models;

class EmployeeSalaryTransaction extends AbstractModel
{
    protected $casts = [
        'personal_pay' => 'float',
        'total_increments' => 'float',
        'total_allowances' => 'float',
        'total_deductions' => 'float',
        'total_overtime' => 'float',
        'total_income_tax' => 'float',
        'net_salary' => 'float',
    ];
}
