<?php

declare(strict_types=1);

namespace Paulina\Discount\Transformers;

use App\Models\Discount;
use League\Fractal\TransformerAbstract;

/**
 * Class DiscountTransformer
 * @package Paulina\Discount\Transformers
 * @author Abdul Wadood
 */
class DiscountTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Discount $discount
     * @return array
     */
    public function transform(Discount $discount): array
    {
        return [
            'id' => $discount->id,
            'name' => $discount->name,
            'amount' => $discount->amount,
            'active' => $discount->active,
            'discount_type_code' => $discount->discount_type_code,
            'customer_group_id' => $discount->customerGroup?->id,
            'customer_group_name' => $discount->customerGroup?->name,
        ];
    }
}
