@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">Edit Project</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Project: {{ $project->name }}</h2>

    <!-- Global error block -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Project Name -->
        <div class="mb-3">
            <label class="form-label">Project Name</label>
            <input type="text" name="name" value="{{ old('name', $project->name) }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Project Code -->
        <div class="mb-3">
            <label class="form-label">Project Code</label>
            <input type="text" name="project_code" value="{{ old('project_code', $project->project_code) }}"
                   class="form-control @error('project_code') is-invalid @enderror" required>
            @error('project_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Client Name -->
        <div class="mb-3">
            <label class="form-label">Client Name</label>
            <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}"
                   class="form-control @error('client_name') is-invalid @enderror" required>
            @error('client_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Project Type -->
        <div class="mb-3">
            <label class="form-label">Project Type</label>
            <select name="project_type" class="form-select @error('project_type') is-invalid @enderror" required>
                <option value="internal" {{ old('project_type', $project->project_type) == 'internal' ? 'selected' : '' }}>Internal</option>
                <option value="external" {{ old('project_type', $project->project_type) == 'external' ? 'selected' : '' }}>External</option>
            </select>
            @error('project_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Budget -->
        <div class="mb-3">
            <label class="form-label">Budget (ETB)</label>
            <input type="number" step="0.01" name="budget" value="{{ old('budget', $project->budget) }}"
                   class="form-control @error('budget') is-invalid @enderror" required>
            @error('budget') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Priority -->
        <div class="mb-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                <option value="low" {{ old('priority', $project->priority) == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority', $project->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority', $project->priority) == 'high' ? 'selected' : '' }}>High</option>
                <option value="critical" {{ old('priority', $project->priority) == 'critical' ? 'selected' : '' }}>Critical</option>
            </select>
            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="initiation" {{ old('status', $project->status) == 'initiation' ? 'selected' : '' }}>Initiation</option>
                <option value="planning" {{ old('status', $project->status) == 'planning' ? 'selected' : '' }}>Planning</option>
                <option value="execution" {{ old('status', $project->status) == 'execution' ? 'selected' : '' }}>Execution</option>
                <option value="monitoring" {{ old('status', $project->status) == 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                <option value="closure" {{ old('status', $project->status) == 'closure' ? 'selected' : '' }}>Closure</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Dates -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date', $project->start_date) }}"
                       class="form-control @error('start_date') is-invalid @enderror" required>
                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ old('end_date', $project->end_date) }}"
                       class="form-control @error('end_date') is-invalid @enderror">
                @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <!-- Office -->
        <div class="mb-3">
            <label class="form-label">Office</label>
            <select name="office_id" class="form-select @error('office_id') is-invalid @enderror" required>
                <option value="">-- Select Office --</option>
                @foreach($offices as $office)
                    <option value="{{ $office->id }}" {{ old('office_id', $project->office_id) == $office->id ? 'selected' : '' }}>
                        {{ $office->name }}
                    </option>
                @endforeach
            </select>
            @error('office_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Director -->
        <div class="mb-3">
            <label class="form-label">Director</label>
            <select name="director_id" class="form-select @error('director_id') is-invalid @enderror" required>
                <option value="">-- Select Director --</option>
                @foreach($directors as $director)
                    <option value="{{ $director->id }}" {{ old('director_id', $project->director_id) == $director->id ? 'selected' : '' }}>
                        {{ $director->name }}
                    </option>
                @endforeach
            </select>
            @error('director_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Teams (multi-select) -->
        <div class="mb-3">
            <label class="form-label">Teams</label>
            <select name="teams[]" class="form-select @error('teams') is-invalid @enderror" multiple required>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}" 
                        {{ (collect(old('teams', $project->teams->pluck('id')))->contains($team->id)) ? 'selected' : '' }}>
                        {{ $team->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple teams.</small>
            @error('teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Submit -->
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Update Project</button>
        </div>
    </form>
</div>
@endsection
