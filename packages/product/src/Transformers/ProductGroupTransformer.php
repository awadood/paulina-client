<?php

declare(strict_types=1);

namespace Paulina\Product\Transformers;

use App\Models\ProductGroup;
use League\Fractal\TransformerAbstract;

/**
 * Class ProductGroupTransformer
 * @package Paulina\Product\Transformers
 * @author Abdul Wadood
 */
class ProductGroupTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\ProductGroup $productGroup
     * @return array
     */
    public function transform(ProductGroup $productGroup): array
    {
        return [
            'id' => $productGroup->id,
            'name' => $productGroup->name,
            'default' => $productGroup->default,
            'active' => $productGroup->active,
        ];
    }
}
