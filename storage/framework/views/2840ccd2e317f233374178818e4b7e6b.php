<?php $__env->startSection('content'); ?>
    <div class="sp-landing">
        <img class="sp-logo-img" src="<?php echo e(asset('assets/img/logo-full.png')); ?>" alt="Sleepy Panda">

        <div class="sp-landing-spacer"></div>

        <div class="sp-auth-subtitle sp-landing-subtitle">
            Mulai dengan masuk atau
            mendaftar untuk melihat analisa
            tidur mu
        </div>

        <div class="sp-landing-actions d-grid gap-2">
            <a href="<?php echo e(route('login')); ?>" class="btn btn-sp">Masuk</a>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-sp-outline">Daftar</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\panda5\resources\views/auth/landing.blade.php ENDPATH**/ ?>