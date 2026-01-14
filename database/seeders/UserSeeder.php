<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Main\Enums\ActiveInactiveEnum;

use App\Modules\Main\Enums\UserStatusEnum;
use App\Modules\UserManagement\Models\EkycProgressbar;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::insert([
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@sylnovia.com',
                'password' => Hash::make('12345678'), // It's better to hash the password
                'mobile' => '01644331161',
                'nid' => '1234567890',
                'date_of_birth' => '1990-01-01',
                'email_verified_at' => now(),
                'api_token' => str()->random(20),
                'status' => UserStatusEnum::Verified,

                'remember_token' => str()->random(10),
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => null,
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@sylnovia.com',
                'password' => Hash::make('12345678'), // It's better to hash the password
                'mobile' => '01731632434',
                'nid' => '1234567890',
                'date_of_birth' => '1990-01-01',
                'email_verified_at' => now(),
                'api_token' => str()->random(20),
                'status' => UserStatusEnum::Verified,

                'remember_token' => str()->random(10),
                'created_by' => 1,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => null,
            ]
        ]);

        // progress
        EkycProgressbar::insert([
            [
                'user_id' => 1,
                'basic_registration' => 1,
                'otp_verification' => 1,
            ],
            [
                'user_id' => 2,
                'basic_registration' => 1,
                'otp_verification' => 1,
            ]
        ]);

        // Generate 30 Random Users
        $faker = \Faker\Factory::create();
        for ($i = 0; $i < 30; $i++) {
            $user = User::create([
                'name' => $faker->name,
                'email' => $faker->unique()->safeEmail,
                'password' => Hash::make('password'), // Default password
                'mobile' => $faker->phoneNumber, // Simple faker phone
                'nid' => $faker->numerify('##########'),
                'date_of_birth' => $faker->date('Y-m-d', '2000-01-01'),
                'email_verified_at' => now(),
                'api_token' => str()->random(20),
                'status' => $faker->randomElement([UserStatusEnum::Verified, UserStatusEnum::Pending, UserStatusEnum::Inprogress, UserStatusEnum::Completed, UserStatusEnum::Approved, UserStatusEnum::Rejected]),
                'remember_token' => str()->random(10),
                'created_by' => 1,
                'updated_by' => null,
            ]);

            EkycProgressbar::create([
                'user_id' => $user->id,
                'basic_registration' => 1,
                'otp_verification' => 1,
            ]);
        }
    }
}
