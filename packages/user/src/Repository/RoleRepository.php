<?php

declare(strict_types=1);

namespace Paulina\User\Repository;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Paulina\User\Repository\Contracts\IRoleRepository;
use Spatie\Permission\Models\Role;

/**
 * Class RoleRepository
 * @package Paulina\Role\Repository
 * @author Abdul Wadood
 */
class RoleRepository implements IRoleRepository
{
    protected string $model = Role::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId, int $userId): Collection|static
    {
        return Role::with('users')->where('team_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function registerNewRole(int $clientId, array $data): Model
    {
        DB::beginTransaction();
        $role = Role::create(['team_id' => $clientId, 'name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions']);
        DB::commit();
        return $role;
    }

    /**
     * @inheritDoc
     */
    public function update(Role $role, array $data): void
    {
        $role->update($data);
    }
}
