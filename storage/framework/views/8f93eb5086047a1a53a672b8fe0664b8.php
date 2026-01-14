<?php $__env->startSection('content'); ?>
    <img class="sp-logo-img" src="<?php echo e(asset('assets/img/logo-full.png')); ?>" alt="Sleepy Panda">

    <div class="sp-auth-subtitle">
        Daftar menggunakan email yang<br> valid
    </div>

    <?php if($errors->has('general')): ?>
        <div class="alert alert-sp">
            <?php echo e($errors->first('general')); ?>

        </div>
    <?php endif; ?>

    <div id="reg_msg" class="text-center mb-2" style="font-size:13px; color:rgba(255,255,255,.85);"></div>

    <form id="registerForm" method="POST" action="<?php echo e(route('register.submit')); ?>">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-envelope sp-input-icon"></i>
                <input id="reg_username" type="text" name="username" value="<?php echo e(old('username')); ?>"
                       class="form-control sp-input" placeholder="Email" autocomplete="email">
            </div>
        </div>

        <div class="mb-3">
            <div class="sp-input-wrap">
                <i class="bi bi-lock sp-input-icon"></i>
                <input id="reg_password" type="password" name="password"
                       class="form-control sp-input" placeholder="Password" autocomplete="new-password">
            </div>
        </div>

        <button id="reg_submit" type="submit" class="btn btn-sp w-100" disabled>Daftar</button>

        <div class="text-center mt-3" style="font-size:13px; opacity:.85;">
            Sudah punya akun? <a href="<?php echo e(route('login')); ?>" style="text-decoration:underline;">Masuk</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\panda5\resources\views/auth/register.blade.php ENDPATH**/ ?>