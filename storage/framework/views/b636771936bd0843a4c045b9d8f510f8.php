<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?> - Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/sleepypanda.css')); ?>" rel="stylesheet">
</head>
<body>
<div class="sp-layout">
    <aside class="sp-sidebar">
        <h5>Admin Site</h5>

        <a class="sp-sidebtn <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
        <a class="sp-sidebtn <?php echo e(request()->routeIs('admin.journal') ? 'active' : ''); ?>" href="<?php echo e(route('admin.journal', ['type' => 'daily'])); ?>">Jurnal</a>

        <a class="sp-sidebtn <?php echo e(request()->routeIs('admin.users') ? 'active' : ''); ?>" href="<?php echo e(route('admin.users')); ?>">Database User</a>

        <a class="sp-sidebtn <?php echo e(request()->routeIs('admin.update') ? 'active' : ''); ?>" href="<?php echo e(route('admin.update')); ?>">Update Data</a>
        <a class="sp-sidebtn <?php echo e(request()->routeIs('admin.resetpassword') ? 'active' : ''); ?>" href="<?php echo e(route('admin.resetpassword')); ?>">Reset Password</a>

        <form action="<?php echo e(route('logout')); ?>" method="POST" class="mt-4">
            <?php echo csrf_field(); ?>
            <button class="sp-sidebtn" type="submit">Logout</button>
        </form>
    </aside>

    <!-- Mobile overlay for off-canvas sidebar -->
    <div id="spOverlay" class="sp-overlay" aria-hidden="true"></div>

    <main class="sp-main">
        <div class="sp-topbar">
            <div class="sp-top-left">
                <img id="spToggleSidebar" class="sp-hamburger" src="<?php echo e(asset('assets/img/icon-hamburger.png')); ?>" alt="Menu">
                <div class="sp-logo">
                    <img src="<?php echo e(asset('assets/img/logo-full.png')); ?>" alt="Sleepy Panda">
                </div>
            </div>

            <div class="sp-search">
                <i class="bi bi-search"></i>
                <input type="text" class="form-control sp-input" placeholder="Search" disabled>
            </div>

            <div class="sp-greet">
                <div class="sp-avatar"></div>
                <span>Halo,<br><?php echo e($name ?? 'Admin'); ?></span>
            </div>
        </div>

        <div class="sp-page">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?php echo e(asset('js/sleepypanda.js')); ?>"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\panda5\resources\views/layouts/admin.blade.php ENDPATH**/ ?>