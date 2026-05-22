@extends('layouts.app')

@section('breadcrumb')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Phases</li>
  </ol>
</nav>
@endsection

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Phases</h5>
    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPhaseModal">Add Phase</a>
  </div>

  <div class="card-body p-0">
    @if($phases->isEmpty())
      <div class="p-3">No phases found.</div>
    @else
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th>Name</th>
              <th>Project</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Status</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($phases as $phase)
              <tr>
                <td>{{ $phase->name }}</td>
                <td>{{ optional($phase->project)->name }}</td>
                <td>{{ $phase->start_date?->format('Y-m-d') ?? '-' }}</td>
                <td>{{ $phase->end_date?->format('Y-m-d') ?? '-' }}</td>
                <td>{{ $phase->status }}</td>
                <td class="text-end">
                  <form action="{{ route('phases.destroy', $phase) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <a href="#" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editPhaseModal-{{ $phase->id }}">Edit</a>
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                  </form>
                </td>
              </tr>

              <!-- Edit modal (simple inline modal) -->
              <div class="modal fade" id="editPhaseModal-{{ $phase->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <form action="{{ route('phases.update', $phase) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Phase</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control" value="{{ $phase->name }}" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Start Date</label>
                        <input name="start_date" type="date" class="form-control" value="{{ $phase->start_date?->format('Y-m-d') }}">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">End Date</label>
                        <input name="end_date" type="date" class="form-control" value="{{ $phase->end_date?->format('Y-m-d') }}">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                          <option value="Upcoming" {{ $phase->status === 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                          <option value="In Progress" {{ $phase->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                          <option value="Completed" {{ $phase->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                  </form>
                </div>
              </div>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

<!-- Add Phase Modal -->
<div class="modal fade" id="addPhaseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('phases.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add Phase</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label class="form-label">Name</label>
          <input name="name" class="form-control" required>
        </div>
        <div class="mb-2">
          <label class="form-label">Project</label>
          <select name="project_id" class="form-select" required>
            <option value="">Select project</option>
            @foreach(\App\Models\Project::all() as $project)
              <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-2">
          <label class="form-label">Start Date</label>
          <input name="start_date" type="date" class="form-control">
        </div>
        <div class="mb-2">
          <label class="form-label">End Date</label>
          <input name="end_date" type="date" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>
@endsection
