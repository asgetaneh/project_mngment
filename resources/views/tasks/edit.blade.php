@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item"><a href="{{ route('projects.tasks.index', $project->id) }}">{{ $project->name }} Tasks</a></li>
    <li class="breadcrumb-item active">Edit Task</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Task: {{ $task->title }}</h2>

    <form action="{{ route('projects.tasks.update', [$project->id, $task->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Same fields as create, but pre-filled -->
        <div class="mb-3">
            <label class="form-label">Task Title</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}"
                   class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                <option value="Low" {{ old('priority', $task->priority) == 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ old('priority', $task->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ old('priority', $task->priority) == 'High' ? 'selected' : '' }}>High</option>
            </select>
            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}"
                   class="form-control @error('due_date') is-invalid @enderror">
            @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Assignee</label>
            <select name="assignee_id" class="form-select @error('assignee_id') is-invalid @enderror">
                <option value="">-- None --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('assignee_id', $task->assignee_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('assignee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="To Do" {{ old('status', $task->status) == 'To Do' ? 'selected' : '' }}>To Do</option>
                <option value="In Progress" {{ old('status', $task->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Completed" {{ old('status', $task->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('projects.tasks.index', $project->id) }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Update Task</button>
        </div>
    </form>
</div>
@endsection
