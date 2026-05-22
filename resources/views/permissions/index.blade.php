{{-- resources/views/permissions/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Permissions')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Permissions</h4>
            <small class="text-muted">Manage application permissions</small>
        </div>

        <div>
            <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm">Add Permission</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            @if(isset($permissions) && $permissions->isEmpty())
                <div class="p-4 text-center text-muted">No permissions found.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $permission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $permission->name }}</td>
                                    <td class="text-muted">{{ $permission->description ?? '—' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="{{ route('permissions.destroy', $permission) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this permission?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No permissions found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($permissions, 'links'))
                    <div class="p-3">{{ $permissions->withQueryString()->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
