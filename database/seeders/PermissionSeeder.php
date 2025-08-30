<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions and roles
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Define core permissions (only essential ones)
        $corePermissions = [
            // User management
            'view_user',
            'create_user',
            'update_user',
            'delete_user',

            // Role management
            'view_role',
            'create_role',
            'update_role',
            'delete_role',

            // Add other essential permissions here
        ];

        // Create permissions in bulk (more efficient)
        foreach ($corePermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Create super_admin role with ALL permissions
        $superAdmin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web'
        ]);
        $superAdmin->syncPermissions(Permission::all());

        // Create admin role with specific permissions
        $adminPermissions = [
            'view_user',
            'create_user',
            'update_user',
            'view_role',
            // Add other limited permissions
        ];

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);
        $admin->syncPermissions($adminPermissions);

        // Create additional roles if needed
        $this->createAdditionalRoles();
    }

    protected function createAdditionalRoles(): void
    {
        // Example: Content Manager role
        $contentManagerPermissions = [
            'view_post',
            'create_post',
            'update_post',
            'view_category',
            'create_category',
            'update_category',
        ];

        Role::firstOrCreate(['name' => 'content_manager', 'guard_name' => 'web'])
            ->syncPermissions($contentManagerPermissions);
    }
}
