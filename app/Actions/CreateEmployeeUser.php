<?php
declare(strict_types=1);

namespace App\Actions;

use App\Models\Employee;
use App\Models\User;
use App\Util\Constant;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Fortify\Rules\Password;

/**
 * Class CreateEmployeeUser
 * @package App\Actions\Fortify
 * @author Abdul Wadood
 */
class CreateEmployeeUser implements CreatesNewUsers
{
    /**
     * Validates and create a new employee user. And assigns the employee role
     * and sync the permissions.
     *
     * @param array $input
     * @return \App\Models\User
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc,dns', Rule::unique(User::class)],
            'password' => ['required', 'string', new Password()],
            'employee_id' => ['required', 'integer'],
        ])->validate();

        DB::beginTransaction();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'user_status_code' => Constant::USER_STATUS_ACTIVE,
        ]);
        $user->assignRole($input['user_type']);

        if (Arr::exists($input, 'permissions') && count($input['permissions']) > 0) {
            // in case permissions are given, update the permissions regardless of role.
            $user->syncPermissions($input['permissions']);
        }

        $employee = Employee::findOrFail($input['employee_id']);
        $employee->update(['user_id' => $user->id]);

        DB::commit();

        return $user;
    }
}
