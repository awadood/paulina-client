<?php

namespace App\Models;

class EmployeeAllowanceTransaction extends AbstractModel
{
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
}
