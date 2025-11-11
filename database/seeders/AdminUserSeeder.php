<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'address' => 'Barangay Office',
                'contact_number' => '09123456789',
            ]
        );

        // Update existing user to admin if it exists
        if ($user->wasRecentlyCreated === false) {
            $user->update([
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]);
            $this->command->info('Existing user updated to admin!');
        } else {
            $this->command->info('Admin user created successfully!');
        }

        $this->command->info('Email: admin@example.com');
        $this->command->info('Password: password');
    }
}

