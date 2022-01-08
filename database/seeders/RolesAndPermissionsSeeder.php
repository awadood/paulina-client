<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Class RolesAndPermissionsSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::truncate();
        Permission::truncate();

        //create permissions
        $allPermissions = Arr::collapse(config('permission.route'));
        Permission::insert(collect($allPermissions)->map(function ($permission) {
            return ['name' => $permission, 'guard_name' => 'web'];
        })->toArray());

        //create roles
        Role::insert(collect($this->roles())->map(function ($role) {
            return ['team_id' => $role['team_id'], 'name' => $role['name'], 'guard_name' => 'web'];
        })->toArray());

        $this->assignPermissionsToRolesAndUsers($this->superAdminUsers());

        if (env('APP_ENV') !== 'production') {
            $this->assignPermissionsToRolesAndUsers($this->dummyUsers());
        }
    }

    /**
     * @param $usersData
     */
    private function assignPermissionsToRolesAndUsers($usersData)
    {
        foreach ($usersData as $data) {
            app(PermissionRegistrar::class)->setPermissionsTeamId($data['team_id']);
            $role = Role::firstWhere('name', $data['role']);
            $role->syncPermissions($data['permissions']);

            /** @var \App\Models\User $user */
            $user = User::firstWhere('email', $data['email']);
            $user->assignRole($role);
        }
    }

    private function roles(): array
    {
        return [
            ['team_id' => 0, 'name' => 'Super Admin' ],
            ['team_id' => 0, 'name' => 'Administrator' ],
            ['team_id' => 0, 'name' => 'Accountant' ],
            ['team_id' => null, 'name' => 'Client' ],
            ['team_id' => 1, 'name' => 'Manager' ],
            ['team_id' => 1, 'name' => 'Owner' ],
            ['team_id' => 1, 'name' => 'Supervisor' ],
        ];
    }

    /**
     * It must return all the permissions for super administrators
     *
     * @return array
     */
    private function superAdminUsers(): array
    {
        return [
            [
                'email' => 'awadoodraj@gmail.com',
                'role' => 'Super Admin',
                'team_id' => '0',
                'permissions' => [],
            ],
            [
                'email' => 'paulina.godlewska@gmail.com',
                'role' => 'Administrator',
                'team_id' => '0',
                'permissions' => [
                    config('permission.route.update-currency'),
                    config('permission.route.update-fiscal-year-month'),
                    config('permission.route.update-month-closing-date'),
                    config('permission.route.update-time-slot-length'),
                    config('permission.route.update-time-zone'),
                    config('permission.route.update-color-code'),

                    config('permission.route.create-admin-user'),
                    config('permission.route.create-client-user'),
                ],
            ],
        ];
    }

    /**
     * It must return all the permissions for clients and emails.
     *
     * @return array
     */
    private function dummyUsers(): array
    {
        return [
            [
                'email' => 'client@gmail.com',
                'role' => 'Client',
                'team_id' => 1,
                'permissions' => config('permission.route.client'),
            ],
            [
                'email' => 'employee@gmail.com',
                'role' => 'Manager',
                'team_id' => 1,
                'permissions' => [
                    config('permission.route.client.update-currency'),
                    config('permission.route.client.update-fiscal-year-month'),
                    config('permission.route.client.update-month-closing-date'),
                    config('permission.route.client.update-time-slot-length'),
                    config('permission.route.client.update-time-zone'),
                ],
            ],
        ];
    }
}
