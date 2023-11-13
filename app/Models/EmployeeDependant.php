<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeDependant
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeDependant extends AbstractLogModel
{
    protected $fillable = [
        'name',
        'relationship',
        'dob',
        'relationship_start',
        'relationship_end',
        'alive',
        'employee_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
