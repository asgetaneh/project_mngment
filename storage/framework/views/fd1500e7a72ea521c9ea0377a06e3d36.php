


<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('reports.index')); ?>">Reports</a></li>
    <li class="breadcrumb-item active">Project Status Overview</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-4">Project Status Overview</h2>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">Status Distribution</h5>
                <div style="height:320px;">
                    <canvas id="statusPieChart" style="width:100%;height:100%;"></canvas>
                </div>
                <p class="small text-muted mt-2">Shows proportion of projects by status: complete, completed, cancelled, inprogress.</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">Legend & Counts</h5>
                <ul class="list-group" id="statusLegend">
                    
                </ul>
                <div class="mt-3">
                    <a href="<?php echo e(route('projects.index')); ?>" class="btn btn-sm btn-outline-primary">View all projects</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Projects (filtered by status)</h5>

            <div class="mb-3">
                <select id="statusFilter" class="form-select w-auto">
                    <option value="all">All statuses</option>
                    <option value="complete">Complete</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                    <option value="inprogress">In Progress</option>
                </select>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="projectsTable">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Client</th>
                            <th>Status</th>
                            <th>Teams</th>
                            <th>Start</th>
                            <th>End</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $projects ?? collect(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr data-status="<?php echo e(strtolower($project->status ?? '')); ?>">
                                <td><a href="<?php echo e(route('reports.project', $project->id)); ?>"><?php echo e($project->name ?? '—'); ?></a></td>
                                <td><?php echo e($project->client_name ?? '—'); ?></td>
                                <td>
                                    <?php $s = strtolower($project->status ?? 'unknown'); ?>
                                    <span class="badge
                                        <?php if($s === 'completed' || $s === 'complete'): ?> bg-success
                                        <?php elseif($s === 'inprogress' || $s === 'in-progress' || $s === 'in progress'): ?> bg-info
                                        <?php elseif($s === 'cancelled' || $s === 'canceled'): ?> bg-danger
                                        <?php else: ?> bg-secondary <?php endif; ?>">
                                        <?php echo e(ucfirst($project->status ?? 'unknown')); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if(isset($project->teams) && $project->teams->count()): ?>
                                        <?php echo e($project->teams->pluck('name')->join(', ')); ?>

                                    <?php else: ?>
                                        <span class="text-muted">No teams</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e(optional($project->start_date)->format ? $project->start_date->format('Y-m-d') : ($project->start_date ?? '-')); ?></td>
                                <td><?php echo e(optional($project->end_date)->format ? $project->end_date->format('Y-m-d') : ($project->end_date ?? '-')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(empty($projects) || ($projects instanceof \Illuminate\Support\Collection && $projects->isEmpty())): ?>
                            <tr><td colspan="6" class="text-muted">No projects available.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  // Collect project statuses from server-rendered data
  const rows = Array.from(document.querySelectorAll('#projectsTable tbody tr'));
  const statusCounts = { complete: 0, completed: 0, cancelled: 0, inprogress: 0, other: 0 };

  rows.forEach(row => {
    const s = (row.dataset.status || '').trim().toLowerCase();
    if (!s) { statusCounts.other++; return; }
    if (s === 'complete') statusCounts.complete++;
    else if (s === 'completed') statusCounts.completed++;
    else if (s === 'cancelled' || s === 'canceled') statusCounts.cancelled++;
    else if (s === 'inprogress' || s === 'in-progress' || s === 'in progress') statusCounts.inprogress++;
    else statusCounts.other++;
  });

  const labels = ['Complete', 'Completed', 'In Progress', 'Cancelled', 'Other'];
  const values = [statusCounts.complete, statusCounts.completed, statusCounts.inprogress, statusCounts.cancelled, statusCounts.other];
  const colors = ['#4caf50', '#2e7d32', '#2196f3', '#f44336', '#9e9e9e'];

  // Render legend & counts
  const legendEl = document.getElementById('statusLegend');
  legendEl.innerHTML = '';
  labels.forEach((label, i) => {
    const li = document.createElement('li');
    li.className = 'list-group-item d-flex justify-content-between align-items-center';
    li.innerHTML = `<div><span class="me-2" style="display:inline-block;width:12px;height:12px;background:${colors[i]};border-radius:2px;"></span> ${label}</div><span class="badge bg-light text-dark">${values[i]}</span>`;
    legendEl.appendChild(li);
  });

  // Create pie/doughnut chart
  const ctx = document.getElementById('statusPieChart').getContext('2d');
  const pieConfig = {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        data: values,
        backgroundColor: colors,
        borderColor: '#ffffff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(context) {
              const v = context.parsed;
              const total = context.chart._metasets ? context.chart._metasets[context.datasetIndex].total : values.reduce((a,b)=>a+b,0);
              const pct = total ? ((v / total) * 100).toFixed(1) : 0;
              return `${context.label}: ${v} (${pct}%)`;
            }
          }
        }
      }
    }
  };

  // Destroy previous chart if exists
  if (window._statusPieChart && typeof window._statusPieChart.destroy === 'function') {
    window._statusPieChart.destroy();
  }
  window._statusPieChart = new Chart(ctx, pieConfig);

  // Filter table by status
  const filter = document.getElementById('statusFilter');
  filter.addEventListener('change', function () {
    const val = this.value;
    rows.forEach(row => {
      const s = (row.dataset.status || '').trim().toLowerCase();
      if (val === 'all') {
        row.style.display = '';
      } else if (val === 'inprogress') {
        if (s === 'inprogress' || s === 'in-progress' || s === 'in progress') row.style.display = '';
        else row.style.display = 'none';
      } else {
        row.style.display = (s === val) ? '' : 'none';
      }
    });
  });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/reports/index.blade.php ENDPATH**/ ?>