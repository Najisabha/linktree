<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Admin Account
    |--------------------------------------------------------------------------
    |
    | Used by AdminSeeder to create or update the primary admin user.
    |
    */

    'name' => env('ADMIN_NAME', 'Admin'),

    'email' => env('ADMIN_EMAIL', 'admin@admin.com'),

    'password' => env('ADMIN_PASSWORD', 'Admin123'),

];
