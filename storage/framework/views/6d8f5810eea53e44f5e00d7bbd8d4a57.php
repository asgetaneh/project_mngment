

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4">Roles</h1>
        <?php if(auth()->guard()->check()): ?>
            <button id="btnCreate" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roleModal">Create Role</button>
        <?php endif; ?>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <?php if(auth()->guard()->check()): ?>
                        <th class="text-end">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            
                            <td><?php echo e(is_object($r) ? $r->name : e($r)); ?></td>
                            <td><?php echo e(is_object($r) ? \Illuminate\Support\Str::limit($r->description, 80) : ''); ?></td>

                            <?php if(auth()->guard()->check()): ?>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-secondary btn-edit"
                                        data-id="<?php echo e(is_object($r) ? $r->id : ''); ?>"
                                        data-name="<?php echo e(is_object($r) ? e($r->name) : ''); ?>"
                                        data-description="<?php echo e(is_object($r) ? e($r->description) : ''); ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#roleModal"
                                        <?php echo e(is_object($r) ? '' : 'disabled'); ?>>
                                    Edit
                                </button>

                                <?php if(is_object($r)): ?>
                                <form action="<?php echo e(route('roles.destroy', $r)); ?>" method="POST" class="d-inline-block ms-1" onsubmit="return confirm('Delete this role?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e(auth()->check() ? 3 : 2); ?>" class="text-center py-4">No roles yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            <?php echo e($roles instanceof \Illuminate\Pagination\LengthAwarePaginator ? $roles->links() : ''); ?>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="roleForm" method="POST" action="<?php echo e(route('roles.store')); ?>">
      <?php echo csrf_field(); ?>
      <div class="modal-content">
        <div class="modal-header">
          <h5 id="modalTitle" class="modal-title">Create Role</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label"><strong>Name</strong> <span class="text-danger">*</span></label>
            <input id="name" name="name" type="text" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label"><strong>Description</strong></label>
            <textarea id="description" name="description" class="form-control" rows="3"></textarea>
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

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('roleForm');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitBtn');

    document.getElementById('btnCreate')?.addEventListener('click', function () {
        form.action = "<?php echo e(route('roles.store')); ?>";
        form.querySelector('input[name="_method"]')?.remove();
        modalTitle.textContent = 'Create Role';
        submitBtn.textContent = 'Create';
        form.reset();
    });

    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name || '';
            const description = this.dataset.description || '';

            if (!id) return;

            form.action = "<?php echo e(url('roles')); ?>/" + id;
            let methodInput = form.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }
            methodInput.value = 'PUT';

            modalTitle.textContent = 'Edit Role';
            submitBtn.textContent = 'Update';

            form.querySelector('#name').value = name;
            form.querySelector('#description').value = description;
        });
    });

    // Reopen modal on validation errors (server-side)
    <?php if($errors->any() && old('name')): ?>
        const roleModal = new bootstrap.Modal(document.getElementById('roleModal'));
        roleModal.show();
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\exersice\resources\views/roles/index.blade.php ENDPATH**/ ?>