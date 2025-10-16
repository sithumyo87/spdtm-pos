<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        $admin = Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'), // Change this in production
        ]);

        // Assign the Super Admin role
        $adminRole = Role::where('name', 'Super Admin')
                        ->where('guard_name', 'admin')
                        ->first();
        
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }
    }
}