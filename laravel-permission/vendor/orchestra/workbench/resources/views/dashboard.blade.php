@extends('layouts.app')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container mt-4">
    {{-- Welcome / Metrics --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted">Total Projects</small>
                        <h3 class="mb-0">{{ $metrics['totalProjects'] ?? 0 }}</h3>
                        <small class="text-success">▲ 12% from last month</small>
                    </div>
                    <div class="text-end">
                        <i class="bi bi-folder2-open" style="font-size:28px;opacity:.6"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Completed Projects</small>
                <h3 class="mb-0">{{ $metrics['completedProjects'] ?? 0 }}</h3>
                <small class="text-success">▲ 10% from last month</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Active Teams</small>
                <h3 class="mb-0">{{ $metrics['activeTeams'] ?? 0 }}</h3>
                <small class="text-muted">No change</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Pending Tasks</small>
                <h3 class="mb-0">{{ $metrics['pendingTasks'] ?? 0 }}</h3>
                <small class="text-danger">▼ 8% from last month</small>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Left column: Progress list + line chart --}}
        <div class="col-lg-8">
            <div class="card mb-3 p-3">
                <h5 class="card-title">Project Progress Overview</h5>

                <div class="list-group">
                    @foreach($topProgress as $p)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $p['name'] }}</div>
                                <small class="text-muted">{{ $p['category'] }}</small>
                            </div>
                            <div style="width:40%;">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">{{ $p['progress'] }}%</small>
                                    <small class="text-muted">{{ ucfirst($p['status'] ?? '—') }}</small>
                                </div>
                                <div class="progress mt-1" style="height:8px;">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $p['progress'] }}%;" aria-valuenow="{{ $p['progress'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card p-3">
                <h5 class="card-title">Tasks Completed (Last 7 days)</h5>
                <div style="height:260px;">
                    <canvas id="tasksLineChart" style="width:100%;height:100%;"></canvas>
                </div>
            </div>
        </div>

        {{-- Right column: Upcoming deadlines --}}
        <div class="col-lg-4">
            <div class="card mb-3 p-3">
                <h5 class="card-title d-flex justify-content-between align-items-center">
                    <span>Upcoming Deadlines</span>
                    <a href="{{ route('projects.index') }}" class="small">View Calendar</a>
                </h5>

                @if($upcoming && $upcoming->count())
                    <ul class="list-group list-group-flush">
                        @foreach($upcoming as $u)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold">{{ $u['title'] }}</div>
                                    <small class="text-muted">{{ $u['project'] }}</small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">{{ $u['due_date'] }}</div>
                                    <small class="text-{{ $u['days_left'] <= 2 ? 'danger' : ($u['days_left'] <= 5 ? 'warning' : 'muted') }}">
                                        {{ $u['days_left'] }} days
                                    </small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No upcoming deadlines in the next 14 days.</p>
                @endif
            </div>

            <div class="card p-3">
                <h5 class="card-title">Latest Project</h5>
                @php $latest = $topProgress->first(); @endphp
                @if($latest)
                    <div>
                        <div class="fw-semibold">{{ $latest['name'] }}</div>
                        <small class="text-muted">Code: PRJ-{{ $latest['id'] ?? '—' }}</small>
                        <div class="mt-2">
                            <a href="{{ route('projects.show', $latest['id']) }}" class="btn btn-sm btn-primary">View</a>
                            <a href="{{ route('projects.edit', $latest['id']) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">No projects yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Data passed from controller
  const days = @json($days ?? []);
  const counts = @json($counts ?? []);

  const ctx = document.getElementById('tasksLineChart')?.getContext('2d');
  if (!ctx) return;

  if (window._tasksLineChart && typeof window._tasksLineChart.destroy === 'function') {
    window._tasksLineChart.destroy();
  }

  window._tasksLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: days,
      datasets: [{
        label: 'Completed Tasks',
        data: counts,
        borderColor: 'rgba(54,162,235,1)',
        backgroundColor: 'rgba(54,162,235,0.12)',
        tension: 0.3,
        fill: true,
        pointRadius: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });
});
</script>
@endpush
