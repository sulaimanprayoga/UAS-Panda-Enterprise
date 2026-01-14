<?php $__env->startSection('content'); ?>
    <div class="sp-page-title"><?php echo e($title ?? 'Page'); ?></div>

    <div class="sp-card">
        <div class="sp-card-inner">
            <p style="opacity:.85; font-size:16px; margin:0;">
                <?php echo e($message ?? 'Coming soon.'); ?>

            </p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\panda5\resources\views/admin/placeholder.blade.php ENDPATH**/ ?>