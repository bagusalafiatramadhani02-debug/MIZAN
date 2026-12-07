<?php $__env->startSection('title', 'Masuk Akun - MIZAN'); ?>

<?php $__env->startSection('content'); ?>
    <div class="brand">
        <h2>Selamat Datang Kembali</h2>
        <p class="subtitle">Masuk menggunakan akun Admin, Panitia, atau Jamaah</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert-error">
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="contoh: admin@mizan.test" required autofocus>
        </div>

        <div class="group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi" required>
        </div>

        <button type="submit" class="btn-primary">Masuk Sekarang</button>
    </form>

    <div class="auth-switch">
        Belum punya akun jamaah? <a href="<?php echo e(route('register')); ?>">Daftar di sini</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\MIZAN\resources\views/auth/login.blade.php ENDPATH**/ ?>