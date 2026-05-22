

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item active">Dashboard</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Total Projects</small>
                <h3 class="mb-0"><?php echo e($metrics['totalProjects'] ?? 0); ?></h3>
                <small class="text-success">▲ 12% from last month</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Completed Projects</small>
                <h3 class="mb-0"><?php echo e($metrics['completedProjects'] ?? 0); ?></h3>
                <small class="text-success">▲ 10% from last month</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Active Teams</small>
                <h3 class="mb-0"><?php echo e($metrics['activeTeams'] ?? 0); ?></h3>
                <small class="text-muted">No change</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3">
                <small class="text-muted">Pending Tasks</small>
                <h3 class="mb-0"><?php echo e($metrics['pendingTasks'] ?? 0); ?></h3>
                <small class="text-danger">▼ 8% from last month</small>
            </div>
        </div>
    </div>

    <div class="row g-3">
        
        <div class="col-lg-8">
            <div class="card mb-3 p-3">
                <h5 class="card-title">Project Progress Overview</h5>

                <div class="list-group">
                    <?php $__currentLoopData = $topProgress; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?php echo e($p['name']); ?></div>
                                <small class="text-muted"><?php echo e($p['category']); ?></small>
                            </div>
                            <div style="width:40%;">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted"><?php echo e($p['progress']); ?>%</small>
                                    <small class="text-muted"><?php echo e(ucfirst($p['status'] ?? '—')); ?></small>
                                </div>
                                <div class="progress mt-1" style="height:8px;">
                                    <div class="progress-bar" role="progressbar" style="width: <?php echo e($p['progress']); ?>%;" aria-valuenow="<?php echo e($p['progress']); ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="card p-3">
                <h5 class="card-title">Tasks Completed (Last 7 days)</h5>
                <div style="height:260px;">
                    <canvas id="tasksLineChart" style="width:100%;height:100%;"></canvas>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card mb-3 p-3">
                <h5 class="card-title d-flex justify-content-between align-items-center">
                    <span>Upcoming Deadlines</span>
                    <a href="<?php echo e(route('projects.index')); ?>" class="small">View Calendar</a>
                </h5>

                <?php if($upcoming && $upcoming->count()): ?>
                    <ul class="list-group list-group-flush">
                        <?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-semibold"><?php echo e($u['title']); ?></div>
                                    <small class="text-muted"><?php echo e($u['project']); ?></small>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold"><?php echo e($u['due_date']); ?></div>
                                    <small class="text-<?php echo e($u['days_left'] <= 2 ? 'danger' : ($u['days_left'] <= 5 ? 'warning' : 'muted')); ?>">
                                        <?php echo e($u['days_left']); ?> days
                                    </small>
                                </div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">No upcoming deadlines in the next 14 days.</p>
                <?php endif; ?>
            </div>

            <div class="card p-3">
                <h5 class="card-title">Latest Project</h5>
                <?php $latest = $topProgress->first(); ?>
                <?php if($latest): ?>
                    <div>
                        <div class="fw-semibold"><?php echo e($latest['name']); ?></div>
                        <small class="text-muted">Code: PRJ-<?php echo e($latest['id'] ?? '—'); ?></small>
                        <div class="mt-2">
                            <a href="<?php echo e(route('projects.show', $latest['id'])); ?>" class="btn btn-sm btn-primary">View</a>
                            <a href="<?php echo e(route('projects.edit', $latest['id'])); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No projects yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const days = <?php echo json_encode($days ?? [], 15, 512) ?>;
  const counts = <?php echo json_encode($counts ?? [], 15, 512) ?>;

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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/dashboard/index.blade.php ENDPATH**/ ?>