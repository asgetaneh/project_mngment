<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin User',
                'gender' => 'male',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'office_id' => 1, // Head Office
            ]
        );

        // Director One
        User::firstOrCreate(
            ['username' => 'director1'],
            [
                'name' => 'Director One',
                'gender' => 'male',
                'email' => 'director1@example.com',
                'password' => bcrypt('password'),
                'role' => 'director',
                'office_id' => 1, // Head Office
            ]
        );

        // Director Two
        User::firstOrCreate(
            ['username' => 'director2'],
            [
                'name' => 'Director Two',
                'gender' => 'female',
                'email' => 'director2@example.com',
                'password' => bcrypt('password'),
                'role' => 'director',
                'office_id' => 2, // Branch Office
            ]
        );
    }
}
