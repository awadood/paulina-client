<?php
declare(strict_types=1);

namespace Paulina\Service\Transformers;

use App\Models\ServiceGroup;
use League\Fractal\TransformerAbstract;

/**
 * Class ServiceGroupTransformer
 * @package Paulina\Schedule\Transformers
 * @author Abdul Wadood
 */
class ServiceGroupTransformer extends TransformerAbstract
{
    private int $sequence = 0;

    /**
     * @param \App\Models\ServiceGroup $service
     * @return array
     */
    public function transform(ServiceGroup $service): array
    {
        return [
            'serial' => ++$this->sequence,
            'id' => $service->id,
            'name' => $service->name,
            'active' => $service->active,
        ];
    }
}
