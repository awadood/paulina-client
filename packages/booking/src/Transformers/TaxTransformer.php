<?php

declare(strict_types=1);

namespace Paulina\Booking\Transformers;

use App\Models\Tax;
use League\Fractal\TransformerAbstract;

/**
 * Class TaxTransformer
 * @package Paulina\Booking\Transformers
 * @author Abdul Wadood
 */
class TaxTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Tax $tax
     * @return array
     */
    public function transform(Tax $tax): ?array
    {
        return [
            'name' => $tax->name,
            'amount' => $tax->amount,
            'is_percentage' => $tax->is_percentage,
            'active' => $tax->active,
            'client_id' => $tax->client_id,
        ];
    }
}
