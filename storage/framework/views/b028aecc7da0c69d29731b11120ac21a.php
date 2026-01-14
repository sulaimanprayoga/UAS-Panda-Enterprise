<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?> - Auth</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/sleepypanda.css')); ?>" rel="stylesheet">
</head>
<body class="sidebar-collapsed">
    <div class="sp-auth-wrapper">
        <div class="sp-auth-card">
            <div class="sp-auth-screen" id="spAuthScreen">
                <?php echo $__env->yieldContent('content'); ?>
            </div>

            
            <?php echo $__env->yieldContent('overlay'); ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('js/sleepypanda.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\panda5\resources\views/layouts/auth.blade.php ENDPATH**/ ?>