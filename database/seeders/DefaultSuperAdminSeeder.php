<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DefaultSuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'role')) {
            return;
        }

        $email = (string) config('super_admin.email');
        $superAdmin = User::query()->where('email', $email)->first();

        if ($superAdmin) {
            // Keep the existing password. Only make sure the account stays a super admin.
            $superAdmin->forceFill([
                'name' => 'Super Admin',
                'role' => 'super_admin',
                'email_verified_at' => $superAdmin->email_verified_at ?? now(),
            ])->save();

            return;
        }

        $password = (string) config('super_admin.password');

        if ($password === '') {
            $this->command?->warn('SUPER_ADMIN_PASSWORD is not set in .env. Skipped creating the default super admin.');

            return;
        }

        if (strlen($password) < 8) {
            throw new RuntimeException('SUPER_ADMIN_PASSWORD must have at least 8 characters.');
        }

        User::query()->create([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);
    }
}
