<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\TaxRate;
use League\Fractal\TransformerAbstract;

/**
 * Class TaxTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class TaxTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\TaxRate $taxRate
     * @return array
     */
    public function transform(TaxRate $taxRate): ?array
    {
        return [
            'code' => $taxRate->code,
            'amount' => $taxRate->amount,
            'is_percentage' => $taxRate->is_percentage,
            'refundable' => $taxRate->refundable,
            'country_code' => $taxRate->country_code,
            'region_code' => $taxRate->region_code,
            'post_code' => $taxRate->post_code,
            'zip_is_range' => $taxRate->zip_is_range,
            'zip_from' => $taxRate->zip_from,
            'zip_to' => $taxRate->zip_to,
            'active' => $taxRate->active,
        ];
    }
}
