<?php

declare(strict_types=1);

namespace Paulina\User\Transformers;

use League\Fractal\TransformerAbstract;
use Spatie\Permission\Models\Role;

/**
 * Class RoleTransformer
 * @package Paulina\User\Transformers
 * @author Abdul Wadood
 */
class RoleTransformer extends TransformerAbstract
{
    /**
     * @param \Spatie\Permission\Models\Role $role
     * @return array
     */
    public function transform(Role $role): array
    {
        return [
            'id' => $role->id,
            'name' => $role->name,
            'total_users' => $role->users()->count(),
        ];
    }
}
