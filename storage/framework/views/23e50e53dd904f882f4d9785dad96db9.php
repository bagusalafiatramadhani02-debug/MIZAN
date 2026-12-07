

<?php $__env->startSection('title', 'Daftar Akun Jamaah - MIZAN'); ?>

<?php $__env->startSection('content'); ?>
    <div class="brand">
        <span class="badge">MIZAN • KAJIAN ISLAM</span>
        <h2>Daftar Akun Jamaah</h2>
        <p class="subtitle">Buat akun untuk mendaftar dan memantau jadwal kajian</p>
    </div>

    <form action="<?php echo e(route('register')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="<?php echo e(old('name')); ?>" placeholder="Contoh: Ahmad Fauzan" required>
            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.com" required>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="group">
            <label>Nomor HP (Opsional)</label>
            <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="081234567890">
            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="group">
            <label>Password (Minimal 6 karakter)</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="err"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
        </div>

        <button type="submit" class="btn-primary">Daftar Sekarang</button>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\MIZAN\resources\views/auth/register.blade.php ENDPATH**/ ?>