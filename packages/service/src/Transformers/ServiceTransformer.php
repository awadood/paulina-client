<?php
declare(strict_types=1);

namespace Paulina\Service\Transformers;

use App\Models\Service;
use League\Fractal\TransformerAbstract;

/**
 * Class ServiceTransformer
 * @package Paulina\Schedule\Transformers
 * @author Abdul Wadood
 */
class ServiceTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Service $service
     * @return array
     */
    public function transform(Service $service): array
    {
        return [
            'id' => $service->id,
            'name' => $service->name,
            'duration' => $service->duration,
            'retail_price' => $service->retail_price,
            'cost_price' => $service->cost_price,
            'commission' => $service->commission,
            'notes' => $service->notes,
            'active' => $service->active,
            'income_source_code' => $service->income_source_code,
            'group_id' => $service->group->id,
            'group_name' => $service->group->name,
            'group_active' => $service->group->active,
        ];
    }
}
