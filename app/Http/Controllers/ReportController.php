<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;

class ReportController extends Controller
{
    /**
     * Reports landing page — project status distribution and list.
     */
    public function index()
    {
        // Load projects with teams eager loaded to avoid N+1 in the view
        $projects = Project::with('teams')->orderBy('name')->get();

        return view('reports.index', compact('projects'));
    }

    /**
     * Chart data endpoint for front-end charts.
     *
     * Behavior:
     * - If request has `project_id` -> return last 12 months completed-tasks time series:
     *     { label: 'Completed Tasks', labels: [...months...], values: [...counts...] }
     * - Otherwise -> return normalized project status distribution:
     *     { label: 'Projects by Status', labels: [...], values: [...] }
     */
    public function chartData(Request $request)
    {
        // If a project_id is provided, return monthly completed tasks for that project
        if ($request->filled('project_id')) {
            $projectId = (int) $request->input('project_id');

            // Build last 12 months labels (month short + year)
            $months = [];
            $monthKeys = []; // keys like YYYY-MM for grouping
            $now = Carbon::now();
            for ($i = 11; $i >= 0; $i--) {
                $d = $now->copy()->subMonths($i);
                $months[] = $d->format('M Y');
                $monthKeys[] = $d->format('Y-m');
            }

            // Query completed tasks for the project grouped by year-month
            // Assumes tasks table has `project_id` and `status` and `completed_at` or `updated_at` when completed.
            // We'll use `completed_at` if present, otherwise fall back to `updated_at`.
            $dateColumn = SchemaHasColumn('tasks', 'completed_at') ? 'completed_at' : 'updated_at';

            $rows = Task::query()
                ->select(DB::raw("DATE_FORMAT({$dateColumn}, '%Y-%m') as ym"), DB::raw('count(*) as cnt'))
                ->where('project_id', $projectId)
                ->where('status', 'completed')
                ->whereNotNull($dateColumn)
                ->groupBy('ym')
                ->get()
                ->pluck('cnt', 'ym')
                ->toArray();

            // Map counts into the months array
            $values = array_map(function ($key) use ($rows) {
                return isset($rows[$key]) ? (int) $rows[$key] : 0;
            }, $monthKeys);

            return response()->json([
                'label'  => 'Completed Tasks',
                'labels' => $months,
                'values' => $values,
            ]);
        }

        // Otherwise return normalized status distribution for all projects
       $statusMap = [
    'complete'   => ['complete'],
    'completed'  => ['completed', 'closure', 'closed'], // treat closure as completed
    'inprogress' => ['inprogress', 'in-progress', 'in progress', 'execution', 'running'],
    'cancelled'  => ['cancelled', 'canceled'],
];
 

        // Query raw counts grouped by status
        $raw = Project::query()
            ->select('status', DB::raw('count(*) as cnt'))
            ->groupBy('status')
            ->get()
            ->pluck('cnt', 'status');

        // Initialize counts
        $counts = [
            'complete'   => 0,
            'completed'  => 0,
            'inprogress' => 0,
            'cancelled'  => 0,
            'other'      => 0,
        ];

        foreach ($raw as $status => $cnt) {
            $s = strtolower(trim((string) $status));
            $matched = false;
            foreach ($statusMap as $key => $variants) {
                if (in_array($s, $variants, true)) {
                    $counts[$key] += (int) $cnt;
                    $matched = true;
                    break;
                }
            }
            if (! $matched) {
                $counts['other'] += (int) $cnt;
            }
        }

        $labels = ['Complete', 'Completed', 'In Progress', 'Cancelled', 'Other'];
        $values = [
            $counts['complete'],
            $counts['completed'],
            $counts['inprogress'],
            $counts['cancelled'],
            $counts['other'],
        ];

        return response()->json([
            'label'  => 'Projects by Status',
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    /**
     * Show project progress page for a specific project.
     *
     * This returns the project view that lives under resources/views/projects/projectprogress.blade.php
     * (you previously kept projectprogress in the projects folder).
     */
    public function projectProgressReport($id)
    {
        $project = Project::with(['phases.tasks', 'teams'])->findOrFail($id);

        $totalTasks = $project->phases->flatMap->tasks->count();
        $completedTasks = $project->phases->flatMap->tasks->where('status', 'completed')->count();
        $completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        return view('projects.projectprogress', compact(
            'project',
            'totalTasks',
            'completedTasks',
            'completionPercentage'
        ));
    }

    /**
     * Team performance report (basic).
     *
     * Returns the team performance view. Adjust fields as needed for your UI.
     */
    public function teamPerformanceReport($id)
    {
        $team = Team::with(['members', 'projects.phases.tasks'])->findOrFail($id);

        // Aggregate tasks across projects associated with this team
        $projects = $team->projects ?? collect();
        $totalTasks = 0;
        $completedTasks = 0;

        foreach ($projects as $project) {
            $tasks = $project->phases->flatMap->tasks;
            $totalTasks += $tasks->count();
            $completedTasks += $tasks->where('status', 'completed')->count();
        }

        $completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        // Use a view under resources/views/projects/teamperformance.blade.php (you have that file)
        return view('projects.teamperformance', compact(
            'team',
            'projects',
            'totalTasks',
            'completedTasks',
            'completionPercentage'
        ));
    }
}

/**
 * Helper: check if a table has a column.
 * This small helper avoids fatal errors if `completed_at` doesn't exist.
 */
function SchemaHasColumn(string $table, string $column): bool
{
    try {
        return \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
    } catch (\Throwable $e) {
        return false;
    }
}
