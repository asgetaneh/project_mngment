{{-- resources/views/organization/overview.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Organization Overview</li>
@endsection

@section('content')
<div class="container mt-4">
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Organization Overview</h5>
                        <small class="text-muted">Quick summary of departments, teams, roles and users</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Total Users</small>
                <h3 class="mb-0">{{ $totalUsers ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Roles</small>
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

    {{-- Recent items --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">Recent Users</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentUsers as $u)
                            <li class="list-group-item">
                                <strong>{{ $u->name }}</strong>
                                <div class="small text-muted">{{ $u->email }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No recent users</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header">Recent Roles</div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentRoles as $r)
                            <li class="list-group-item">
                                <strong>{{ $r->name }}</strong>
                                <div class="small text-muted">{{ $r->description ?? '—' }}</div>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No recent roles</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
