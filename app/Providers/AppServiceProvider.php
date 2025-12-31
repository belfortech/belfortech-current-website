<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->ensureDefaultAdminAccount();
    }

    protected function ensureDefaultAdminAccount(): void
    {
        if (app()->runningInConsole() || ! Schema::hasTable('users')) {
            return;
        }

        $email = config('auth.default_admin_email', 'info@belfortech.dev');
        $password = config('auth.default_admin_password', env('DEFAULT_ADMIN_PASSWORD', 'Dubai#2027'));
        $user = User::where('email', $email)->first();

        $canManageRoles = Schema::hasColumn('users', 'role');

        if (! $user) {
            $payload = [
                'name' => 'Belfor Admin',
                'email' => $email,
                'password' => Hash::make($password),
            ];

            if ($canManageRoles) {
                $payload['role'] = User::ROLE_ADMIN;
            }

            User::forceCreate($payload);

            return;
        }

        $updates = [];

        if ($canManageRoles && $user->role !== User::ROLE_ADMIN) {
            $updates['role'] = User::ROLE_ADMIN;
        }

        if ($user->name !== 'Belfor Admin') {
            $updates['name'] = 'Belfor Admin';
        }

        $needsPasswordUpdate = empty($user->password);
        if (! $needsPasswordUpdate) {
            $hashInfo = password_get_info($user->password);
            $isBcrypt = ($hashInfo['algoName'] ?? null) === 'bcrypt';
            if (! $isBcrypt) {
                $needsPasswordUpdate = true;
            } elseif (! Hash::check($password, $user->password)) {
                $needsPasswordUpdate = true;
            }
        }

        if ($needsPasswordUpdate) {
            $updates['password'] = Hash::make($password);
        }

        if (! empty($updates)) {
            $user->forceFill($updates)->save();
        }
    }
}
