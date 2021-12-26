<?php
declare(strict_types=1);

namespace Paulina\User\Repository\Contracts;

use App\Models\User;
use App\Repository\Contracts\IBaseRepository;
use Illuminate\Database\Eloquent\Collection;

/**
 * Interface IUserRepository
 * @package Paulina\User\Repository\Contracts
 * @author Abdul Wadood
 */
interface IUserRepository extends IBaseRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    /**
     * @param \App\Models\User $user
     * @param array $data
     */
    public function update(User $user, array $data): void;
}
