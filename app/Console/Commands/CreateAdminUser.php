<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin {email?} {--name=Admin User} {--password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? $this->ask('Email address');
        $name = $this->option('name');
        $password = $this->option('password');

        if (User::where('email', $email)->exists()) {
            $this->error("User with email {$email} already exists!");
            if ($this->confirm('Do you want to update this user to admin?')) {
                $user = User::where('email', $email)->first();
                $user->update([
                    'role' => 'admin',
                    'password' => Hash::make($password),
                ]);
                $this->info("User {$email} updated to admin successfully!");
                return 0;
            }
            return 1;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info("Admin user created successfully!");
        $this->info("Email: {$email}");
        $this->info("Password: {$password}");

        return 0;
    }
}

