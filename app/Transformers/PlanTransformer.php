<?php

declare(strict_types=1);

namespace App\Transformers;

use App\Models\Plan;
use League\Fractal\TransformerAbstract;

/**
 * Class PlanTransformer
 * @package App\Transformers
 * @author Abdul Wadood
 */
class PlanTransformer extends TransformerAbstract
{
    public function transform(Plan $plan): array
    {
        return [
            'id' => $plan->id,
            'name' => $plan->name,
        ];
    }
}
