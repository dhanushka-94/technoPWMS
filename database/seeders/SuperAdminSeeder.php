<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates sample users for each role and subscription level
     */
    public function run(): void
    {
        // ====================================================================
        // ADMINISTRATIVE USERS
        // ====================================================================
        
        // Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@pwms.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'subscription_plan' => 'business',
                'is_active' => true,
            ]
        );

        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@pwms.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'subscription_plan' => 'free',
                'is_active' => true,
            ]
        );

        // ====================================================================
        // FREE PLAN USERS (With 30-day trial)
        // ====================================================================
        
        // Free User 1 - Active Trial
        User::updateOrCreate(
            ['email' => 'free@pwms.com'],
            [
                'name' => 'Free User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'free',
                'trial_started_at' => now(),
                'trial_ends_at' => now()->addDays(30),
                'is_active' => true,
            ]
        );

        // Free User 2 - Trial Expiring Soon (5 days)
        User::updateOrCreate(
            ['email' => 'free2@pwms.com'],
            [
                'name' => 'Free User 2',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'free',
                'trial_started_at' => now()->subDays(25),
                'trial_ends_at' => now()->addDays(5),
                'is_active' => true,
            ]
        );

        // Free User 3 - Trial Expired
        User::updateOrCreate(
            ['email' => 'free3@pwms.com'],
            [
                'name' => 'Free User 3 (Expired)',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'free',
                'trial_started_at' => now()->subDays(35),
                'trial_ends_at' => now()->subDays(5),
                'is_active' => true,
            ]
        );

        // ====================================================================
        // PREMIUM PLAN USERS
        // ====================================================================
        
        // Premium User 1
        User::updateOrCreate(
            ['email' => 'premium@pwms.com'],
            [
                'name' => 'Premium User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'premium',
                'subscription_started_at' => now()->subDays(10),
                'is_active' => true,
            ]
        );

        // Premium User 2
        User::updateOrCreate(
            ['email' => 'premium2@pwms.com'],
            [
                'name' => 'Premium User 2',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'premium',
                'subscription_started_at' => now()->subDays(30),
                'is_active' => true,
            ]
        );

        // Premium User 3
        User::updateOrCreate(
            ['email' => 'premium3@pwms.com'],
            [
                'name' => 'Premium User 3',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'premium',
                'subscription_started_at' => now()->subDays(60),
                'is_active' => true,
            ]
        );

        // ====================================================================
        // BUSINESS PLAN USERS
        // ====================================================================
        
        // Business User 1
        User::updateOrCreate(
            ['email' => 'business@pwms.com'],
            [
                'name' => 'Business User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'business',
                'subscription_started_at' => now()->subDays(15),
                'is_active' => true,
            ]
        );

        // Business User 2
        User::updateOrCreate(
            ['email' => 'business2@pwms.com'],
            [
                'name' => 'Business User 2',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'business',
                'subscription_started_at' => now()->subDays(45),
                'is_active' => true,
            ]
        );

        // Business User 3
        User::updateOrCreate(
            ['email' => 'business3@pwms.com'],
            [
                'name' => 'Business User 3',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'business',
                'subscription_started_at' => now()->subDays(90),
                'is_active' => true,
            ]
        );

        // Business User 4 - Inactive
        User::updateOrCreate(
            ['email' => 'business4@pwms.com'],
            [
                'name' => 'Business User 4 (Inactive)',
                'password' => Hash::make('password'),
                'role' => 'user',
                'subscription_plan' => 'business',
                'subscription_started_at' => now()->subDays(30),
                'is_active' => false,
            ]
        );

        $this->command->info('✅ Sample users created successfully!');
        $this->command->info('');
        $this->command->info('📋 Created Users:');
        $this->command->info('   - 1 Super Admin');
        $this->command->info('   - 1 Admin');
        $this->command->info('   - 3 Free Plan Users (1 active trial, 1 expiring soon, 1 expired)');
        $this->command->info('   - 3 Premium Plan Users');
        $this->command->info('   - 4 Business Plan Users (3 active, 1 inactive)');
        $this->command->info('');
        $this->command->info('🔑 All users have password: password');
    }
}
