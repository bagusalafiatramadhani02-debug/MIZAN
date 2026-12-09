@extends('layouts.app')

<<<<<<< HEAD
@section('title', 'Profil Saya - MIZAN')
@section('header', 'Profil Saya')

@section('content')
<div class="mizan-profile-wrap">
    @if (session('success'))
        <div class="mizan-alert-success">
            <i data-lucide="check-circle-2"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mizan-alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
=======
@section('header', 'Profil Saya')

@section('content')
<div class="profile-simple">
    @if(session('success'))
        <div class="alert-success" style="margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-danger" style="margin-bottom: 16px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<<<<<<< HEAD
    <div class="mizan-profile-grid">
        {{-- KOLOM KIRI: Kartu Ringkasan Data Users --}}
        <div class="mizan-card mizan-summary-card">
            <div class="mizan-avatar-box">
                <div class="mizan-avatar-circle">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <span class="mizan-avatar-badge" title="Akun Terverifikasi">
                    <i data-lucide="shield-check"></i>
                </span>
            </div>

            <h2 class="mizan-summary-name">{{ $user->name }}</h2>
            <span class="mizan-summary-role">{{ ucfirst($roleName) }}</span>

            <hr class="mizan-summary-divider">

            <div class="mizan-meta-list">
                <div class="mizan-meta-item">
                    <span class="mizan-meta-label">Nama Lengkap</span>
                    <span class="mizan-meta-value">{{ $user->name }}</span>
                </div>

                <div class="mizan-meta-item">
                    <span class="mizan-meta-label">Alamat Email</span>
                    <span class="mizan-meta-value">{{ $user->email }}</span>
                </div>

                <div class="mizan-meta-item">
                    <span class="mizan-meta-label">Role Akses</span>
                    <span class="mizan-meta-value">{{ ucfirst($roleName) }}</span>
                </div>

                <div class="mizan-meta-item">
                    <span class="mizan-meta-label">Bergabung Sejak</span>
                    <span class="mizan-meta-value">{{ $user->created_at?->format('d M Y') ?? '-' }}</span>
                </div>
            </div>

            <hr class="mizan-summary-divider">

            <form action="{{ route('logout') }}" method="POST" class="mizan-logout-form">
                @csrf
                <button type="submit" class="mizan-logout-link">Keluar dari Akun</button>
            </form>
        </div>

        {{-- KOLOM KANAN: Kartu Pengaturan Bertumpuk --}}
        <form action="{{ route('profile.update') }}" method="POST" class="mizan-right-stack">
            @csrf
            @method('PUT')

            {{-- Kartu 1: Informasi Dasar --}}
            <div class="mizan-card mizan-section-card">
                <div class="mizan-section-head">
                    <h3 class="mizan-section-title">Informasi Dasar</h3>
                    <p class="mizan-section-desc">Perbarui nama lengkap dan alamat email yang terdaftar pada akun Anda.</p>
                </div>

                <div class="mizan-form-grid">
                    <div class="mizan-field">
                        <label class="mizan-field-label" for="profile-name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="profile-name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="mizan-field-input"
                            placeholder="Masukkan nama lengkap"
                        >
                    </div>

                    <div class="mizan-field">
                        <label class="mizan-field-label" for="profile-email">Alamat Email</label>
                        <input
                            type="email"
                            id="profile-email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="mizan-field-input"
                            placeholder="nama@email.com"
                        >
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Keamanan Kata Sandi --}}
            <div class="mizan-card mizan-section-card">
                <div class="mizan-section-head">
                    <h3 class="mizan-section-title">Keamanan Kata Sandi</h3>
                    <p class="mizan-section-desc">Kosongkan kolom di bawah jika tidak ingin mengubah kata sandi saat ini.</p>
                </div>

                <div class="mizan-form-grid">
                    <div class="mizan-field">
                        <label class="mizan-field-label" for="pw-baru">Password Baru</label>
                        <div class="mizan-input-wrap">
                            <input
                                type="password"
                                id="pw-baru"
                                name="password"
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="mizan-field-input mizan-field-input-pw"
                            >
                            <button type="button" class="mizan-pw-toggle" onclick="toggleMizanPw('pw-baru', this)" aria-label="Tampilkan password">
                                <span class="icon-show"><i data-lucide="eye"></i></span>
                                <span class="icon-hide" hidden><i data-lucide="eye-off"></i></span>
                            </button>
                        </div>
                    </div>

                    <div class="mizan-field">
                        <label class="mizan-field-label" for="pw-konfirmasi">Konfirmasi Password Baru</label>
                        <div class="mizan-input-wrap">
                            <input
                                type="password"
                                id="pw-konfirmasi"
                                name="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                class="mizan-field-input mizan-field-input-pw"
                            >
                            <button type="button" class="mizan-pw-toggle" onclick="toggleMizanPw('pw-konfirmasi', this)" aria-label="Tampilkan konfirmasi password">
                                <span class="icon-show"><i data-lucide="eye"></i></span>
                                <span class="icon-hide" hidden><i data-lucide="eye-off"></i></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kartu 3: Simpan Perubahan --}}
            <div class="mizan-card mizan-action-card">
                <p class="mizan-action-note">Pastikan data akun sudah benar sebelum menyimpan perubahan.</p>
                <button type="submit" class="mizan-btn-primary">
                    <i data-lucide="check"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleMizanPw(inputId, btn) {
        const input = document.getElementById(inputId);
        const showIcon = btn.querySelector('.icon-show');
        const hideIcon = btn.querySelector('.icon-hide');
        if (input.type === 'password') {
            input.type = 'text';
            showIcon.hidden = true;
            hideIcon.hidden = false;
        } else {
            input.type = 'password';
            showIcon.hidden = false;
            hideIcon.hidden = true;
        }
    }
</script>
=======
    {{-- Kartu Info Akun --}}
    <div class="profile-box">
        <div class="profile-header">
            <div class="profile-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <h2 style="margin: 0; font-size: 1.15rem;">{{ $user->name }}</h2>
                <span class="role-tag">{{ ucfirst($roleName) }}</span>
            </div>
        </div>

        <table class="profile-info-table">
            <tr>
                <td>Email</td>
                <td><strong>{{ $user->email }}</strong></td>
            </tr>
            <tr>
                <td>Role</td>
                <td>{{ ucfirst($roleName) }}</td>
            </tr>
            <tr>
                <td>Bergabung</td>
                <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- Kartu Edit Profil --}}
    <div class="profile-box">
        <h3 style="margin: 0 0 14px; font-size: 1rem;">Edit Profil</h3>

        <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label>Password Baru <small style="color: #64748b;">(kosongkan jika tidak diganti)</small></label>
                <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
@endsection