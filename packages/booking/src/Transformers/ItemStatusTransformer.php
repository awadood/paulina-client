<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\ProductStockItemStatus;
use League\Fractal\TransformerAbstract;

/**
 * Class ItemStatusTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class ItemStatusTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\ProductStockItemStatus $itemStatus
     * @return array
     */
    public function transform(ProductStockItemStatus $itemStatus): array
    {
        return [
            'id' => $itemStatus->id,
            'name' => $itemStatus->product->name,
            'in_stock' => $itemStatus->in_stock,
            'low_stock' => $itemStatus->low_stock,
            'cost_price' => $itemStatus->cost_price,
            'retail_price' => $itemStatus->retail_price,
            'sales_commission' => $itemStatus->sales_commission,
            'notes' => $itemStatus->notes,
            'quantity' => $itemStatus->quantity,
            'notify_stock_quantity' => $itemStatus->notify_stock_quantity,
            'product_stock_id' => $itemStatus->product_stock_id,
            'product_id' => $itemStatus->product_id,
        ];
    }
}
