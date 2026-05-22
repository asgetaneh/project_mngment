@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Roles</h1>
        @auth
            <button id="btnCreate" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roleModal">Create Role</button>
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        @auth
                        <th class="text-end">Actions</th>
                        @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $r)
                        <tr>
                            {{-- Safely handle Role model or plain string --}}
                            <td>{{ is_object($r) ? $r->name : e($r) }}</td>
                            <td>{{ is_object($r) ? \Illuminate\Support\Str::limit($r->description, 80) : '' }}</td>

                            @auth
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary btn-edit"
                                        data-id="{{ is_object($r) ? $r->id : '' }}"
                                        data-name="{{ is_object($r) ? e($r->name) : '' }}"
                                        data-description="{{ is_object($r) ? e($r->description) : '' }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#roleModal"
                                        {{ is_object($r) ? '' : 'disabled' }}>
                                    Edit
                                </button>

                                @if(is_object($r))
                                <form action="{{ route('roles.destroy', $r) }}" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Delete this role?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                                @endif
                            </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() ? 3 : 2 }}" class="text-center py-4">No roles yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $roles instanceof \Illuminate\Pagination\LengthAwarePaginator ? $roles->links() : '' }}
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="roleForm" method="POST" action="{{ route('roles.store') }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="modalTitle" class="modal-title">Create Role</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label"><strong>Name</strong> <span class="text-danger">*</span></label>
            <input id="name" name="name" type="text" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label"><strong>Description</strong></label>
            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button id="submitBtn" type="submit" class="btn btn-primary">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('roleForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');

    document.getElementById('btnCreate')?.addEventListener('click', function () {
        form.action = "{{ route('roles.store') }}";
        form.querySelector('input[name="_method"]')?.remove();
        modalTitle.textContent = 'Create Role';
        submitBtn.textContent = 'Create';
        form.reset();
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name || '';
            const description = this.dataset.description || '';

            if (!id) return;

            form.action = "{{ url('roles') }}/" + id;
            let methodInput = form.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = 'PUT';

            modalTitle.textContent = 'Edit Role';
            submitBtn.textContent = 'Update';

            form.querySelector('#name').value = name;
            form.querySelector('#description').value = description;
        });
    });

    // Reopen modal on validation errors (server-side)
    @if($errors->any() && old('name'))
        const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
        roleModal.show();
    @endif
});
</script>
@endpush

@endsection
