<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Discount
 * @package App\Models
 * @@author Abdul Wadood
 */
class Discount extends AbstractLogModel
{
    protected $fillable = ['name', 'amount', 'active', 'discount_type_code', 'customer_group_id', 'client_id'];

    protected $casts = ['amount' => 'float'];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function customerGroup(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function discountType(): BelongsTo
    {
        return $this->belongsTo(DiscountType::class);
    }
}
