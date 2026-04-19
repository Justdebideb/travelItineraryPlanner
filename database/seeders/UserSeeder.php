<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user if not exists
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]);
        }

        // Create traveler user if not exists
        if (!User::where('email', 'traveler@example.com')->exists()) {
            User::create([
                'name' => 'Test Traveler',
                'email' => 'traveler@example.com',
                'password' => Hash::make('password'),
                'role' => 'traveler',
                'is_active' => true,
            ]);
        }
    }
}
