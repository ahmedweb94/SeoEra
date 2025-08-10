<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        // Create admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'mobile' => '1234567890',
            'password' => Hash::make('password123'),
        ]);

        // Create sample users
        User::create([
            'username' => 'john_doe',
            'email' => 'john@example.com',
            'mobile' => '9876543210',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'username' => 'jane_smith',
            'email' => 'jane@example.com',
            'mobile' => '5555555555',
            'password' => Hash::make('password123'),
        ]);
    }
}
