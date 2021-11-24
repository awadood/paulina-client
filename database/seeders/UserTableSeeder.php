<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserStatus;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Class UserTableSeeder
 * @package Database\Seeders
 * @author Abdul Wadood
 */
class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::truncate();
        UserStatus::truncate();

        $this->seedUserStatuses();

        $users = [
            ['name' => 'Abdul Wadood', 'email' => 'awadoodraj@gmail.com'],
            ['name' => 'Paulina Godlewska', 'email' => 'paulina.godlewska@gmail.com'],
        ];
        $this->seedUsers($users);

        if (env('APP_ENV') !== 'production') {
            $users = [
                ['name' => 'Client Dev', 'email' => 'client@gmail.com'],
                ['name' => 'Employee Dev', 'email' => 'employee@gmail.com'],
                ['name' => 'Client Dev2', 'email' => 'client2@gmail.com'],
                ['name' => 'Employee Dev2', 'email' => 'employee2@gmail.com'],
            ];
            $this->seedUsers($users);

            User::factory(4)->create();
        }
    }

    /**
     * seed user statuses
     */
    private function seedUserStatuses()
    {
        /**
         * TODO I will define the list of statuses depending upon the need.
         * One or statuses will allow the user to login.
         */
        UserStatus::create(['code' => UserStatus::ACTIVE, 'name' => 'Active and can login']);
        UserStatus::create(['code' => UserStatus::TERMINATED, 'name' => 'Account terminated']);
        UserStatus::create(['code' => UserStatus::BLOCKED_BY_ADMIN, 'name' => 'Blocked by admin']);
        UserStatus::create(['code' => UserStatus::BLOCKED_BY_CLIENT, 'name' => 'Blocked by client']);
    }

    /**
     * seed users
     */
    private function seedUsers($users)
    {
        $password = Hash::make('password');
        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $password,
                'email_verified_at' => Carbon::now(),
                'remember_token' => Str::random(10),
                'user_status_code' => UserStatus::ACTIVE,
                'user_status_reason' => 'dummy users for development purpose',
            ]);
        }
    }
}
