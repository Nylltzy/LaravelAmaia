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
            $superAdmin->forceFill([
                'name' => 'Super Admin',
                'password' => Hash::make('AmaiaSteps'),
                'role' => 'super_admin',
                'email_verified_at' => $superAdmin->email_verified_at ?? now(),
            ])->save();

            return;
        }

        User::query()->create([
            'name' => 'Super Admin',
            'email' => $defaultSuperAdminEmail,
            'password' => Hash::make('AmaiaSteps'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);
    }
}
