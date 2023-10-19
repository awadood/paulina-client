<?php

declare(strict_types=1);

namespace Paulina\Tax\Transformers;

use App\Models\TaxRate;
use League\Fractal\TransformerAbstract;

/**
 * Class TaxTransformer
 * @package Paulina\Tax\Transformers
 * @author Abdul Wadood
 */
class TaxTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Tax $tax
     * @return array
     */
    public function transform(TaxRate $tax): array
    {
        return [
            'id' => $tax->id,
            'code' => $tax->code,
            'amount' => $tax->amount,
            'is_percentage' => $tax->is_percentage,
            'refundable' => $tax->refundable,
            'country_code' => $tax->country_code,
            'region_code' => $tax->region_code,
            'post_code' => $tax->post_code,
            'zip_is_range' => $tax->zip_is_range,
            'zip_from' => $tax->zip_from,
            'zip_to' => $tax->zip_to,
            'active' => $tax->active,
        ];
    }
}
