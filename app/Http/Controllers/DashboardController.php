<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Project;
use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic metrics
        $totalProjects = Project::count();
        $completedProjects = Project::whereIn('status', ['completed','complete'])->count();
        $activeTeams = \DB::table('project_team')->distinct('team_id')->count('team_id');
        $pendingTasks = Task::whereNotIn('status', ['completed'])->count();

        // Project progress list (top 5 by completion percentage)
        $projects = Project::with(['teams', 'phases.tasks'])
            ->orderBy('name')
            ->get()
            ->map(function ($p) {
                $allTasks = $p->phases->flatMap->tasks;
                $total = $allTasks->count();
                $completed = $allTasks->where('status', 'completed')->count();
                $percent = $total > 0 ? round(($completed / $total) * 100) : 0;
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'category' => $p->project_type ?? '—',
                    'progress' => $percent,
                    'status' => $p->status,
                ];
            });

        $topProgress = $projects->sortByDesc('progress')->take(5);

        // Tasks completed last 7 days
        $days = [];
        $counts = [];
        $today = Carbon::today();
        for ($i = 6; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $days[] = $d->format('D');
            $counts[] = Task::whereDate('updated_at', $d)
                ->where('status', 'completed')
                ->count();
        }

        // Upcoming deadlines (next 14 days)
        $upcoming = Task::whereNotNull('due_date')
            ->whereDate('due_date', '>=', Carbon::today())
            ->whereDate('due_date', '<=', Carbon::today()->addDays(14))
            ->orderBy('due_date')
            ->take(5)
            ->get()
            ->map(function ($t) {
                return [
                    'due_date' => Carbon::parse($t->due_date)->format('M d'),
                    'title' => $t->title ?? ($t->name ?? 'Task'),
                    'project' => optional($t->project)->name ?? '—',
                    'days_left' => Carbon::parse($t->due_date)->diffInDays(Carbon::today()),
                ];
            });

        $metrics = [
            'totalProjects' => $totalProjects,
            'completedProjects' => $completedProjects,
            'activeTeams' => $activeTeams,
            'pendingTasks' => $pendingTasks,
        ];

        // IMPORTANT: point to dashboard/index.blade.php
        return view('dashboard.index', compact(
            'metrics',
            'topProgress',
            'days',
            'counts',
            'upcoming'
        ));
    }
}
