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
            <span>Kelola Pengguna</span>
        </a>
        <a href="<?php echo e(url('/roles')); ?>" class="<?php echo e(request()->is('roles*') ? 'active' : ''); ?>">
            <i data-lucide="shield"></i>
            <span>Role</span>
        </a>
        <a href="<?php echo e(url('/kajians')); ?>" class="<?php echo e(request()->is('kajians*') ? 'active' : ''); ?>">
            <i data-lucide="calendar-days"></i>
            <span>Kajian</span>
        </a>
        <a href="<?php echo e(url('/pendaftaran-kajian')); ?>" class="<?php echo e(request()->is('pendaftaran-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran Kajian</span>
        </a>
        <a href="<?php echo e(url('/checkin')); ?>" class="<?php echo e(request()->is('checkin*') ? 'active' : ''); ?>">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta</span>
        </a>
        <a href="<?php echo e(url('/pembatalan-kajian')); ?>" class="<?php echo e(request()->is('pembatalan-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="history"></i>
            <span>Pembatalan Kajian</span>
        </a>
        <a href="<?php echo e(route('tempats.index')); ?>" class="<?php echo e(request()->is('tempats*') ? 'active' : ''); ?>">
            <i data-lucide="map-pin"></i>
            <span>Data Tempat</span>
        </a>
    <?php endif; ?>

    
    <?php if(auth()->check() && auth()->user()->role_id == 2): ?>
        <div class="menu-label">Panitia Kajian</div>

        <a href="<?php echo e(url('/kajians')); ?>" class="<?php echo e(request()->is('kajians*') ? 'active' : ''); ?>">
            <i data-lucide="calendar-days"></i>
            <span>Kelola Kajian</span>
        </a>

        <a href="<?php echo e(url('/pendaftaran-kajian')); ?>" class="<?php echo e(request()->is('pendaftaran-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran Kajian</span>
        </a>

        <a href="<?php echo e(url('/checkin')); ?>" class="<?php echo e(request()->is('checkin*') ? 'active' : ''); ?>">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta</span>
        </a>

        <a href="<?php echo e(url('/pembatalan-kajian')); ?>" class="<?php echo e(request()->is('pembatalan-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="history"></i>
            <span>Pembatalan Kajian</span>
        </a>

        <a href="<?php echo e(route('tempats.index')); ?>" class="<?php echo e(request()->is('tempats*') ? 'active' : ''); ?>">
            <i data-lucide="map-pin"></i>
            <span>Data Tempat</span>
        </a>
    <?php endif; ?>

    
    <?php if(auth()->check() && auth()->user()->role_id == 3): ?>
        <div class="menu-label">Jamaah</div>

        <a href="<?php echo e(url('/katalog-kajian')); ?>" class="<?php echo e(request()->is('katalog-kajian*') ? 'active' : ''); ?>">
            <i data-lucide="search"></i>
            <span>Cari Kajian</span>
        </a>

        <a href="<?php echo e(url('/tiket-saya')); ?>" class="<?php echo e(request()->is('tiket-saya*') ? 'active' : ''); ?>">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran &amp; Peserta Saya</span>
        </a>

        <a href="<?php echo e(url('/status-kehadiran')); ?>" class="<?php echo e(request()->is('status-kehadiran*') ? 'active' : ''); ?>">
            <i data-lucide="qr-code"></i>
            <span>Status Kehadiran Saya</span>
        </a>

        <a href="<?php echo e(url('/riwayat-pembatalan')); ?>" class="<?php echo e(request()->is('riwayat-pembatalan*') ? 'active' : ''); ?>">
            <i data-lucide="history"></i>
            <span>Riwayat Pembatalan</span>
        </a>

        <a href="<?php echo e(url('/profil')); ?>" class="<?php echo e(request()->is('profil*') ? 'active' : ''); ?>">
            <i data-lucide="user-round"></i>
            <span>Profil Saya</span>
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
</aside>
<?php /**PATH D:\laragon\www\MIZAN\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>