<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('auth.default_admin_email', 'info@belfortech.dev');
        $password = config('auth.default_admin_password', env('DEFAULT_ADMIN_PASSWORD', 'Dubai#2027'));

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Belfor Admin',
                'password' => Hash::make($password),
                'role' => User::ROLE_ADMIN,
            ]
        );
    }
}
