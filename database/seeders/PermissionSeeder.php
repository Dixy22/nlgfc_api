<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view_user',
            'create_user',
            'update_user',
            'delete_user',
            'view_role',
            'create_role',
            'update_role',
            'delete_role',
            // Add all other permissions...
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ])->syncPermissions(Permission::all());

        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ])->syncPermissions([
            'view_user',
            'create_user',
            'update_user',
            // Limited permissions for regular admins
        ]);
    }
}
