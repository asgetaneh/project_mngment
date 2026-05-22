<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use Carbon\Carbon;

class OneCompletedProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'name' => 'Demo Completed Project',
            'project_code' => 'COMP-001', // required by your schema
            'code' => 'COMP-001',
            'description' => 'A single completed project added for reporting/demo purposes.',
            'status' => 'completed', // match your app's expected status value
            'start_date' => Carbon::now()->subMonths(3)->toDateString(),
            'end_date' => Carbon::now()->toDateString(),
            'progress' => 100,
            'is_active' => true,
            // add required foreign keys here if your table requires them, e.g. 'owner_id' => 1
        ]);
    }
}
