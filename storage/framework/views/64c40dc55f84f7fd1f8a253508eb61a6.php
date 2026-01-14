<?php $__env->startSection('content'); ?>
    <img class="sp-logo-img" src="<?php echo e(asset('assets/img/logo-full.png')); ?>" alt="Sleepy Panda">

    <div class="sp-auth-subtitle">
        Masuk menggunakan akun yang<br> sudah kamu daftarkan
    </div>

    
    <?php if(session('success') && empty($forgotOpen)): ?>
        <div class="alert alert-success" style="border-radius:12px;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->has('general') && empty($forgotOpen)): ?>
        <div class="alert alert-sp">
            <?php echo e($errors->first('general')); ?>

        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.submit')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-envelope sp-input-icon"></i>
                <input type="text" name="username" value="<?php echo e(old('username', session('prefill_email', ''))); ?>"
                    class="form-control sp-input" placeholder="Email" autocomplete="email">
            </div>
        </div>

        <div class="mb-2">
            <div class="sp-input-wrap">
                <i class="bi bi-lock sp-input-icon"></i>
                <input type="password" name="password" class="form-control sp-input"
                       placeholder="Password" autocomplete="current-password">
            </div>
        </div>

        <div class="d-flex justify-content-end mb-3">
            <a id="spForgotToggle" href="#" class="sp-forgot-link">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-sp w-100">Masuk</button>

        <div class="text-center mt-3" style="font-size:13px; opacity:.85;">
            Belum punya akun? <a href="<?php echo e(route('register')); ?>" style="text-decoration:underline;">Daftar</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('overlay'); ?>
    
    <div id="spForgotBackdrop" class="sp-forgot-backdrop <?php echo e(!empty($forgotOpen) ? 'open' : ''); ?>" aria-hidden="true"></div>

    <div id="spForgotPanel" class="sp-forgot-panel sp-forgot-sheet <?php echo e(!empty($forgotOpen) ? 'open' : ''); ?>" aria-hidden="<?php echo e(empty($forgotOpen) ? 'true' : 'false'); ?>">
        <button id="spForgotClose" type="button" class="sp-sheet-grip" aria-label="Tutup"></button>

        <div class="sp-forgot-title text-center">Lupa password?</div>
        <div class="sp-forgot-desc text-center">
            Inputkan lah email yang saat mendaftar dan
            sistem melalui email yang kamu gunakan untuk mendaftar.
        </div>

        <?php if($errors->has('general')): ?>
            <div class="alert alert-sp mt-2 mb-2">
                <?php echo e($errors->first('general')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->has('email')): ?>
            <div class="alert alert-sp mt-2 mb-2">
                <?php echo e($errors->first('email')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div class="alert alert-success mt-2 mb-2" style="border-radius:12px;">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.forgot.submit')); ?>" class="mt-3">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <div class="sp-input-wrap">
                    <i class="bi bi-envelope sp-input-icon"></i>
                    <input type="text" name="email" value="<?php echo e(old('email', $prefillEmail ?? '')); ?>"
                           class="form-control sp-input" placeholder="Email" autocomplete="email">
                </div>
            </div>

            <button type="submit" class="btn btn-sp w-100">Reset Password</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\panda5\resources\views/auth/login.blade.php ENDPATH**/ ?>