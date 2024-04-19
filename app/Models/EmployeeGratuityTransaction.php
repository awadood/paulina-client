<?php

namespace App\Models;

class EmployeeGratuityTransaction extends AbstractModel
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'employer_contribution' => 'float',
            'employee_contribution' => 'float',
            'taken_amount' => 'float',
            'recovery_amount' => 'float',
            'loan_remaining_balance' => 'float',
            'gratuity_running_balance' => 'float',
        ];
    }
}
