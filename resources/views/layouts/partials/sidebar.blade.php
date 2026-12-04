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
    @if(auth()->check() && auth()->user()->role_id == 1)
        <div class="menu-label">Administrator</div>
        <a href="{{ url('/users') }}" class="{{ request()->is('users*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Kelola Pengguna (M1)</span>
        </a>
        <a href="{{ url('/validasi-kajian') }}" class="{{ request()->is('validasi-kajian*') ? 'active' : '' }}">
            <i data-lucide="shield-check"></i>
            <span>Validasi Kajian (T1)</span>
        </a>
    @endif

    {{-- MENU KHUSUS PANITIA (role_id = 2) --}}
    @if(auth()->check() && auth()->user()->role_id == 2)
        <div class="menu-label">Panitia Kajian</div>
        <a href="{{ url('/tempats') }}" class="{{ request()->is('tempats*') ? 'active' : '' }}">
            <i data-lucide="map-pin"></i>
            <span>Data Lokasi Masjid (M2)</span>
        </a>
        <a href="{{ url('/kajians') }}" class="{{ request()->is('kajians*') ? 'active' : '' }}">
            <i data-lucide="calendar"></i>
            <span>Jadwal Kajian (M3)</span>
        </a>
        <a href="{{ url('/checkin') }}" class="{{ request()->is('checkin*') ? 'active' : '' }}">
            <i data-lucide="qr-code"></i>
            <span>Check-in Peserta (T4)</span>
        </a>
    @endif

    {{-- MENU KHUSUS JAMAAH (role_id = 3) --}}
    @if(auth()->check() && auth()->user()->role_id == 3)
        <div class="menu-label">Jamaah</div>
        <a href="{{ url('/katalog-kajian') }}" class="{{ request()->is('katalog-kajian*') ? 'active' : '' }}">
            <i data-lucide="search"></i>
            <span>Cari Kajian</span>
        </a>
        <a href="{{ url('/tiket-saya') }}" class="{{ request()->is('tiket-saya*') ? 'active' : '' }}">
            <i data-lucide="ticket"></i>
            <span>Tiket Pendaftaran Saya</span>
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