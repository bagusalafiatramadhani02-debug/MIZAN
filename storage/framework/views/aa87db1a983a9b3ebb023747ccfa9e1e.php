

<?php $__env->startSection('title', '403 - Akses Ditolak'); ?>

<?php $__env->startSection('content'); ?>
    <div class="brand" style="margin-bottom: 16px;">
        <h2>Akses Ditolak</h2>
        <p class="subtitle">
            <?php echo e($exception->getMessage() ?: 'Akun Anda tidak memiliki wewenang untuk membuka halaman ini.'); ?>

        </p>
    </div>

    <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary">
        Kembali ke Dashboard
    </a>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\MIZAN\resources\views\errors/403.blade.php ENDPATH**/ ?>