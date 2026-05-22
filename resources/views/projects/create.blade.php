@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Create New Project</h2>

    <form action="{{ route('projects.store') }}" method="POST">
        @csrf

        <!-- Project Name -->
        <div class="mb-3">
            <label class="form-label">Project Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Project Code -->
        <div class="mb-3">
            <label class="form-label">Project Code</label>
            <input type="text" name="project_code" value="{{ old('project_code') }}"
                   class="form-control @error('project_code') is-invalid @enderror" required>
            @error('project_code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Client Name -->
        <div class="mb-3">
            <label class="form-label">Client Name</label>
            <input type="text" name="client_name" value="{{ old('client_name') }}"
                   class="form-control @error('client_name') is-invalid @enderror" required>
            @error('client_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Project Type -->
        <div class="mb-3">
            <label class="form-label">Project Type</label>
            <select name="project_type" class="form-select @error('project_type') is-invalid @enderror" required>
                <option value="internal" {{ old('project_type') == 'internal' ? 'selected' : '' }}>Internal</option>
                <option value="external" {{ old('project_type') == 'external' ? 'selected' : '' }}>External</option>
            </select>
            @error('project_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Budget -->
        <div class="mb-3">
            <label class="form-label">Budget (ETB)</label>
            <input type="number" step="0.01" name="budget" value="{{ old('budget') }}"
                   class="form-control @error('budget') is-invalid @enderror" required>
            @error('budget')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Priority -->
        <div class="mb-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                <option value="critical" {{ old('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
            </select>
            @error('priority')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="initiation" {{ old('status') == 'initiation' ? 'selected' : '' }}>Initiation</option>
                <option value="planning" {{ old('status') == 'planning' ? 'selected' : '' }}>Planning</option>
                <option value="execution" {{ old('status') == 'execution' ? 'selected' : '' }}>Execution</option>
                <option value="monitoring" {{ old('status') == 'monitoring' ? 'selected' : '' }}>Monitoring</option>
                <option value="closure" {{ old('status') == 'closure' ? 'selected' : '' }}>Closure</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Dates -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ old('start_date') }}"
                       class="form-control @error('start_date') is-invalid @enderror" required>
                @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ old('end_date') }}"
                       class="form-control @error('end_date') is-invalid @enderror">
                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
       <!-- Office -->
<div class="mb-3">
    <label class="form-label">Office</label>
    <input type="text" name="office" value="{{ old('office') }}"
           class="form-control @error('office') is-invalid @enderror" placeholder="Enter office name" required>
    @error('office')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Director -->
<div class="mb-3">
    <label class="form-label">Director</label>
    <input type="text" name="director" value="{{ old('director') }}"
           class="form-control @error('director') is-invalid @enderror" placeholder="Enter director name" required>
    @error('director')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Team -->
<div class="mb-3">
    <label class="form-label">Team</label>
    <input type="text" name="team" value="{{ old('team') }}"
           class="form-control @error('team') is-invalid @enderror" placeholder="Enter team name" required>
    @error('team')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



        <!-- Submit -->
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Project</button>
        </div>
    </form>
</div>
@endsection
