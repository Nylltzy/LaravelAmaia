<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Super Admin
    |--------------------------------------------------------------------------
    |
    | The first super admin account is created by DefaultSuperAdminSeeder.
    | The password comes from the environment only. Never put a real password
    | in this file or in the seeder.
    |
    */

    'email' => env('SUPER_ADMIN_EMAIL', 'amaiastepsmandauerms@gmail.com'),

    'password' => env('SUPER_ADMIN_PASSWORD'),

];
