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
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'role')) {
            return;
        }

        if (! Schema::hasColumn('users', 'role')) {
            return;
        }

        $defaultSuperAdminEmail = 'amaiastepsmandauerms@gmail.com';
        $superAdmin = User::where('email', $defaultSuperAdminEmail)->first();

        if ($superAdmin) {
            if ($superAdmin->role !== 'super_admin') {
                $superAdmin->role = 'super_admin';
                $superAdmin->save();
            }

            return;
        }

        if (! User::where('role', 'super_admin')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => $defaultSuperAdminEmail,
                'password' => Hash::make('AmaiaStepsMandaUerms!2'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}
