@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $project->name }} Tasks</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4">Tasks for Project: {{ $project->name }}</h2>
        <a href="{{ route('projects.tasks.create', $project->id) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Task
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            @if($tasks->count())
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Assignee</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr>
                                <td><strong>{{ $task->title }}</strong></td>
                                <td>{{ $task->description ?? '—' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($task->priority === 'High') bg-danger 
                                        @elseif($task->priority === 'Medium') bg-warning 
                                        @else bg-secondary @endif">
                                        {{ $task->priority }}
                                    </span>
                                </td>
                                <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : '—' }}</td>
                                <td>{{ $task->assignee ? $task->assignee->name : 'Unassigned' }}</td>
                                <td>
                                    <span class="badge 
                                        @if($task->status === 'Completed') bg-success 
                                        @elseif($task->status === 'In Progress') bg-info 
                                        @else bg-secondary @endif">
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td>{{ $task->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('projects.tasks.edit', [$project->id, $task->id]) }}" class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('projects.tasks.destroy', [$project->id, $task->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No tasks found for this project.</p>
            @endif
        </div>
    </div>
</div>
@endsection
