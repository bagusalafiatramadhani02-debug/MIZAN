<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MIZAN - Direktori Kajian Islam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mizan.css') }}">
</head>
<body>
<div class="home-page">
    {{-- Navbar --}}
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="nav-brand">
                MIZAN
                <span>Direktori Kajian Islam</span>
            </a>

            <nav class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-olive">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-olive">Daftar Jamaah</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero & Pencarian ala direktori jadwal kajian --}}
    <section class="hero">
        <div class="container">
            <span class="badge">MIZAN &bull; INFO KAJIAN</span>
            <h1>Temukan Jadwal Kajian Islam Terdekat</h1>
            <p class="hero-sub">
                Cari informasi kajian berdasarkan judul materi, nama pemateri, atau lokasi masjid yang terverifikasi di MIZAN.
            </p>

            <form action="{{ route('home') }}" method="GET" class="search-box">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul kajian atau nama ustadz..."
                >
                <select name="tempat_id">
                    <option value="">Semua Lokasi Masjid</option>
                    @foreach ($tempats as $tempat)
                        <option value="{{ $tempat->id }}" {{ (string) request('tempat_id') === (string) $tempat->id ? 'selected' : '' }}>
                            {{ $tempat->nama_tempat }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-olive">Cari Kajian</button>
            </form>
        </div>
    </section>

    {{-- Daftar Jadwal Kajian --}}
    <main class="container main-list">
        <div class="list-head">
            <div>
                <h2>Kajian Tersedia</h2>
                <p>Menampilkan {{ $kajians->count() }} kajian tervalidasi</p>
            </div>
            @if (request('q') || request('tempat_id'))
                <a href="{{ route('home') }}" class="reset-link">Reset Filter</a>
            @endif
        </div>

        <div class="kajian-grid">
            @forelse ($kajians as $k)
                <article class="kajian-card">
                    <div class="card-top">
                        <span class="waktu-pill">
                            <i data-lucide="calendar"></i>
                            {{ $k->waktu_mulai?->format('d M Y, H:i') }} WIB
                        </span>
                        <span class="kuota-pill">
                            Sisa {{ $k->kuota_tersedia }}/{{ $k->kuota_total }}
                        </span>
                    </div>

                    <h3>{{ $k->judul }}</h3>

                    <div class="meta-list">
                        <div class="meta-item">
                            <i data-lucide="user"></i>
                            <span>{{ $k->pemateri }}</span>
                        </div>
                        <div class="meta-item">
                            <i data-lucide="map-pin"></i>
                            <span>{{ $k->tempat->nama_tempat ?? '-' }}</span>
                        </div>
                        @if (! empty($k->tempat?->alamat))
                            <div class="meta-alamat">{{ $k->tempat->alamat }}</div>
                        @endif
                    </div>

                    <div class="card-footer">
                        @auth
                            @if ((int) auth()->user()->role_id === 3)
                                <a href="{{ route('pendaftaran-kajian.create', $k->id) }}" class="btn-olive">Daftar Kajian</a>
                            @else
                                <a href="{{ route('kajian.show', $k->id) }}" class="btn-outline">Lihat Detail</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-olive">Masuk untuk Daftar</a>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="empty-box">
                    Belum ada jadwal kajian yang sesuai dengan pencarian Anda.
                </div>
            @endforelse
        </div>
    </main>

    <footer class="home-footer">
        <div class="container">
            &copy; {{ date('Y') }} MIZAN &mdash; Manajemen Informasi Zakat dan Kajian.
        </div>
    </footer>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>
