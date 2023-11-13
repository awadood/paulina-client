<?php

declare(strict_types=1);

namespace Paulina\Service\Transformers;

use App\Models\ServiceGroup;
use League\Fractal\TransformerAbstract;

/**
 * Class ServiceGroupTransformer
 * @package Paulina\Service\Transformers
 * @author Abdul Wadood
 */
class ServiceGroupTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\ServiceGroup $serviceGroup
     * @return array
     */
    public function transform(ServiceGroup $serviceGroup): array
    {
        return [
            'id' => $serviceGroup->id,
            'name' => $serviceGroup->name,
            'default' => $serviceGroup->default,
            'active' => $serviceGroup->active,
        ];
    }
}
