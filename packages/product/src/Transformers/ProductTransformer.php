<?php

declare(strict_types=1);

namespace Paulina\Product\Transformers;

use App\Models\Product;
use App\Models\ProductStockItemStatus;
use League\Fractal\TransformerAbstract;

/**
 * Class ProductTransformer
 * @package Paulina\Product\Transformers
 * @author Abdul Wadood
 */
class ProductTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Product $product
     * @return array
     */
    public function transform(Product $product): array
    {
        $status = ProductStockItemStatus::OUT_OF_STOCK;
        if ($product->stockItemStatus?->in_stock) {
            $status = $product->stockItemStatus?->low_stock ?
                ProductStockItemStatus::LOW_STOCK : ProductStockItemStatus::IN_STOCK;
        }

        return [
            'id' => $product->id,
            'name' => $product->name,
            'barcode' => $product->barcode,
            'size' => $product->size,
            'color' => $product->color,
            'usage' => $product->usage,
            'company' => $product->company,
            'company_contact' => $product->company_contact,
            'active' => $product->active,
            'group_id' => $product->group->id,
            'group_name' => $product->group->name,
            'group_active' => $product->group->active,
            'quantity' => $product->stockItemStatus?->quantity ?? '',
            'notify_stock_quantity' => $product->stockItemStatus?->notify_stock_quantity ?? '',
            'stock_status' => $status,
            'cost_price' => $product->stockItemStatus?->cost_price ?? '',
            'retail_price' => $product->stockItemStatus?->retail_price ?? '',
            'sales_commission' => $product->stockItemStatus?->sales_commission ?? '',
            'notes' => $product->stockItemStatus?->notes ?? '',
        ];
    }
}
