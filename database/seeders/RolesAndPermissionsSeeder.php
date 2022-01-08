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
            ['team_id' => 1, 'name' => 'Client' ],
            ['team_id' => 1, 'name' => 'Consultant' ],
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
                'permissionss' => [
                    config('permission.route.update-currency'),
                    config('permission.route.update-fiscal-year-month'),
                    config('permission.route.update-month-closing-date'),
                    config('permission.route.update-time-slot-length'),
                    config('permission.route.update-time-zone'),
                    config('permission.route.update-color-code'),
                    config('permission.route.update-span-rate-cc'),
                    config('permission.route.update-span-rate-dc'),
                    config('permission.route.update-gst-rate'),
                    config('permission.route.update-vat-rate'),

                    config('permission.route.create-employee-user'),

                    config('permission.route.client-branch-index'),
                    config('permission.route.client-branch-store'),
                    config('permission.route.client-branch-show'),
                    config('permission.route.client-branch-update'),
                    config('permission.route.client-branch-destroy'),

                    config('permission.route.user-index'),
                    config('permission.route.user-store'),
                    config('permission.route.user-show'),
                    config('permission.route.user-update'),
                    config('permission.route.user-destroy'),
                    config('permission.route.user-role-index'),
                    config('permission.route.user-role-store'),
                    config('permission.route.user-role-show'),
                    config('permission.route.user-role-update'),
                    config('permission.route.user-role-destroy'),
                    config('permission.route.service-group-index'),
                    config('permission.route.service-group-store'),
                    config('permission.route.service-group-show'),
                    config('permission.route.service-group-update'),
                    config('permission.route.service-group-destroy'),
                    config('permission.route.service-index'),
                    config('permission.route.service-store'),
                    config('permission.route.service-show'),
                    config('permission.route.service-update'),
                    config('permission.route.service-destroy'),

                    config('permission.route.customer-group-index'),
                    config('permission.route.customer-group-store'),
                    config('permission.route.customer-group-show'),
                    config('permission.route.customer-group-update'),
                    config('permission.route.customer-group-destroy'),
                    config('permission.route.customer-index'),
                    config('permission.route.customer-store'),
                    config('permission.route.customer-show'),
                    config('permission.route.customer-update'),
                    config('permission.route.customer-destroy'),

                    config('permission.route.date-type-index'),
                    config('permission.route.date-type-store'),
                    config('permission.route.date-type-show'),
                    config('permission.route.date-type-update'),
                    config('permission.route.date-type-destroy'),
                    config('permission.route.document-type-index'),
                    config('permission.route.document-type-store'),
                    config('permission.route.document-type-show'),
                    config('permission.route.document-type-update'),
                    config('permission.route.document-type-destroy'),
                    config('permission.route.legal-date-index'),
                    config('permission.route.legal-date-store'),
                    config('permission.route.legal-date-show'),
                    config('permission.route.legal-date-update'),
                    config('permission.route.legal-date-destroy'),
                    config('permission.route.discount-index'),
                    config('permission.route.discount-store'),
                    config('permission.route.discount-show'),
                    config('permission.route.discount-update'),
                    config('permission.route.discount-destroy'),
                    config('permission.route.expense-index'),
                    config('permission.route.expense-store'),
                    config('permission.route.expense-show'),
                    config('permission.route.expense-update'),
                    config('permission.route.expense-destroy'),
                    config('permission.route.marketing-date-index'),
                    config('permission.route.marketing-date-store'),
                    config('permission.route.marketing-date-show'),
                    config('permission.route.marketing-date-update'),
                    config('permission.route.marketing-date-destroy'),
                    config('permission.route.marketing-project-index'),
                    config('permission.route.marketing-project-store'),
                    config('permission.route.marketing-project-show'),
                    config('permission.route.marketing-project-update'),
                    config('permission.route.marketing-project-destroy'),
                    config('permission.route.schedule-index'),
                    config('permission.route.schedule-store'),
                    config('permission.route.schedule-show'),
                    config('permission.route.schedule-update'),
                    config('permission.route.schedule-destroy'),
                    config('permission.route.schedule-hour-timeline'),
                    config('permission.route.salary-allowance-index'),
                    config('permission.route.salary-allowance-store'),
                    config('permission.route.salary-allowance-show'),
                    config('permission.route.salary-allowance-update'),
                    config('permission.route.salary-allowance-destroy'),
                    config('permission.route.salary-bonus-index'),
                    config('permission.route.salary-bonus-store'),
                    config('permission.route.salary-bonus-show'),
                    config('permission.route.salary-bonus-update'),
                    config('permission.route.salary-bonus-destroy'),
                    config('permission.route.salary-deduction-index'),
                    config('permission.route.salary-deduction-store'),
                    config('permission.route.salary-deduction-show'),
                    config('permission.route.salary-deduction-update'),
                    config('permission.route.salary-deduction-destroy'),
                    config('permission.route.salary-increment-index'),
                    config('permission.route.salary-increment-store'),
                    config('permission.route.salary-increment-show'),
                    config('permission.route.salary-increment-update'),
                    config('permission.route.salary-increment-destroy'),
                    config('permission.route.allowance-index'),
                    config('permission.route.allowance-store'),
                    config('permission.route.allowance-show'),
                    config('permission.route.allowance-update'),
                    config('permission.route.allowance-destroy'),
                    config('permission.route.bonus-index'),
                    config('permission.route.bonus-store'),
                    config('permission.route.bonus-show'),
                    config('permission.route.bonus-update'),
                    config('permission.route.bonus-destroy'),
                    config('permission.route.deduction-index'),
                    config('permission.route.deduction-store'),
                    config('permission.route.deduction-show'),
                    config('permission.route.deduction-update'),
                    config('permission.route.deduction-destroy'),
                    config('permission.route.department-index'),
                    config('permission.route.department-store'),
                    config('permission.route.department-show'),
                    config('permission.route.department-update'),
                    config('permission.route.department-destroy'),
                    config('permission.route.dependant-index'),
                    config('permission.route.dependant-store'),
                    config('permission.route.dependant-show'),
                    config('permission.route.dependant-update'),
                    config('permission.route.dependant-destroy'),
                    config('permission.route.designation-index'),
                    config('permission.route.designation-store'),
                    config('permission.route.designation-show'),
                    config('permission.route.designation-update'),
                    config('permission.route.designation-destroy'),
                    config('permission.route.education-level-index'),
                    config('permission.route.education-level-store'),
                    config('permission.route.education-level-show'),
                    config('permission.route.education-level-update'),
                    config('permission.route.education-level-destroy'),
                    config('permission.route.employee-index'),
                    config('permission.route.specialist-index'),
                    config('permission.route.employee-store'),
                    config('permission.route.employee-show'),
                    config('permission.route.employee-update'),
                    config('permission.route.employee-destroy'),
                    config('permission.route.employee-date-index'),
                    config('permission.route.employee-date-store'),
                    config('permission.route.employee-date-show'),
                    config('permission.route.employee-date-update'),
                    config('permission.route.employee-date-destroy'),
                    config('permission.route.employee-leave-index'),
                    config('permission.route.employee-leave-store'),
                    config('permission.route.employee-leave-show'),
                    config('permission.route.employee-leave-update'),
                    config('permission.route.employee-leave-destroy'),
                    config('permission.route.gratuity-demand-index'),
                    config('permission.route.gratuity-demand-store'),
                    config('permission.route.gratuity-demand-show'),
                    config('permission.route.gratuity-demand-update'),
                    config('permission.route.gratuity-demand-destroy'),
                    config('permission.route.employee-increment-index'),
                    config('permission.route.employee-increment-store'),
                    config('permission.route.employee-increment-show'),
                    config('permission.route.employee-increment-update'),
                    config('permission.route.employee-increment-destroy'),
                    config('permission.route.leave-index'),
                    config('permission.route.leave-store'),
                    config('permission.route.leave-show'),
                    config('permission.route.leave-update'),
                    config('permission.route.leave-destroy'),
                    config('permission.route.product-group-index'),
                    config('permission.route.product-group-store'),
                    config('permission.route.product-group-show'),
                    config('permission.route.product-group-update'),
                    config('permission.route.product-group-destroy'),
                    config('permission.route.product-index'),
                    config('permission.route.product-store'),
                    config('permission.route.product-show'),
                    config('permission.route.product-update'),
                    config('permission.route.product-destroy'),
                    config('permission.route.stock-index'),
                    config('permission.route.stock-store'),
                    config('permission.route.stock-show'),
                    config('permission.route.stock-update'),
                    config('permission.route.stock-destroy'),
                    config('permission.route.stock-item-index'),
                    config('permission.route.stock-item-store'),
                    config('permission.route.stock-item-show'),
                    config('permission.route.stock-item-update'),
                    config('permission.route.stock-item-destroy'),
                    config('permission.route.promotion-index'),
                    config('permission.route.promotion-store'),
                    config('permission.route.promotion-show'),
                    config('permission.route.promotion-update'),
                    config('permission.route.promotion-destroy'),
                    config('permission.route.coupon-index'),
                    config('permission.route.coupon-store'),
                    config('permission.route.coupon-show'),
                    config('permission.route.coupon-update'),
                    config('permission.route.coupon-destroy'),

                    config('permission.route.appointment-agenda'),
                    config('permission.route.appointment-store'),
                    config('permission.route.change-service-status'),
                    config('permission.route.change-payment-status'),
                    config('permission.route.change-specialist'),
                    config('permission.route.change-appointment-time'),
                    config('permission.route.create-bill'),

                ],
            ],
            [
                'email' => 'employee@gmail.com',
                'role' => 'Manager',
                'team_id' => '1',
                'permissions' => [
                    config('permission.route.update-currency'),
                    config('permission.route.update-fiscal-year-month'),
                    config('permission.route.update-month-closing-date'),
                    config('permission.route.update-time-slot-length'),
                    config('permission.route.update-time-zone'),
                ],
            ],
        ];
    }
}
