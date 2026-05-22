@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h2>Task Details</h2>
        <a href="{{ route('projects.tasks.index', $project->id) }}" class="btn btn-secondary">
            Back to Tasks
        </a>
    </div>

    <!-- Task Details Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">{{ $task->title }}</h4>
            <p class="card-text">{{ $task->description }}</p>

            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Project:</strong> {{ $task->project->name }}</li>
                <li class="list-group-item">
                    <strong>Priority:</strong>
                    <span class="badge 
                        @if($task->priority === 'High') bg-danger 
                        @elseif($task->priority === 'Medium') bg-warning 
                        @else bg-success @endif">
                        {{ $task->priority }}
                    </span>
                </li>
                <li class="list-group-item">
                    <strong>Status:</strong>
                    <span class="badge 
                        @if($task->status === 'Completed') bg-success 
                        @elseif($task->status === 'In Progress') bg-info 
                        @else bg-secondary @endif">
                        {{ $task->status }}
                    </span>
                </li>
                <li class="list-group-item"><strong>Due Date:</strong> {{ $task->due_date }}</li>
                <li class="list-group-item"><strong>Assignee:</strong> {{ $task->assignee->name ?? 'Unassigned' }}</li>
            </ul>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Comments</h5>

            <!-- Add Comment Form -->
            <form action="{{ route('task-comments.store', $task->id) }}" method="POST" class="mb-3">
                @csrf
                <div class="mb-3">
                    <textarea name="comment" class="form-control" rows="2" placeholder="Add a comment..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>

            <!-- List of Comments -->
            @forelse($task->comments as $comment)
                <div class="border rounded p-3 mb-2">
                    <strong>{{ $comment->user->name }}</strong>
                    <p class="mb-1">{{ $comment->comment }}</p>
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>

                    @if(auth()->id() === $comment->user_id)
                        <!-- Edit Form -->
                        <form action="{{ route('task-comments.update', $comment->id) }}" method="POST" class="mt-2">
                            @csrf
                            @method('PUT')
                            <div class="input-group">
                                <input type="text" name="comment" value="{{ $comment->comment }}" class="form-control">
                                <button type="submit" class="btn btn-sm btn-warning">Update</button>
                            </div>
                        </form>

                        <!-- Delete Form -->
                        <form action="{{ route('task-comments.destroy', $comment->id) }}" method="POST" class="mt-2"
                              onsubmit="return confirm('Are you sure you want to delete this comment?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted">No comments yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
