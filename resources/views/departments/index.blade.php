@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Departments</h1>
        <button id="btnCreate" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#departmentModal">
            Create Department
        </button>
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
                        <th>Office</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td>{{ $dept->name }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($dept->description, 80) }}</td>
                            <td>{{ $dept->office?->name ?? '—' }}</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary btn-edit"
                                        data-id="{{ $dept->id }}"
                                        data-name="{{ e($dept->name) }}"
                                        data-description="{{ e($dept->description) }}"
                                        data-office="{{ $dept->office_id }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#departmentModal">
                                    Edit
                                </button>

                                <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Delete this department?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">No departments yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $departments->links() }}
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="departmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="departmentForm" method="POST" action="{{ route('departments.store') }}">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="modalTitle" class="modal-title">Create Department</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name <span class="text-danger">*</span></label>
            <input id="name" name="name" type="text" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Office</label>
            <select id="office_id" name="office_id" class="form-select">
                <option value="">— Select Office —</option>
                @foreach($offices as $office)
                    <option value="{{ $office->id }}">{{ $office->name }}</option>
                @endforeach
            </select>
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
    const form = document.getElementById('departmentForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');
    const officeSelect = document.getElementById('office_id');

    document.getElementById('btnCreate')?.addEventListener('click', function () {
        form.action = "{{ route('departments.store') }}";
        form.querySelector('input[name="_method"]')?.remove();
        modalTitle.textContent = 'Create Department';
        submitBtn.textContent = 'Create';
        form.reset();
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name || '';
            const description = this.dataset.description || '';
            const officeId = this.dataset.office || '';

            form.action = "{{ url('departments') }}/" + id;
            let methodInput = form.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = 'PUT';

            modalTitle.textContent = 'Edit Department';
            submitBtn.textContent = 'Update';

            form.querySelector('#name').value = name;
            form.querySelector('#description').value = description;
            officeSelect.value = officeId;
        });
    });
});
</script>
@endpush

@endsection
