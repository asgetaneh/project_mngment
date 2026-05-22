<?php

namespace App\Exports;

use App\Models\Team;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeamPerformanceExport implements FromQuery, WithHeadings, WithMapping
{
    protected $teamId;

    public function __construct($teamId)
    {
        $this->teamId = $teamId;
    }

    public function query()
    {
        return Team::with(['projects.phases.tasks'])
            ->where('id', $this->teamId);
    }

    public function headings(): array
    {
        return [
            'Team Name',
            'Project',
            'Total Tasks',
            'Completed Tasks',
            'Completion Rate (%)',
        ];
    }

    public function map($team): array
    {
        $rows = [];

        foreach ($team->projects as $project) {
            $totalTasks = 0;
            $completedTasks = 0;

            foreach ($project->phases as $phase) {
                $totalTasks += $phase->tasks->count();
                $completedTasks += $phase->tasks->where('status', 'completed')->count();
            }

            $completionRate = ($totalTasks > 0) 
                ? round(($completedTasks / $totalTasks) * 100, 2) 
                : 0;

            $rows[] = [
                $team->name,
                $project->name,
                $totalTasks,
                $completedTasks,
                $completionRate,
            ];
        }

        return $rows;
    }
}