
@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">Project Details</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>{{ $project->name ?? 'Project' }}</h2>
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">Back to Projects</a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <table class="table table-borderless mb-0">
                <tr><th>Project Code</th><td>{{ $project->project_code ?? '—' }}</td></tr>
                <tr><th>Client</th><td>{{ $project->client_name ?? '—' }}</td></tr>
                <tr><th>Type</th><td>{{ ucfirst($project->project_type ?? '—') }}</td></tr>
                <tr><th>Budget</th><td>{{ $project->budget ?? '—' }}</td></tr>
                <tr><th>Status</th><td>{{ ucfirst($project->status ?? '—') }}</td></tr>
                <tr><th>Start Date</th><td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : '—' }}</td></tr>
                <tr><th>End Date</th><td>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : '—' }}</td></tr>
                <tr><th>Office</th><td>{{ optional($project->office)->name ?? '—' }}</td></tr>
                <tr><th>Director</th><td>{{ optional($project->director)->name ?? '—' }}</td></tr>

                {{-- Teams: handle many-to-many safely --}}
                <tr>
                    <th>Team</th>
                    <td>
                        @if(isset($project) && method_exists($project, 'teams'))
                            @php
                                $teams = $project->relationLoaded('teams') ? $project->teams : $project->teams()->get();
                            @endphp

                            @if($teams && $teams->count())
                                {{-- Show comma-separated names --}}
                                {{ $teams->pluck('name')->join(', ') }}
                            @else
                                <span class="text-muted">No team assigned</span>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>

                <tr><th>Created By</th><td>{{ optional($project->creator)->name ?? '—' }}</td></tr>
                <tr><th>Description</th><td>{{ $project->description ?? 'No description provided' }}</td></tr>
            </table>
        </div>
    </div>

    <!-- Phases -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Phases</h5>

            @if($project->phases && $project->phases->count())
                @foreach($project->phases as $phase)
                    <div class="mb-3">
                        <h6 class="mb-1">{{ $phase->name ?? 'Phase' }}</h6>

                        @if($phase->tasks && $phase->tasks->count())
                            <div class="table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Task</th>
                                            <th>Assigned To</th>
                                            <th>Status</th>
                                            <th>Due</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($phase->tasks as $task)
                                            <tr>
                                                <td>{{ $task->title ?? ($task->name ?? 'Task') }}</td>
                                                <td>{{ optional($task->assignee)->name ?? 'Unassigned' }}</td>
                                                <td>
                                                    @php $tstatus = strtolower($task->status ?? 'unknown'); @endphp
                                                    <span class="badge
                                                        @if($tstatus === 'completed') bg-success
                                                        @elseif($tstatus === 'in-progress' || $tstatus === 'inprogress' || $tstatus === 'in progress') bg-info
                                                        @elseif($tstatus === 'cancelled' || $tstatus === 'canceled') bg-danger
                                                        @else bg-secondary @endif">
                                                        {{ ucfirst($task->status ?? 'unknown') }}
                                                    </span>
                                                </td>
                                                <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">No tasks for this phase.</p>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="text-muted">No phases defined for this project.</p>
            @endif
        </div>
    </div>
</div>
@endsection
