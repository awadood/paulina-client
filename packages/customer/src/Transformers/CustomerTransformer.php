<?php

declare(strict_types=1);

namespace Paulina\Customer\Transformers;

use App\Models\Customer;
use League\Fractal\TransformerAbstract;

/**
 * Class CustomerTransformer
 * @package Paulina\Customer\Transformers
 * @author Abdul Wadood
 */
class CustomerTransformer extends TransformerAbstract
{
    /**
     * @param \App\Models\Customer $customer
     * @return array
     */
    public function transform(Customer $customer): array
    {
        return [
            'id' => $customer->id,
            'name' => $customer->name,
            'contact_number' => $customer->contact_number,
            'email' => $customer->email ?? '',
            'profession' => $customer->profession ?? '',
            'dob' => $customer->dob ?? '',
            'nationality' => $customer->nationality ?? '',
            'conditions' => $customer->conditions ?? '',
            'booking_allowed' => $customer->booking_allowed,
            'notes' => $customer->notes ?? '',
            'group_id' => $customer->group->id,
            'group_name' => $customer->group->name,
            'group_active' => $customer->group->active,
        ];
    }
}
