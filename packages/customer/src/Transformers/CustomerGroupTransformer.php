<?php

declare(strict_types=1);

namespace Paulina\Customer\Transformers;

use App\Models\CustomerGroup;
use League\Fractal\TransformerAbstract;

/**
 * Class CustomerGroupTransformer
 * @package Paulina\Customer\Transformers
 * @author Abdul Wadood
 */
class CustomerGroupTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\CustomerGroup $customerGroup
     * @return array
     */
    public function transform(CustomerGroup $customerGroup): array
    {
        return [
            'id' => $customerGroup->id,
            'name' => $customerGroup->name,
            'default' => $customerGroup->default,
            'active' => $customerGroup->active,
        ];
    }
}
