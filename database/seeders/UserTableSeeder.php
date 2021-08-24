<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserStatus;
use App\Util\Constant;
use Carbon\Carbon;
use Faker\Factory;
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
        $this->seedUsers();
    }

    /**
     * seed users
     */
    private function seedUserStatuses()
    {
        // TODO i will consider status of clients. users will be either active or inactive.
        UserStatus::create(['code' => Constant::USER_STATUS_ACTIVE, 'name' => 'Active and can login']);
        UserStatus::create(['code' => Constant::USER_STATUS_TERMINATED, 'name' => 'Account terminated']);
        UserStatus::create(['code' => Constant::USER_STATUS_BLOCKED_BY_ADMIN, 'name' => 'blocked by admin']);
        UserStatus::create(['code' => Constant::USER_STATUS_BLOCKED_BY_CLIENT, 'name' => 'blocked by client']);
    }

    /**
     * seed users
     */
    private function seedUsers()
    {
        $faker = Factory::create();
        $password = Hash::make('password');
        $users = [
            ['name' => 'Abdul Wadood', 'email' => 'awadoodraj@gmail.com'],
            ['name' => 'Paulina Godlewska', 'email' => 'paulina.godlewska@gmail.com'],
            ['name' => 'Client Dev', 'email' => 'client@gmail.com'],
            ['name' => 'Employee Dev', 'email' => 'employee@gmail.com'],
            ['name' => 'Client Dev2', 'email' => 'client2@gmail.com'],
            ['name' => 'Employee Dev2', 'email' => 'employee2@gmail.com'],
        ];
        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $password,
                'email_verified_at' => Carbon::now(),
                'remember_token' => Str::random(10),
                'user_status_code' => Constant::USER_STATUS_ACTIVE,
                'user_status_reason' => 'dummy users for development purpose',
            ]);
        }

        User::factory(4)->create();
    }
}
