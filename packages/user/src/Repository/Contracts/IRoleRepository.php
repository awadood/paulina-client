<?php

declare(strict_types=1);

namespace Paulina\User\Repository\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

/**
 * Interface IRoleRepository
 * @package Paulina\User\Repository\Contracts
 * @author Abdul Wadood
 */
interface IRoleRepository
{
    /**
     * @param int $clientId
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId, int $userId): Collection|static;

    /**
     * @param int $clientId
     * @param array $data
     * @return \Illuminate\Database\Eloquent\Model
     */
    public function registerNewRole(int $clientId, array $data): Model;

    /**
     * @param \Spatie\Permission\Models\Role $role
     * @param array $data
     */
    public function update(Role $role, array $data): void;
}
