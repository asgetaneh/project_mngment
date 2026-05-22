@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">Progress Report</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Project Progress Report: {{ $project->name ?? 'Project' }}</h2>

    <!-- Project Summary -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p>
                <strong>Team:</strong>
                {{
                    $teamLabel
                    ?? (
                        isset($project) && $project->relationLoaded('teams') && $project->teams->count()
                        ? $project->teams->pluck('name')->join(', ')
                        : (isset($project) && method_exists($project, 'teams') && $project->teams()->exists() ? $project->teams->pluck('name')->join(', ') : 'No team assigned')
                    )
                }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-primary">{{ ucfirst($project->status ?? 'unknown') }}</span>
            </p>

            <p>
                <strong>Completion:</strong>
                {{ $completionPercentage ?? 0 }}%
                ({{ $completedTasks ?? 0 }}/{{ $totalTasks ?? 0 }} tasks completed)
            </p>
        </div>
    </div>

    <!-- Chart: Project progress (completed tasks per month) -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Project Trend (12 months)</h5>
            <div style="height:360px;">
                <canvas id="projectProgressChart" style="width:100%;height:100%;"></canvas>
            </div>
            <div id="chart-error" class="text-center text-muted small mt-3" style="display:none;">
                Chart data unavailable. Showing sample data.
            </div>
        </div>
    </div>

    <!-- Phases and Tasks -->
    @if(isset($project) && $project->phases && $project->phases->count())
        @foreach ($project->phases as $phase)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">{{ $phase->name ?? 'Phase' }}</h5>
                </div>
                <div class="card-body">
                    @if($phase->tasks && $phase->tasks->count())
                        <div class="table-responsive">
                          <table class="table table-striped table-hover mb-0">
                              <thead>
                                  <tr>
                                      <th>Task</th>
                                      <th>Assigned To</th>
                                      <th>Status</th>
                                      <th>Created At</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($phase->tasks as $task)
                                      <tr>
                                          <td>{{ $task->title ?? ($task->name ?? 'Task') }}</td>
                                          <td>{{ optional($task->assignee)->name ?? 'Unassigned' }}</td>
                                          <td>
                                              @php $status = strtolower($task->status ?? 'unknown'); @endphp
                                              <span class="badge
                                                  @if($status === 'completed') bg-success
                                                  @elseif($status === 'in-progress' || $status === 'in progress' || $status === 'inprogress') bg-info
                                                  @elseif($status === 'cancelled' || $status === 'canceled') bg-danger
                                                  @else bg-secondary @endif">
                                                  {{ ucfirst($task->status ?? 'unknown') }}
                                              </span>
                                          </td>
                                          <td>{{ optional($task->created_at)->format('M d, Y') ?? '-' }}</td>
                                      </tr>
                                  @endforeach
                              </tbody>
                          </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No tasks in this phase yet.</p>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <p class="text-muted">No phases defined for this project.</p>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@php
    $chartRoute = \Illuminate\Support\Facades\Route::has('reports.chart-data')
        ? route('reports.chart-data')
        : url('/reports/chart-data');
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
  const canvas = document.getElementById('projectProgressChart');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const errorEl = document.getElementById('chart-error');

  const projectId = @json($project->id ?? null);
  const baseUrl = @json($chartRoute);
  const url = projectId ? `${baseUrl}?project_id=${projectId}` : baseUrl;

  function renderChart(labels, values, labelText = 'Completed Tasks') {
    if (window._projectProgressChart && typeof window._projectProgressChart.destroy === 'function') {
      window._projectProgressChart.destroy();
    }
    window._projectProgressChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: labelText,
          data: values,
          backgroundColor: 'rgba(54,162,235,0.12)',
          borderColor: 'rgba(54,162,235,1)',
          borderWidth: 2,
          pointRadius: 3,
          fill: true,
          tension: 0.25
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { title: { display: true, text: 'Month' } },
          y: { title: { display: true, text: 'Completed Tasks' }, beginAtZero: true, ticks: { precision: 0 } }
        },
        plugins: { legend: { display: true } }
      }
    });
  }

  fetch(url)
    .then(r => {
      if (!r.ok) throw new Error('Network response not ok: ' + r.status);
      return r.json();
    })
    .then(payload => {
      const labels = Array.isArray(payload.labels) ? payload.labels : [];
      const values = Array.isArray(payload.values) ? payload.values : [];

      if (!labels.length || !values.length) throw new Error('Empty data from server');

      renderChart(labels, values, payload.label || 'Completed Tasks');
    })
    .catch(err => {
      console.warn('Chart data fetch failed, using sample data.', err);
      if (errorEl) errorEl.style.display = 'block';

      const now = new Date();
      const sampleLabels = [];
      for (let i = 11; i >= 0; i--) {
        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
        sampleLabels.push(d.toLocaleString(undefined, { month: 'short', year: 'numeric' }));
      }
      const sampleValues = [1,2,3,4,5,6,7,8,9,10,11,12];
      renderChart(sampleLabels, sampleValues, 'Sample Completed Tasks');
    });
});
</script>
@endpush
{{-- resources/views/projects/projectprogress.blade.php --}}
@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">Progress Report</li>
@endsection

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Project Progress Report: {{ $project->name ?? 'Project' }}</h2>

    <!-- Project Summary -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p>
                <strong>Team:</strong>
                {{
                    $teamLabel
                    ?? (
                        isset($project) && $project->relationLoaded('teams') && $project->teams->count()
                        ? $project->teams->pluck('name')->join(', ')
                        : (isset($project) && method_exists($project, 'teams') && $project->teams()->exists() ? $project->teams->pluck('name')->join(', ') : 'No team assigned')
                    )
                }}
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-primary">{{ ucfirst($project->status ?? 'unknown') }}</span>
            </p>

            <p>
                <strong>Completion:</strong>
                {{ $completionPercentage ?? 0 }}%
                ({{ $completedTasks ?? 0 }}/{{ $totalTasks ?? 0 }} tasks completed)
            </p>
        </div>
    </div>

    <!-- Chart: Project progress (completed tasks per month) -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">Project Trend (12 months)</h5>
            <div style="height:360px;">
                <canvas id="projectProgressChart" style="width:100%;height:100%;"></canvas>
            </div>
            <div id="chart-error" class="text-center text-muted small mt-3" style="display:none;">
                Chart data unavailable. Showing sample data.
            </div>
        </div>
    </div>

    <!-- Phases and Tasks -->
    @if(isset($project) && $project->phases && $project->phases->count())
        @foreach ($project->phases as $phase)
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">{{ $phase->name ?? 'Phase' }}</h5>
                </div>
                <div class="card-body">
                    @if($phase->tasks && $phase->tasks->count())
                        <div class="table-responsive">
                          <table class="table table-striped table-hover mb-0">
                              <thead>
                                  <tr>
                                      <th>Task</th>
                                      <th>Assigned To</th>
                                      <th>Status</th>
                                      <th>Created At</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @foreach ($phase->tasks as $task)
                                      <tr>
                                          <td>{{ $task->title ?? ($task->name ?? 'Task') }}</td>
                                          <td>{{ optional($task->assignee)->name ?? 'Unassigned' }}</td>
                                          <td>
                                              @php $status = strtolower($task->status ?? 'unknown'); @endphp
                                              <span class="badge
                                                  @if($status === 'completed') bg-success
                                                  @elseif($status === 'in-progress' || $status === 'in progress' || $status === 'inprogress') bg-info
                                                  @elseif($status === 'cancelled' || $status === 'canceled') bg-danger
                                                  @else bg-secondary @endif">
                                                  {{ ucfirst($task->status ?? 'unknown') }}
                                              </span>
                                          </td>
                                          <td>{{ optional($task->created_at)->format('M d, Y') ?? '-' }}</td>
                                      </tr>
                                  @endforeach
                              </tbody>
                          </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No tasks in this phase yet.</p>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <p class="text-muted">No phases defined for this project.</p>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@php
    $chartRoute = \Illuminate\Support\Facades\Route::has('reports.chart-data')
        ? route('reports.chart-data')
        : url('/reports/chart-data');
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
  const canvas = document.getElementById('projectProgressChart');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const errorEl = document.getElementById('chart-error');

  const projectId = @json($project->id ?? null);
  const baseUrl = @json($chartRoute);
  const url = projectId ? `${baseUrl}?project_id=${projectId}` : baseUrl;

  function renderChart(labels, values, labelText = 'Completed Tasks') {
    if (window._projectProgressChart && typeof window._projectProgressChart.destroy === 'function') {
      window._projectProgressChart.destroy();
    }
    window._projectProgressChart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: labelText,
          data: values,
          backgroundColor: 'rgba(54,162,235,0.12)',
          borderColor: 'rgba(54,162,235,1)',
          borderWidth: 2,
          pointRadius: 3,
          fill: true,
          tension: 0.25
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { title: { display: true, text: 'Month' } },
          y: { title: { display: true, text: 'Completed Tasks' }, beginAtZero: true, ticks: { precision: 0 } }
        },
        plugins: { legend: { display: true } }
      }
    });
  }

  fetch(url)
    .then(r => {
      if (!r.ok) throw new Error('Network response not ok: ' + r.status);
      return r.json();
    })
    .then(payload => {
      const labels = Array.isArray(payload.labels) ? payload.labels : [];
      const values = Array.isArray(payload.values) ? payload.values : [];

      if (!labels.length || !values.length) throw new Error('Empty data from server');

      renderChart(labels, values, payload.label || 'Completed Tasks');
    })
    .catch(err => {
      console.warn('Chart data fetch failed, using sample data.', err);
      if (errorEl) errorEl.style.display = 'block';

      const now = new Date();
      const sampleLabels = [];
      for (let i = 11; i >= 0; i--) {
        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
        sampleLabels.push(d.toLocaleString(undefined, { month: 'short', year: 'numeric' }));
      }
      const sampleValues = [1,2,3,4,5,6,7,8,9,10,11,12];
      renderChart(sampleLabels, sampleValues, 'Sample Completed Tasks');
    });
});
</script>
@endpush
