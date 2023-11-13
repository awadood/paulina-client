<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class DiscountType
 * @package App\Models
 * @author Abdul Wadood
 */
class DiscountType extends AbstractModel
{
    public const FIXED = 'FIXED';
    public const NEW_PRICE = 'NEW_PRICE';
    public const PERCENTAGE = 'PERCENTAGE';

    protected $fillable = ['code', 'name'];

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function discounts(): HasMany
    {
        return $this->hasMany(Discount::class);
    }
}
