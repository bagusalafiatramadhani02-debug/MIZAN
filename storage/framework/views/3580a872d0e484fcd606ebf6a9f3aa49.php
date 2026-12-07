<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard - MIZAN'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/mizan.css')); ?>">
</head>
<body>
    <div class="app-wrapper">
        <?php echo $__env->make('layouts.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <div class="main-area">
            <header class="topbar">
                <h1><?php echo $__env->yieldContent('header', 'Dashboard'); ?></h1>
                <div class="user-pill">
                    <i data-lucide="user-check"></i>
                    <span><?php echo e(auth()->user()->name ?? 'Tamu'); ?></span>
                </div>
            </header>

            <main class="content-box">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html><?php /**PATH D:\laragon\www\MIZAN\resources\views/layouts/app.blade.php ENDPATH**/ ?>