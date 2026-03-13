<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create instructor user
        User::create([
            'name' => 'John Instructor',
            'email' => 'instructor@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'instructor',
            'email_verified_at' => now(),
        ]);

        // Create student user
        User::create([
            'name' => 'Jane Student',
            'email' => 'student@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        // Create unverified student
        User::create([
            'name' => 'Bob Unverified',
            'email' => 'unverified@educonnect.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'email_verified_at' => null, // Not verified!
        ]);
    }
}
