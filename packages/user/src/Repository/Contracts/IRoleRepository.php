<?php
declare(strict_types=1);

namespace Paulina\User\Repository\Contracts;

use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

/**
 * Interface IRoleRepository
 * @package Paulina\User\Repository\Contracts
 * @author Abdul Wadood
 */
interface IRoleRepository extends IBaseRepository
{
    /**
     * @param int $clientId
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId, int $userId): Collection|static;

    /**
     * @param \Spatie\Permission\Models\Role $role
     * @param array $data
     */
    public function update(Role $role, array $data): void;
}
