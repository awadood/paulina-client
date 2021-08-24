<?php
declare(strict_types=1);

namespace Paulina\Promotion\Transformers;

use App\Models\Promotion;
use League\Fractal\TransformerAbstract;

/**
 * Class PromotionTransformer
 * @package Paulina\Promotion\Transformers
 * @author Abdul Wadood
 */
class PromotionTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Promotion $promotion
     * @return array
     */
    public function transform(Promotion $promotion): array
    {
        return [
            'id' => $promotion->id,
            'description' => $promotion->description,
            'from_date' => $promotion->from_date,
            'to_date' => $promotion->to_date,
            'uses_per_customer' => $promotion->uses_per_customer,
            'active' => $promotion->active,
            'rules_serialized' => unserialize($promotion->rules_serialized),
            'sort_order' => $promotion->sort_order,
            'times_used' => $promotion->times_used,
            'uses_per_coupon' => $promotion->uses_per_coupon,
            'created_at' => $promotion->created_at,
            'updated_at' => $promotion->updated_at,
        ];
    }
}
