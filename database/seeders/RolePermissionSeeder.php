<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'create-project', 'edit-project', 'delete-project',
            'create-module', 'create-task', 'assign-task',
            'view-all-projects', 'manage-users'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Roles (with guard_name)
        $roles = [
            'admin',
            'project_manager',
            'developer',
            'tester'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        // Assign permissions
        $admin = Role::findByName('admin', 'web');
        $admin->givePermissionTo(Permission::all());

        $manager = Role::findByName('project_manager', 'web');
        $manager->givePermissionTo([
            'create-project', 'edit-project', 
            'create-module', 'create-task', 'assign-task'
        ]);

        $developer = Role::findByName('developer', 'web');
        $developer->givePermissionTo(['create-task', 'view-all-projects']);

        $tester = Role::findByName('tester', 'web');
        $tester->givePermissionTo(['view-all-projects']);
    }
}