<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - MIZAN')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Readex+Pro:wght@600;700&display=swap" rel="stylesheet">
<<<<<<< HEAD
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
=======
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> 
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
    <link rel="stylesheet" href="{{ asset('css/mizan.css') }}">
</head>
<body>
    <div class="app-wrapper">
<<<<<<< HEAD
        <input type="checkbox" id="sidebar-toggle" hidden>
=======
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
        @include('layouts.partials.sidebar')

        <div class="main-area">
            <header class="topbar">
<<<<<<< HEAD
                <div class="topbar-left" style="display: flex; align-items: center; gap: 12px;">
                    <label for="sidebar-toggle" class="btn-toggle-sidebar" title="Sembunyikan/Tampilkan Sidebar" style="margin: 0;">
                        <i data-lucide="panel-left"></i>
                    </label>
                    <h1>@yield('header', 'Dashboard')</h1>
                </div>
=======
                <h1>@yield('header', 'Dashboard')</h1>
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a

                @auth
                    <a href="{{ route('profile.show') }}" class="user-pill" title="Lihat Profil">
                        <i data-lucide="user-check"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                @else
                    <div class="user-pill">
                        <i data-lucide="user"></i>
                        <span>Tamu</span>
                    </div>
                @endauth
            </header>

            <main class="content-box">
                @yield('content')
            </main>
            @include('layouts.partials.info-footer')
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
