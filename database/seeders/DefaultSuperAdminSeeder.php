<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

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

        $defaultSuperAdminEmail = 'amaiastepsmandauerms@gmail.com';
        $superAdmin = User::query()->where('email', $defaultSuperAdminEmail)->first();

        if ($superAdmin) {
            if ($superAdmin->role !== 'super_admin') {
                $superAdmin->role = 'super_admin';
                $superAdmin->save();
            }

            return;
        }

        if (! User::query()->where('role', 'super_admin')->exists()) {
            User::query()->create([
                'name' => 'Super Admin',
                'email' => $defaultSuperAdminEmail,
                'password' => Hash::make('AmaiaStepsMandaUerms!2'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}
