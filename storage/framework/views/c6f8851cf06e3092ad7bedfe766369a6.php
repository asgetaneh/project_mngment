<?php
    $indent = ($level ?? 0) * 18;
?>

<li class="mb-2">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <div style="width:<?php echo e($indent); ?>px"></div>

            <div>
                <strong><?php echo e($office->name); ?></strong>
                <?php if($office->code): ?>
                    <small class="text-muted ms-2">(<?php echo e($office->code); ?>)</small>
                <?php endif; ?>

                <?php if(!$office->is_active): ?>
                    <span class="badge bg-secondary ms-2">inactive</span>
                <?php endif; ?>

                <?php if($office->description): ?>
                    <div class="text-muted small"><?php echo e($office->description); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="btn-group btn-group-sm">
            <a href="<?php echo e(route('offices.edit', $office)); ?>" class="btn btn-outline-secondary">Edit</a>

            <form action="<?php echo e(route('offices.destroy', $office)); ?>" method="POST" onsubmit="return confirm('Delete this office?');" class="d-inline">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <?php if($office->children && $office->children->count()): ?>
        <ul class="list-unstyled mt-2 ms-3">
            <?php $__currentLoopData = $office->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('offices._office_node', ['office' => $child, 'level' => ($level ?? 0) + 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</li>
<?php /**PATH C:\xampp\htdocs\exersice\resources\views/offices/_office_node.blade.php ENDPATH**/ ?>