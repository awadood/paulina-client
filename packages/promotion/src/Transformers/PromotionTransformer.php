<?php

declare(strict_types=1);

namespace Paulina\Promotion\Transformers;

use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Support\Str;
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
            'from_date' => (new Carbon($promotion->from_date))->toDateString(),
            'to_date' => (new Carbon($promotion->to_date))->toDateString(),
            'uses_per_customer' => $promotion->uses_per_customer,
            'active' => $promotion->active,
            'rules_serialized' => unserialize($promotion->rules_serialized),
            'sort_order' => $promotion->sort_order ?? 0,
            'times_used' => $promotion->times_used ?? 0,
            'uses_per_coupon' => $promotion->uses_per_coupon ?? 0,
            'status' => Str::title($promotion->status),
        ];
    }
}
