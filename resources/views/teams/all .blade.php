@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('organization.overview') }}">Organization</a></li>
    <li class="breadcrumb-item active">All Teams</li>
@endsection

@section('title', 'All Teams')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">All Teams</h1>

        <div>
            @if(Route::has('teams.create'))
                <a href="{{ route('teams.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Create Team
                </a>
            @else
                <button class="btn btn-primary" disabled>
                    <i class="fas fa-plus me-1"></i> Create Team
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Leader</th>
                            <th class="text-center">Members</th>
                            <th class="text-center">Projects</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($teams as $team)
                            <tr>
                                <td>
                                    <strong>{{ $team->name }}</strong>
                                    @if(!empty($team->slug))
                                        <div class="small text-muted">{{ $team->slug }}</div>
                                    @endif
                                </td>

                                <td class="text-truncate" style="max-width: 320px;">
                                    {{ \Illuminate\Support\Str::limit($team->description ?? '—', 80) }}
                                </td>

                                <td>
                                    {{ optional($team->leader)->name ?? 'No leader' }}
                                </td>

                                <td class="text-center">
                                    {{ $team->members_count ?? (method_exists($team, 'members') ? $team->members->count() : 0) }}
                                </td>

                                <td class="text-center">
                                    {{ $team->projects_count ?? (method_exists($team, 'projects') ? $team->projects->count() : 0) }}
                                </td>

                                <td>
                                    @if($team->created_at)
                                        {{ $team->created_at->format('M d, Y') }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="btn-group" role="group" aria-label="Team actions">
                                        @if(Route::has('teams.show'))
                                            <a href="{{ route('teams.show', $team->id) }}" class="btn btn-sm btn-info">View</a>
                                        @endif

                                        @if(Route::has('teams.dashboard'))
                                            <a href="{{ route('teams.dashboard', $team->id) }}" class="btn btn-sm btn-secondary">Dashboard</a>
                                        @endif

                                        @if(Route::has('teams.edit'))
                                            <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        @endif

                                        @if(Route::has('teams.destroy'))
                                            <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this team?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No teams found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination footer --}}
        <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="small text-muted mb-2 mb-md-0">
                @if($teams->total() > 0)
                    Showing {{ $teams->firstItem() }} to {{ $teams->lastItem() }} of {{ $teams->total() }} teams
                @else
                    0 teams
                @endif
            </div>

            <div class="d-flex align-items-center">
                {{-- Previous button --}}
                @if($teams->onFirstPage())
                    <button class="btn btn-outline-secondary btn-sm me-2" disabled>Previous</button>
                @else
                    <a href="{{ $teams->previousPageUrl() }}" class="btn btn-outline-secondary btn-sm me-2">Previous</a>
                @endif

                {{-- Page links --}}
                <nav aria-label="Teams pagination" class="me-2">
                    {{ $teams->links('pagination::bootstrap-5') }}
                </nav>

                {{-- Next button --}}
                @if($teams->hasMorePages())
                    <a href="{{ $teams->nextPageUrl() }}" class="btn btn-primary btn-sm">Next</a>
                @else
                    <button class="btn btn-primary btn-sm" disabled>Next</button>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
