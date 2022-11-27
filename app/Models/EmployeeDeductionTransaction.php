<?php

namespace App\Models;

class EmployeeDeductionTransaction extends AbstractModel
{
    protected $casts = ['amount' => 'float'];
}
