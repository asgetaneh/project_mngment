
@extends('layouts.app')

@section('title', 'Create Permission')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Create Permission</h4>
            <small class="text-muted">Add a new permission for roles</small>
        </div>
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">Back to list</a>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('permissions.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Permission Name</label>
                    <input id="name" name="name" type="text" class="form-control" value="{{ old('name') }}" required>
                    <div class="form-text">Unique machine name (e.g., project.create)</div>
                </div>

                <div class="mb-3">
                    <label for="label" class="form-label">Label</label>
                    <input id="label" name="label" type="text" class="form-control" value="{{ old('label') }}">
                    <div class="form-text">Human friendly label (optional)</div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
