<?php
declare(strict_types=1);

namespace Paulina\User\Repository;

use App\Models\User;
use App\Repository\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Paulina\User\Repository\Contracts\IUserRepository;

/**
 * Class UserRepository
 * @package Paulina\User\Repository
 * @author Abdul Wadood
 */
class UserRepository extends BaseRepository implements IUserRepository
{
    protected string $model = User::class;

    /**
     * @inheritDoc
     */
    public function list(int $clientId): Collection|static
    {
        return User::with('roles')
            ->where('client_id', $clientId)
            ->where('is_client', false)
            ->orderBy('user_status_code', 'desc')
            ->orderBy('name')
            ->get();
    }

    /**
     * @inheritDoc
     */
    public function update(User $service, array $data): void
    {
        $service->update($data);
    }
}
