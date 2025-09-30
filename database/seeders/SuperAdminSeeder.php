<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create or update the super admin user
        User::updateOrCreate(
            ['email' => 'admin@kollintventures.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@kollintventures.com',
                'password' => Hash::make('password'),
                'role' => 'admin', // Use 'admin' instead of 'super_admin' if column is too short
                'is_active' => true,
                'is_verified' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
