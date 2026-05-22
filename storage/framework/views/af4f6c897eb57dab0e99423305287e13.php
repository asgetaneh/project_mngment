

<?php $__env->startSection('breadcrumb'); ?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
    <li class="breadcrumb-item active" aria-current="page">Phases</li>
  </ol>
</nav>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Phases</h5>
    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPhaseModal">Add Phase</a>
  </div>

  <div class="card-body p-0">
    <?php if($phases->isEmpty()): ?>
      <div class="p-3">No phases found.</div>
    <?php else: ?>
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
            <?php $__currentLoopData = $phases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td><?php echo e($phase->name); ?></td>
                <td><?php echo e(optional($phase->project)->name); ?></td>
                <td><?php echo e($phase->start_date?->format('Y-m-d') ?? '-'); ?></td>
                <td><?php echo e($phase->end_date?->format('Y-m-d') ?? '-'); ?></td>
                <td><?php echo e($phase->status); ?></td>
                <td class="text-end">
                  <form action="<?php echo e(route('phases.destroy', $phase)); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <a href="#" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editPhaseModal-<?php echo e($phase->id); ?>">Edit</a>
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                  </form>
                </td>
              </tr>

              <!-- Edit modal (simple inline modal) -->
              <div class="modal fade" id="editPhaseModal-<?php echo e($phase->id); ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <form action="<?php echo e(route('phases.update', $phase)); ?>" method="POST" class="modal-content">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Phase</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-2">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control" value="<?php echo e($phase->name); ?>" required>
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Start Date</label>
                        <input name="start_date" type="date" class="form-control" value="<?php echo e($phase->start_date?->format('Y-m-d')); ?>">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">End Date</label>
                        <input name="end_date" type="date" class="form-control" value="<?php echo e($phase->end_date?->format('Y-m-d')); ?>">
                      </div>
                      <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                          <option value="Upcoming" <?php echo e($phase->status === 'Upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                          <option value="In Progress" <?php echo e($phase->status === 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                          <option value="Completed" <?php echo e($phase->status === 'Completed' ? 'selected' : ''); ?>>Completed</option>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Add Phase Modal -->
<div class="modal fade" id="addPhaseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="<?php echo e(route('phases.store')); ?>" method="POST" class="modal-content">
      <?php echo csrf_field(); ?>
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
            <?php $__currentLoopData = \App\Models\Project::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($project->id); ?>"><?php echo e($project->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/phases.blade.php ENDPATH**/ ?>