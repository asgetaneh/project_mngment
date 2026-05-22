
@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Organization Overview</li>
@endsection

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Organization Overview</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Total Users</small>
                <h3 class="mb-0">{{ $totalUsers ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Total Roles</small>
                <h3 class="mb-0">{{ $totalRoles ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Departments</small>
                <h3 class="mb-0">{{ $totalDepartments ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Teams</small>
                <h3 class="mb-0">{{ $totalTeams ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card p-3">
                <h5 class="card-title">Recent Users</h5>
                <ul class="list-group list-group-flush">
                    @forelse($recentUsers as $user)
                        <li class="list-group-item">
                            {{ $user->name }} <small class="text-muted">({{ $user->email }})</small>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No users found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3">
                <h5 class="card-title">Recent Roles</h5>
                <ul class="list-group list-group-flush">
                    @forelse($recentRoles as $role)
                        <li class="list-group-item">
                            {{ $role->name }}
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No roles found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
