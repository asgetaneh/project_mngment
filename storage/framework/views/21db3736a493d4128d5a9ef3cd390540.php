

<?php $__env->startSection('title', 'All Projects'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <main class="col-12">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">All Projects</h3>
                <div>
                    <?php if(Route::has('projects.create')): ?>
                        <a href="<?php echo e(route('projects.create')); ?>" class="btn btn-primary">Create Project</a>
                    <?php else: ?>
                        <button class="btn btn-primary" disabled>Create Project</button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <?php if(isset($projects) && $projects->count()): ?>
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Project Code</th>
                                        <th>Name</th>
                                        <th>Client</th>
                                        <th>Type</th>
                                        <th>Budget</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td class="align-middle"><?php echo e($project->project_code); ?></td>
                                            <td class="align-middle"><?php echo e($project->name); ?></td>
                                            <td class="align-middle"><?php echo e($project->client ?? '—'); ?></td>
                                            <td class="align-middle"><?php echo e($project->type ?? '—'); ?></td>
                                            <td class="align-middle"><?php echo e(number_format($project->budget ?? 0, 2)); ?></td>
                                            <td class="align-middle">
                                                <?php
                                                    $priority = $project->priority ?? '—';
                                                    $priorityClass = 'secondary';
                                                    if (strtolower($priority) === 'critical') $priorityClass = 'danger';
                                                    elseif (strtolower($priority) === 'high') $priorityClass = 'warning text-dark';
                                                ?>
                                                <span class="badge bg-<?php echo e($priorityClass); ?>"><?php echo e($priority); ?></span>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge bg-info"><?php echo e($project->status ?? '—'); ?></span>
                                            </td>
                                            <td class="align-middle">
                                                <?php if(!empty($project->start_date)): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($project->start_date)->format('M d, Y')); ?>

                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                            <td class="align-middle">
                                                <?php if(!empty($project->end_date)): ?>
                                                    <?php echo e(\Carbon\Carbon::parse($project->end_date)->format('M d, Y')); ?>

                                                <?php else: ?>
                                                    —
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end align-middle">
                                                <div class="btn-group" role="group" aria-label="Actions">
                                                    <?php if(Route::has('projects.show')): ?>
                                                        <a href="<?php echo e(route('projects.show', $project->id)); ?>" class="btn btn-sm btn-primary">View</a>
                                                    <?php endif; ?>

                                                    <?php if(Route::has('projects.edit')): ?>
                                                        <a href="<?php echo e(route('projects.edit', $project->id)); ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <?php endif; ?>

                                                    <?php if(Route::has('projects.destroy')): ?>
                                                        <form action="<?php echo e(route('projects.destroy', $project->id)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this project?');">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button class="btn btn-sm btn-danger">Delete</button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <div class="small text-muted">
                                Showing <?php echo e($projects->firstItem()); ?> to <?php echo e($projects->lastItem()); ?> of <?php echo e($projects->total()); ?> projects
                            </div>

                            <div class="d-flex align-items-center">
                                
                                <?php if($projects->onFirstPage()): ?>
                                    <button class="btn btn-outline-secondary btn-sm me-2" disabled>Previous</button>
                                <?php else: ?>
                                    <a href="<?php echo e($projects->previousPageUrl()); ?>" class="btn btn-outline-secondary btn-sm me-2">Previous</a>
                                <?php endif; ?>

                                
                                <nav aria-label="Projects pagination" class="me-2">
                                    <?php echo e($projects->links('pagination::bootstrap-5')); ?>

                                </nav>

                                
                                <?php if($projects->hasMorePages()): ?>
                                    <a href="<?php echo e($projects->nextPageUrl()); ?>" class="btn btn-primary btn-sm">Next</a>
                                <?php else: ?>
                                    <button class="btn btn-primary btn-sm" disabled>Next</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="p-4 text-center text-muted">
                            No projects found.
                            <?php if(Route::has('projects.create')): ?>
                                <div class="mt-2">
                                    <a href="<?php echo e(route('projects.create')); ?>" class="btn btn-primary">Create your first project</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </main>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/projects/index.blade.php ENDPATH**/ ?>