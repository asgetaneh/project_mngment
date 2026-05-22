@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('organization.overview') }}">Organization</a></li>
    <li class="breadcrumb-item"><a href="{{ route('teams.index') }}">All Teams</a></li>
    <li class="breadcrumb-item active">Create Team</li>
@endsection

@section('title', 'Create Team')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <main class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Create Team</strong>
                    <a href="{{ route('teams.index') }}" class="btn btn-sm btn-link">Back to teams</a>
                </div>

                <div class="card-body">
                    <form action="{{ route('teams.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Team name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Leader (optional)</label>
                            <select name="leader_id" class="form-select">
                                <option value="">— No leader —</option>
                                @foreach(\App\Models\User::orderBy('name')->get() as $user)
                                    <option value="{{ $user->id }}" @selected(old('leader_id') == $user->id)>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            @error('leader_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description (optional)</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                            @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('teams.index') }}" class="btn btn-outline-secondary me-2">Cancel</a>
                            <button class="btn btn-primary">Create Team</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
