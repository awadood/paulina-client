<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductStockItemStatus
 * @package App\Models
 * @author Abdul Wadood
 */
class ProductStockItemStatus extends AbstractLogModel
{
    protected $fillable = [
        'in_stock',
        'low_stock',
        'cost_price',
        'retail_price',
        'sales_commission',
        'product_stock_id',
        'product_id',
    ];

    public $timestamps = false;

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function productStock(): BelongsTo
    {
        return $this->belongsTo(ProductStock::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
