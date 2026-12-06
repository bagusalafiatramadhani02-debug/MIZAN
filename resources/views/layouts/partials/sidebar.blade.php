<aside class="sidebar">
    <div class="sidebar-logo">
        MIZAN
        <span>Sistem Manajemen Kajian</span>
    </div>

    <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i data-lucide="layout-dashboard"></i>
        <span>Dashboard</span>
    </a>

    {{-- MENU KHUSUS ADMIN (role_id = 1) --}}
    @if (auth()->check() && auth()->user()->role_id == 1)
        <div class="menu-label">Administrator</div>
        <a href="{{ url('/users') }}" class="{{ request()->is('users*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Kelola Pengguna</span>
        </a>
        <a href="{{ url('/roles') }}" class="{{ request()->is('roles*') ? 'active' : '' }}">
            <i data-lucide="shield"></i>
            <span>Role</span>
        </a>
        <a href="{{ url('/kajians') }}" class="{{ request()->is('kajians*') ? 'active' : '' }}">
            <i data-lucide="calendar-days"></i>
            <span>Kajian</span>
        </a>
        <a href="{{ url('/pendaftaran-kajian') }}" class="{{ request()->is('pendaftaran-kajian*') ? 'active' : '' }}">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran Kajian</span>
        </a>
        <a href="{{ url('/checkin') }}" class="{{ request()->is('checkin*') ? 'active' : '' }}">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta</span>
        </a>
        <a href="{{ url('/pembatalan-kajian') }}" class="{{ request()->is('pembatalan-kajian*') ? 'active' : '' }}">
            <i data-lucide="history"></i>
            <span>Pembatalan Kajian</span>
        </a>
        <a href="{{ route('tempats.index') }}" class="{{ request()->is('tempats*') ? 'active' : '' }}">
            <i data-lucide="map-pin"></i>
            <span>Data Tempat</span>
        </a>
    @endif

    {{-- MENU KHUSUS PANITIA (role_id = 2) --}}
    @if (auth()->check() && auth()->user()->role_id == 2)
        <div class="menu-label">Panitia Kajian</div>

        <a href="{{ url('/kajians') }}" class="{{ request()->is('kajians*') ? 'active' : '' }}">
            <i data-lucide="calendar-days"></i>
            <span>Kelola Kajian</span>
        </a>

        <a href="{{ url('/pendaftaran-kajian') }}" class="{{ request()->is('pendaftaran-kajian*') ? 'active' : '' }}">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran Kajian</span>
        </a>

        <a href="{{ url('/checkin') }}" class="{{ request()->is('checkin*') ? 'active' : '' }}">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta</span>
        </a>

        <a href="{{ url('/pembatalan-kajian') }}" class="{{ request()->is('pembatalan-kajian*') ? 'active' : '' }}">
            <i data-lucide="history"></i>
            <span>Pembatalan Kajian</span>
        </a>

        <a href="{{ route('tempats.index') }}" class="{{ request()->is('tempats*') ? 'active' : '' }}">
            <i data-lucide="map-pin"></i>
            <span>Data Tempat</span>
        </a>
    @endif

    {{-- MENU KHUSUS JAMAAH (role_id = 3) --}}
    @if (auth()->check() && auth()->user()->role_id == 3)
        <div class="menu-label">Jamaah</div>

        <a href="{{ url('/katalog-kajian') }}" class="{{ request()->is('katalog-kajian*') ? 'active' : '' }}">
            <i data-lucide="search"></i>
            <span>Cari Kajian</span>
        </a>

        <a href="{{ url('/tiket-saya') }}" class="{{ request()->is('tiket-saya*') ? 'active' : '' }}">
            <i data-lucide="clipboard-list"></i>
            <span>Pendaftaran &amp; Peserta Saya</span>
        </a>

        <a href="{{ url('/status-kehadiran') }}" class="{{ request()->is('status-kehadiran*') ? 'active' : '' }}">
            <i data-lucide="qr-code"></i>
            <span>Status Kehadiran Saya</span>
        </a>

        <a href="{{ url('/riwayat-pembatalan') }}" class="{{ request()->is('riwayat-pembatalan*') ? 'active' : '' }}">
            <i data-lucide="history"></i>
            <span>Riwayat Pembatalan</span>
        </a>

        <a href="{{ url('/profil') }}" class="{{ request()->is('profil*') ? 'active' : '' }}">
            <i data-lucide="user-round"></i>
            <span>Profil Saya</span>
        </a>
    @endif
        <div class="sidebar-footer">
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <i data-lucide="log-out"></i>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>
</aside>
