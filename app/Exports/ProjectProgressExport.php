<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProjectProgressExport implements FromQuery, WithHeadings, WithMapping
{
    protected $projectId;

    public function __construct($projectId)
    {
        $this->projectId = $projectId;
    }

    public function query()
    {
        return Project::with(['phases.tasks'])
            ->where('id', $this->projectId);
    }

    public function headings(): array
    {
        return [
            'Project Name',
            'Phase',
            'Task',
            'Assigned To',
            'Status',
            'Created At',
        ];
    }

    public function map($project): array
    {
        $rows = [];

        foreach ($project->phases as $phase) {
            foreach ($phase->tasks as $task) {
                $rows[] = [
                    $project->name,
                    $phase->name,
                    $task->name,
                    $task->assignee->name,
                    ucfirst($task->status),
                    $task->created_at->format('Y-m-d'),
                ];
            }
        }

        return $rows;
    }
}