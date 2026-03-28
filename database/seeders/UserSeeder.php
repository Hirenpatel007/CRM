<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@crm.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0100',
            'role' => 'admin',
            'is_active' => true,
            'department' => 'Management',
            'bio' => 'System administrator with full access.',
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ]);

        // Manager
        User::create([
            'name' => 'Sarah Johnson',
            'email' => 'manager@crm.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0101',
            'role' => 'manager',
            'is_active' => true,
            'department' => 'Sales',
            'bio' => 'Sales manager overseeing the team.',
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ]);

        // Sales Reps
        $salesReps = [
            ['name' => 'John Smith', 'email' => 'john@crm.com', 'department' => 'Sales'],
            ['name' => 'Emily Davis', 'email' => 'emily@crm.com', 'department' => 'Sales'],
            ['name' => 'Michael Brown', 'email' => 'michael@crm.com', 'department' => 'Sales'],
            ['name' => 'Jessica Wilson', 'email' => 'jessica@crm.com', 'department' => 'Marketing'],
            ['name' => 'David Lee', 'email' => 'david@crm.com', 'department' => 'Sales'],
        ];

        foreach ($salesReps as $rep) {
            User::create([
                'name' => $rep['name'],
                'email' => $rep['email'],
                'password' => Hash::make('password'),
                'phone' => fake()->phoneNumber(),
                'role' => 'sales_rep',
                'is_active' => true,
                'department' => $rep['department'],
                'bio' => fake()->sentence(8),
                'email_verified_at' => now(),
                'last_login_at' => fake()->dateTimeBetween('-7 days', 'now'),
            ]);
        }

        // Viewer
        User::create([
            'name' => 'Viewer Account',
            'email' => 'viewer@crm.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0199',
            'role' => 'viewer',
            'is_active' => true,
            'department' => 'Management',
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Users seeded: admin@crm.com / manager@crm.com / john@crm.com (password: password)');
    }
}