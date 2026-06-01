<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@fifa2026.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Editor User
        User::create([
            'name' => 'Editor User',
            'email' => 'editor@fifa2026.com',
            'password' => Hash::make('password123'),
            'role' => 'editor',
        ]);

        // Viewer User
        User::create([
            'name' => 'Viewer User',
            'email' => 'viewer@fifa2026.com',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);

        // Regular User
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);
    }
}
