<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'admin@vesbook.local';

        // If running in production, require ADMIN_PASSWORD to be set.
        $envPassword = env('ADMIN_PASSWORD');

        if (app()->environment('production') && empty($envPassword)) {
            // Skip creating a default admin in production without an explicit password.
            return;
        }

        $password = $envPassword ? Hash::make($envPassword) : Hash::make('password');

        User::updateOrCreate([
            'email' => $adminEmail,
        ], [
            'name' => 'Vesbook Admin',
            'password' => $password,
            'is_admin' => true,
        ]);
    }
}
