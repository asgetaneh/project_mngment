@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('teams.index') }}">Teams</a></li>
    <li class="breadcrumb-item active">Performance Report</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Team Performance Report: {{ $team->name }}</h2>

    <!-- Team Summary -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>Leader:</strong> {{ $team->leader->name ?? '—' }}</p>
            <p><strong>Total Projects:</strong> {{ $metrics['totalProjects'] }}</p>
            <p><strong>Completed Projects:</strong> {{ $metrics['completedProjects'] }}</p>
            <p><strong>Total Tasks:</strong> {{ $metrics['totalTasks'] }}</p>
            <p><strong>Completed Tasks:</strong> {{ $metrics['completedTasks'] }}</p>

            <div class="mt-3">
                <a href="{{ route('teams.export.pdf', $team->id) }}" class="btn btn-sm btn-primary me-2">Export as PDF</a>
                <a href="{{ route('teams.export.excel', $team->id) }}" class="btn btn-sm btn-success">Export as Excel</a>
            </div>
        </div>
    </div>

    <!-- Projects -->
    @forelse ($team->projects as $project)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">{{ $project->name }}</h5>
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> 
                    <span class="badge 
                        @if($project->status === 'execution') bg-info
                        @elseif($project->status === 'closure') bg-success
                        @elseif($project->status === 'planning') bg-warning
                        @elseif($project->status === 'monitoring') bg-primary
                        @else bg-secondary @endif">
                        {{ ucfirst($project->status) }}
                    </span>
                </p>

                @if($project->tasks->count())
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Assignee</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($project->tasks as $task)
                                <tr>
                                    <td>{{ $task->title }}</td>
                                    <td>{{ $task->assignee->name ?? 'Unassigned' }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($task->status === 'completed') bg-success
                                            @elseif($task->status === 'in-progress') bg-info
                                            @else bg-secondary @endif">
                                            {{ ucfirst($task->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $task->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">No tasks for this project yet.</p>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">No projects assigned to this team.</p>
    @endforelse
</div>
@endsection
