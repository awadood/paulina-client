<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class CustomerProfile
 * @package App\Models
 * @author Abdul Wadood
 */
class CustomerProfile extends AbstractLogModel
{
    protected $fillable = [
        'total_appointment_services',
        'canceled_appointment_services',
        'refunded_appointment_services',
        'total_purchased_products',
        'total_payments',
        'outstanding_balance',
        'customer_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
