@extends('layouts.guest')

@section('title', 'Daftar Akun Jamaah - MIZAN')

@section('content')
    <div class="brand">
        <span class="badge">MIZAN • KAJIAN ISLAM</span>
        <h2>Daftar Akun Jamaah</h2>
        <p class="subtitle">Buat akun untuk mendaftar dan memantau jadwal kajian</p>
    </div>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Fauzan" required>
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
            @error('email') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="group">
            <label>Nomor HP (Opsional)</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890">
            @error('phone') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="group">
            <label>Password (Minimal 6 karakter)</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            @error('password') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required>
        </div>

        <button type="submit" class="btn-primary">Daftar Sekarang</button>
    </form>
@endsection