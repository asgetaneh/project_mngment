<?php
// database/seeders/AssignDefaultRolesSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AssignDefaultRolesSeeder extends Seeder
{
    public function run()
    {
        // Ensure roles exist
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'manager']);
        Role::firstOrCreate(['name' => 'member']);
        Role::firstOrCreate(['name' => 'viewer']);

        // Assign admin role to specific user (change email as needed)
        $admin = User::where('email', 'admin@example.com')->first();
        if ($admin) {
            $admin->syncRoles(['admin']);
        }

        // Assign 'viewer' role to all users who have no roles
        $usersWithoutRoles = User::doesntHave('roles')->get();
        foreach ($usersWithoutRoles as $user) {
            $user->assignRole('viewer');
        }

        $this->command->info('Default roles assigned to ' . $usersWithoutRoles->count() . ' users');
    }
}