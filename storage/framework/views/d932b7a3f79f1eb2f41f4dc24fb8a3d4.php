

<?php $__env->startSection('breadcrumb'); ?>
    <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
    <li class="breadcrumb-item active">System Users</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Welcome back, <strong><?php echo e(auth()->user()->name); ?></strong></h5>
                        <small class="text-muted">Manage users, roles and permissions</small>
                    </div>
                    <div class="text-end">
                        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary">Add User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Total Users</small>
                <h3 class="mb-0"><?php echo e($metrics['totalUsers'] ?? 0); ?></h3>
                <small class="text-muted">All system users</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Active Users</small>
                <h3 class="mb-0"><?php echo e($metrics['activeUsers'] ?? 0); ?></h3>
                <small class="text-muted">Currently active</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Inactive Users</small>
                <h3 class="mb-0"><?php echo e($metrics['inactiveUsers'] ?? 0); ?></h3>
                <small class="text-muted">Not active</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Administrators</small>
                <h3 class="mb-0"><?php echo e($metrics['administrators'] ?? 0); ?></h3>
                <small class="text-muted">System admins</small>
            </div>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">System Users</h5>
            <a href="<?php echo e(route('dashboard')); ?>" class="small">← Back to Dashboard</a>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Team</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($user->name); ?></td>
                                <td><?php echo e($user->email); ?></td>
                                <td><?php echo e(optional($user->role)->name ?? ($user->role ?? '—')); ?></td>
                                <td><?php echo e(optional($user->team)->name ?? '—'); ?></td>
                                <td>
                                    <?php if( (isset($user->is_active) && $user->is_active) || (isset($user->status) && $user->status === 'active') || is_null($user->deleted_at) ): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e(optional($user->last_login_at)->format('M d, Y H:i') ?? optional($user->updated_at)->format('M d, Y H:i') ?? '—'); ?></td>
                                <td class="text-end">
                                    <a href="<?php echo e(route('users.edit', $user->id)); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="<?php echo e(route('users.destroy', $user->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                <?php echo e($users->withQueryString()->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/users/index.blade.php ENDPATH**/ ?>