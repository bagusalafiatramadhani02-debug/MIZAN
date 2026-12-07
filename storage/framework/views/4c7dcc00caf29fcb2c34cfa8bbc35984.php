

<?php $__env->startSection('title', 'Dashboard Panitia - MIZAN'); ?>
<?php $__env->startSection('header', 'Dashboard Panitia Kajian'); ?>

<?php $__env->startSection('content'); ?>
    <div class="bento-grid">
        <div class="bento-card bento-span-7">
            <div>
                <span class="bento-tag tag-olive">Operasional Acara</span>
                <h2 class="bento-title">Assalamu'alaikum, <?php echo e(auth()->user()->name); ?></h2>
                <p class="bento-desc">
                    Kelola lokasi masjid, ajukan jadwal kajian baru ke Admin, dan lakukan verifikasi kehadiran jamaah saat hari pelaksanaan.
                </p>
            </div>
        </div>

        <div class="bento-card canvas-tone bento-span-5">
            <div class="stat-header">
                <div class="stat-label">Total Jamaah Terdaftar</div>
                <div class="stat-icon"><i data-lucide="users"></i></div>
            </div>
            <div>
                <div class="stat-value olive"><?php echo e($totalPeserta); ?></div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Peserta aktif seluruh kajian</p>
            </div>
        </div>

        <div class="bento-card bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Lokasi Masjid (M2)</div>
                <div class="stat-icon info"><i data-lucide="map-pin"></i></div>
            </div>
            <div class="stat-value"><?php echo e($totalTempat); ?></div>
        </div>

        <div class="bento-card bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Total Jadwal Kajian (M3)</div>
                <div class="stat-icon"><i data-lucide="calendar"></i></div>
            </div>
            <div class="stat-value"><?php echo e($totalKajian); ?></div>
        </div>

        <div class="bento-card canvas-tone bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Menunggu Validasi</div>
                <div class="stat-icon warning"><i data-lucide="clock"></i></div>
            </div>
            <div class="stat-value terracotta"><?php echo e($kajianPending); ?></div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\MIZAN\resources\views/dashboard/panitia.blade.php ENDPATH**/ ?>