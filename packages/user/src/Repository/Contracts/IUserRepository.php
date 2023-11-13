<?php

declare(strict_types=1);

namespace Paulina\User\Repository\Contracts;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

/**
 * Interface IUserRepository
 * @package Paulina\User\Repository\Contracts
 * @author Abdul Wadood
 */
interface IUserRepository
{
    /**
     * @return \Illuminate\Database\Eloquent\Collection|$this
     */
    public function list(int $clientId): Collection|static;

    public function addNewUser(int $clientId, Employee $employee, Role $role, string $password): Model;

    /**
     * @param \App\Models\User $user
     * @param array $data
     */
    public function update(User $user, array $data): void;
}
