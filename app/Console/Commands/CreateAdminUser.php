<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create admin user for Warung Sembako Management System';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if admin already exists
        $existingAdmin = User::where('email', 'admin@warungsembako.com')->first();
        
        if ($existingAdmin) {
            $this->info('Admin user already exists!');
            $this->info('Email: admin@warungsembako.com');
            $this->info('Password: password');
            return;
        }

        // Create admin user
        $admin = User::create([
            'name' => 'Admin Warung Sembako',
            'email' => 'admin@warungsembako.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        $this->info('Admin user created successfully!');
        $this->info('Email: admin@warungsembako.com');
        $this->info('Password: password');
    }
}
