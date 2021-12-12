<?php
declare(strict_types=1);

namespace Paulina\Product\Transformers;

use App\Models\Product;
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
            'quantity' => 15,//'from stock items',
            'notify_stock_quantity' => 5,//'from stock items',
            'stock_status' => 'LOW_STOCK',
            'cost_price' => '3.3',
            'retail_price' => '3.3',
            'sales_commission' => '3.3',
            'notes' => 'from stock items',
        ];
    }
}
