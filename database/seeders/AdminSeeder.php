<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin account for testing
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'), // Change this password after first login
            'phone' => '+1 (123) 456-7890',
            'status' => true,
        ]);

        // Create additional test admins
        Admin::create([
            'name' => 'Admin User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1 (987) 654-3210',
            'status' => true,
        ]);

        // Create an inactive admin for testing
        Admin::create([
            'name' => 'Inactive Admin',
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1 (555) 555-5555',
            'status' => false,
        ]);
    }
}
