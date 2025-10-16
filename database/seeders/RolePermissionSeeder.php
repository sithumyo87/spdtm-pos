<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for ADMIN guard
        $adminPermissions = [
            'view dashboard',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage settings'
        ];

        foreach ($adminPermissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'admin'
            ]);
        }

        // Create permissions for WEB guard (regular users)
        $userPermissions = [
            'view profile',
            'edit profile'
        ];

        foreach ($userPermissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create Admin role and assign all admin permissions
        $adminRole = Role::create([
            'name' => 'Super Admin',
            'guard_name' => 'admin'
        ]);
        $adminRole->givePermissionTo(Permission::where('guard_name', 'admin')->get());

        // Create User role and assign user permissions
        $userRole = Role::create([
            'name' => 'User',
            'guard_name' => 'web'
        ]);
        $userRole->givePermissionTo(['view profile', 'edit profile']);
    }
}