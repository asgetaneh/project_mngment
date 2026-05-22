@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">System Users</li>
@endsection

@section('content')
<div class="container mt-4">
    {{-- Welcome / actions --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Welcome back, <strong>{{ auth()->user()->name }}</strong></h5>
                        <small class="text-muted">Manage users, roles and permissions</small>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('users.create') }}" class="btn btn-primary">Add User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Metric cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Total Users</small>
                <h3 class="mb-0">{{ $metrics['totalUsers'] ?? 0 }}</h3>
                <small class="text-muted">All system users</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Active Users</small>
                <h3 class="mb-0">{{ $metrics['activeUsers'] ?? 0 }}</h3>
                <small class="text-muted">Currently active</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Inactive Users</small>
                <h3 class="mb-0">{{ $metrics['inactiveUsers'] ?? 0 }}</h3>
                <small class="text-muted">Not active</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Administrators</small>
                <h3 class="mb-0">{{ $metrics['administrators'] ?? 0 }}</h3>
                <small class="text-muted">System admins</small>
            </div>
        </div>
    </div>

    {{-- Users table --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">System Users</h5>
            <a href="{{ route('dashboard') }}" class="small">← Back to Dashboard</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Team</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ optional($user->role)->name ?? ($user->role ?? '—') }}</td>
                                <td>{{ optional($user->team)->name ?? '—' }}</td>
                                <td>
                                    @if( (isset($user->is_active) && $user->is_active) || (isset($user->status) && $user->status === 'active') || is_null($user->deleted_at) )
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>{{ optional($user->last_login_at)->format('M d, Y H:i') ?? optional($user->updated_at)->format('M d, Y H:i') ?? '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $users->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
