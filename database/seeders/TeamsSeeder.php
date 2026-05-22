<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamsSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 teams
        Team::factory(5)->create()->each(function ($team) {
            // Attach 3 random users to each team
            $users = User::inRandomOrder()->take(3)->pluck('id');
            $team->users()->attach($users);
        });
    }
}