<aside class="sidebar">
    <div class="sidebar-logo">
        MIZAN
        <span>Sistem Manajemen Kajian</span>
    </div>

    <a href="<?php echo e(url('/dashboard')); ?>" class="<?php echo e(request()->is('dashboard') ? 'active' : ''); ?>">
        <i data-lucide="layout-dashboard"></i>
        <span>Dashboard</span>
    </a>

    
    <?php if(auth()->check() && auth()->user()->role_id == 1): ?>
        <div class="menu-label">Administrator</div>
        <a href="<?php echo e(url('/users')); ?>" class="<?php echo e(request()->is('users*') ? 'active' : ''); ?>">
            <i data-lucide="users"></i>
            <span>Kelola Pengguna (M1)</span>
        </a>
        <a href="<?php echo e(url('/validasi-kajian')); ?>" class="<?php echo e(request()->is('validasi-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="shield-check"></i>
            <span>Validasi Kajian (T1)</span>
        </a>
    <?php endif; ?>

    
    <?php if(auth()->check() && auth()->user()->role_id == 2): ?>
        <div class="menu-label">Panitia Kajian</div>
        <a href="<?php echo e(url('/tempats')); ?>" class="<?php echo e(request()->is('tempats*') ? 'active' : ''); ?>">
            <i data-lucide="map-pin"></i>
            <span>Data Lokasi Masjid (M2)</span>
        </a>
        <a href="<?php echo e(url('/kajians')); ?>" class="<?php echo e(request()->is('kajians*') ? 'active' : ''); ?>">
            <i data-lucide="calendar"></i>
            <span>Jadwal Kajian (M3)</span>
        </a>
        <a href="<?php echo e(url('/checkin')); ?>" class="<?php echo e(request()->is('checkin*') ? 'active' : ''); ?>">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta (T4)</span>
        </a>
    <?php endif; ?>

    
    <?php if(auth()->check() && auth()->user()->role_id == 3): ?>
        <div class="menu-label">Jamaah</div>
        <a href="<?php echo e(url('/katalog-kajian')); ?>" class="<?php echo e(request()->is('katalog-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="search"></i>
            <span>Cari Kajian</span>
        </a>
        <a href="<?php echo e(url('/tiket-saya')); ?>" class="<?php echo e(request()->is('tiket-saya*') ? 'active' : ''); ?>">
            <i data-lucide="ticket"></i>
            <span>Tiket Pendaftaran Saya</span>
        </a>
    <?php endif; ?>

    <div class="sidebar-footer">
        <form action="<?php echo e(url('/logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-logout">
                <i data-lucide="log-out"></i>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>
</aside><?php /**PATH C:\laragon\www\MIZAN\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>