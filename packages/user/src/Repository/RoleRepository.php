<?php
declare(strict_types=1);

namespace Paulina\User\Repository;

use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\User\Repository\Contracts\IRoleRepository;
use Spatie\Permission\Models\Role;

/**
 * Class RoleRepository
 * @package Paulina\Role\Repository
 * @author Abdul Wadood
 */
class RoleRepository extends BaseRepository implements IRoleRepository
{
    protected string $model = Role::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId, int $userId): Collection|static
    {
        return Role::where('team_id', $clientId)->orderBy('name')->get();
    }

    /**
     * @inheritDoc
     */
    public function update(Role $role, array $data): void
    {
        $role->update($data);
    }
}
