<?php

namespace App\Models;

class ExpenseTransaction extends AbstractModel
{
    protected $casts = ['amount' => 'float'];
}
