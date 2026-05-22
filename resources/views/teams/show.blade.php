@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('teams.index') }}">Teams</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $team->name }}</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="h4 mb-4">Team: {{ $team->name }}</h2>

    <!-- Team Info -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>Description:</strong> {{ $team->description ?? '—' }}</p>
            <p><strong>Leader:</strong> {{ $team->leader ? $team->leader->name : 'No leader assigned' }}</p>

            <!-- Leader assignment form -->
            <form action="{{ route('teams.assignLeader', $team->id) }}" method="POST" class="mt-3">
                @csrf
                @method('PATCH')
                <div class="input-group">
                    <select name="leader_id" class="form-select">
                        <option value="">No leader</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $team->leader_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" type="submit">Assign Leader</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Member Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('teams.addMember', $team->id) }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-6">
                    <select name="user_id" class="form-select" required>
                        <option value="">Select user to add</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} — {{ $user->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <select name="role" class="form-select" required>
                        <option value="Member">Member</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div class="col-auto">
                    <button class="btn btn-success" type="submit">Add Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Team Members -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Team Members</h5>
        </div>
        <div class="card-body">
            @if(isset($members) && $members->isNotEmpty())
                <table class="table table-striped table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td>{{ $member->user->name }}</td>
                                <td>{{ $member->user->email }}</td>
                                <td>{{ $member->role }}</td>
                                <td>
                                    <form action="{{ route('teams.updateMember', [$team->id, $member->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" onchange="this.form.submit()" class="form-select form-select-sm d-inline w-auto">
                                            <option value="Member" {{ $member->role === 'Member' ? 'selected' : '' }}>Member</option>
                                            <option value="Admin" {{ $member->role === 'Admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </form>

                                    <form action="{{ route('teams.removeMember', [$team->id, $member->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove member?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No members assigned to this team.</p>
            @endif
        </div>
    </div>

    <!-- Projects handled by this team -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Projects</h5>
        </div>
        <div class="card-body">
            @if($team->projects->count())
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Project Name</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Budget</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($team->projects as $project)
                            <tr>
                                <td><a href="{{ route('projects.show', $project->id) }}">{{ $project->name }}</a></td>
                                <td>
                                    <span class="badge 
                                        @if($project->status === 'closure') bg-success
                                        @elseif($project->status === 'execution') bg-info
                                        @elseif($project->status === 'planning') bg-warning
                                        @else bg-secondary @endif">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($project->priority === 'critical') bg-danger
                                        @elseif($project->priority === 'high') bg-warning
                                        @elseif($project->priority === 'medium') bg-info
                                        @else bg-secondary @endif">
                                        {{ ucfirst($project->priority) }}
                                    </span>
                                </td>
                                <td>{{ number_format($project->budget, 2) }} ETB</td>
                                <td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('M d, Y') : '—' }}</td>
                                <td>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : '—' }}</td>
                                <td>
                                    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No projects assigned to this team.</p>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="d-flex justify-content-between">
        <a href="{{ route('teams.index') }}" class="btn btn-secondary">Back</a>
        <div>
            <a href="{{ route('teams.edit', $team->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Delete this team?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
