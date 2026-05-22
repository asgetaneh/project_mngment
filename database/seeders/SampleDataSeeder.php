<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Office;
use App\Models\Team;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Offices
        Office::insert([
            ['id' => 1, 'name' => 'Head Office'],
            ['id' => 2, 'name' => 'Branch Office'],
            ['id' => 3, 'name' => 'Regional Office'],
        ]);

        // Teams
        Team::insert([
            ['id' => 1, 'name' => 'Team ict', 'description' => 'Handles internal ICT projects'],
            ['id' => 2, 'name' => 'Team external client', 'description' => 'Focuses on external client projects'],
            ['id' => 3, 'name' => 'Team research &innovation', 'description' => 'Specializes in research and innovation'],
        ]);
    }
}
