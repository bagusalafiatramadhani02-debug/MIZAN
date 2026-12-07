<?php $__env->startSection('title', 'Dashboard Jamaah - MIZAN'); ?>
<?php $__env->startSection('header', 'Beranda Jamaah'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bento-grid">
        <div class="bento-card bento-span-8">
            <div>
                <span class="bento-tag tag-olive">Portal Jamaah</span>
                <h2 class="bento-title">Assalamu'alaikum, <?php echo e(auth()->user()->name); ?></h2>
                <p class="bento-desc">
                    Temukan kajian ilmu terdekat yang telah terverifikasi dan amankan kuota kursi kehadiran Anda sebelum penuh.
                </p>
            </div>
            <div style="margin-top: 18px;">
                <a href="<?php echo e(url('/katalog-kajian')); ?>" class="btn-olive">
                    <i data-lucide="search"></i>
                    <span>Jelajahi Jadwal Kajian</span>
                </a>
            </div>
        </div>

        <div class="bento-card canvas-tone bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Kajian Tersedia / Tiket Saya</div>
                <div class="stat-icon warning"><i data-lucide="ticket"></i></div>
            </div>
            <div>
                <div class="stat-value terracotta"><?php echo e($kajianTersedia); ?> <span style="font-size: 16px; font-weight: 500; color: #64748B;">/ <?php echo e($tiketAktif); ?> tiket</span></div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Jadwal aktif & pendaftaran Anda</p>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\MIZAN\resources\views/dashboard/jamaah.blade.php ENDPATH**/ ?>