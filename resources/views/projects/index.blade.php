@extends('layouts.app')

@section('title', 'All Projects')

@section('content')
<div class="container-fluid">
    <div class="row">
        <main class="col-12">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">All Projects</h3>
                <div>
                    @if(Route::has('projects.create'))
                        <a href="{{ route('projects.create') }}" class="btn btn-primary">Create Project</a>
                    @else
                        <button class="btn btn-primary" disabled>Create Project</button>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    @if(isset($projects) && $projects->count())
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Project Code</th>
                                        <th>Name</th>
                                        <th>Client</th>
                                        <th>Type</th>
                                        <th>Budget</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projects as $project)
                                        <tr>
                                            <td class="align-middle">{{ $project->project_code }}</td>
                                            <td class="align-middle">{{ $project->name }}</td>
                                            <td class="align-middle">{{ $project->client ?? '—' }}</td>
                                            <td class="align-middle">{{ $project->type ?? '—' }}</td>
                                            <td class="align-middle">{{ number_format($project->budget ?? 0, 2) }}</td>
                                            <td class="align-middle">
                                                @php
                                                    $priority = $project->priority ?? '—';
                                                    $priorityClass = 'secondary';
                                                    if (strtolower($priority) === 'critical') $priorityClass = 'danger';
                                                    elseif (strtolower($priority) === 'high') $priorityClass = 'warning text-dark';
                                                @endphp
                                                <span class="badge bg-{{ $priorityClass }}">{{ $priority }}</span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-info">{{ $project->status ?? '—' }}</span>
                                            </td>
                                            <td class="align-middle">
                                                @if(!empty($project->start_date))
                                                    {{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                @if(!empty($project->end_date))
                                                    {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="text-end align-middle">
                                                <div class="btn-group" role="group" aria-label="Actions">
                                                    @if(Route::has('projects.show'))
                                                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-primary">View</a>
                                                    @endif

                                                    @if(Route::has('projects.edit'))
                                                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                                    @endif

                                                    @if(Route::has('projects.destroy'))
                                                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this project?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger">Delete</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="small text-muted">
                                Showing {{ $projects->firstItem() }} to {{ $projects->lastItem() }} of {{ $projects->total() }} projects
                            </div>

                            <div class="d-flex align-items-center">
                                {{-- Previous button --}}
                                @if($projects->onFirstPage())
                                    <button class="btn btn-outline-secondary btn-sm me-2" disabled>Previous</button>
                                @else
                                    <a href="{{ $projects->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Previous</a>
                                @endif

                                {{-- Page links (Bootstrap 5) --}}
                                <nav aria-label="Projects pagination" class="me-2">
                                    {{ $projects->links('pagination::bootstrap-5') }}
                                </nav>

                                {{-- Next button --}}
                                @if($projects->hasMorePages())
                                    <a href="{{ $projects->nextPageUrl() }}" class="btn btn-primary btn-sm">Next</a>
                                @else
                                    <button class="btn btn-primary btn-sm" disabled>Next</button>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            No projects found.
                            @if(Route::has('projects.create'))
                                <div class="mt-2">
                                    <a href="{{ route('projects.create') }}" class="btn btn-primary">Create your first project</a>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </main>
    </div>
</div>
@endsection
