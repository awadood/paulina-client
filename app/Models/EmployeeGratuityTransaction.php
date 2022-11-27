<?php

namespace App\Models;

class EmployeeGratuityTransaction extends AbstractModel
{
    protected $casts = [
        'employer_contribution' => 'float',
        'employee_contribution' => 'float',
        'taken_amount' => 'float',
        'recovery_amount' => 'float',
        'loan_remaining_balance' => 'float',
        'gratuity_running_balance' => 'float',
    ];
}
