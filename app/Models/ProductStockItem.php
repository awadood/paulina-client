<?php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductStockItem
 * @package App\Models
 * @author Abdul Wadood
 */
class ProductStockItem extends AbstractLogModel
{
    protected $fillable = [
        'cost_price',
        'retail_price',
        'sales_commission',
        'notes',
        'quantity',
        'notify_stock_quantity',
        'product_id',
        'product_stock_id',
    ];

    // Relationships

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function productStock(): BelongsTo
    {
        return $this->belongsTo(ProductStock::class);
    }
}
