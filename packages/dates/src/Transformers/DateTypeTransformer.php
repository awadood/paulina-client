<?php

declare(strict_types=1);

namespace Paulina\Dates\Transformers;

use App\Models\DateType;
use League\Fractal\TransformerAbstract;

/**
 * Class DateTypeTransformer
 * @package Paulina\Dates\Transformers
 * @author Abdul Wadood
 */
class DateTypeTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\DateType $service
     * @return array
     */
    public function transform(DateType $service): array
    {
        return [
            'id' => $service->id,
            'title' => $service->title,
            'active' => $service->active,
        ];
    }
}
