<?php

declare(strict_types=1);

namespace Paulina\User\Repository;

use App\Models\Employee;
use App\Models\User;
use App\Models\UserStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Paulina\User\Repository\Contracts\IUserRepository;
use Spatie\Permission\Models\Role;

/**
 * Class UserRepository
 * @package Paulina\User\Repository
 * @author Abdul Wadood
 */
class UserRepository implements IUserRepository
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

    public function addNewUser(int $clientId, Employee $employee, Role $role, string $password): Model
    {
        DB::beginTransaction();
        $user = User::create([
            'name' => $employee->legal_name,
            'email' => $employee->email,
            'password' => Hash::make($password),
            'user_status_code' => UserStatus::SYSTEM_USER,
            'client_id' => $clientId,
        ]);
        $user->assignRole($role);
        DB::commit();

        return $user;
    }

    /**
     * @inheritDoc
     */
    public function update(User $user, array $data): void
    {
        $data['password'] = isset($data['password']) ? Hash::make($data['password']) : $user->password;
        $user->update($data);
    }
}
