<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SampleDataSeeder::class,   // Offices + Teams first
            UsersTableSeeder::class,   // Users after offices exist
          
        ]);
    }
}
