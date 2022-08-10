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
            ['name' => 'Abdul Wadood', 'email' => 'awadoodraj@gmail.com', 'client_id' => null],
            ['name' => 'Paulina Godlewska', 'email' => 'paulina.godlewska@gmail.com', 'client_id' => null],
        ];
        $this->seedUsers($users);

        if (env('APP_ENV') !== 'production') {
            $users = [
                ['name' => 'Client Dev', 'email' => 'client@gmail.com', 'is_client' => true, 'client_id' => 1],
                ['name' => 'Employee Dev', 'email' => 'employee@gmail.com', 'client_id' => 1],
                ['name' => 'Client Dev2', 'email' => 'client2@gmail.com', 'is_client' => true, 'client_id' => 2],
                ['name' => 'Employee Dev2', 'email' => 'employee2@gmail.com', 'client_id' => 2],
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
        UserStatus::create(['code' => UserStatus::SYSTEM_USER, 'name' => 'Can login']);
        UserStatus::create(['code' => UserStatus::TERMINATED, 'name' => 'Account terminated']);
        UserStatus::create(['code' => UserStatus::SUSPENDED, 'name' => 'Suspended']);
    }

    /**
     * seed users
     */
    private function seedUsers($users)
    {
        $password = Hash::make('password');
        $data = [];
        foreach ($users as $user) {
            $data[] = [
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $password,
                'email_verified_at' => Carbon::now(),
                'remember_token' => Str::random(10),
                'user_status_code' => UserStatus::SYSTEM_USER,
                'user_status_reason' => 'dummy users for development purpose',
                'is_client' => $user['is_client'] ?? false,
                'client_id' => $user['client_id'],
            ];
        }
        User::insert($data);
    }
}
