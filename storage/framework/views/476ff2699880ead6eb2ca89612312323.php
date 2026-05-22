


<?php $__env->startSection('title', 'Permissions'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Permissions</h4>
            <small class="text-muted">Manage application permissions</small>
        </div>

        <div>
            <a href="<?php echo e(route('permissions.create')); ?>" class="btn btn-primary btn-sm">Add Permission</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?php if(isset($permissions) && $permissions->isEmpty()): ?>
                <div class="p-4 text-center text-muted">No permissions found.</div>
            <?php else: ?>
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
                            <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>
                                    <td><?php echo e($permission->name); ?></td>
                                    <td class="text-muted"><?php echo e($permission->description ?? '—'); ?></td>
                                    <td class="text-end">
                                        <a href="<?php echo e(route('permissions.edit', $permission)); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form action="<?php echo e(route('permissions.destroy', $permission)); ?>" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this permission?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No permissions found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if(method_exists($permissions, 'links')): ?>
                    <div class="p-3"><?php echo e($permissions->withQueryString()->links()); ?></div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/permissions/index.blade.php ENDPATH**/ ?>