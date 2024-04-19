<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class EmployeeGratuityDemand
 * @package App\Models
 * @author Abdul Wadood
 */
class EmployeeGratuityDemand extends AbstractLogModel
{
    protected $fillable = [
        'amount',
        'demanded_at',
        'reason',
        'approved_by_manager',
        'amount_approved_by_manager',
        'approved_by_owner',
        'amount_approved_by_owner',
        'deduction_per_month',
        'total_installments',
        'manager_approved_at',
        'owner_approved_at',
        'service_duration_in_months',
        'pending_loan',
        'can_avail_upto',
        'total_gratuity_amount',
        'manager_id',
        'owner_id',
        'employee_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'amount_approved_by_manager' => 'float',
            'amount_approved_by_owner' => 'float',
            'deduction_per_month' => 'float',
            'pending_loan' => 'float',
            'can_avail_upto' => 'float',
            'total_gratuity_amount' => 'float',
        ];
    }

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
