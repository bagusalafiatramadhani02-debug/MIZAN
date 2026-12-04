@extends('layouts.guest')

@section('title', 'Masuk Akun - MIZAN')

@section('content')
    <div class="brand">
        <h2>Selamat Datang Kembali</h2>
        <p class="subtitle">Masuk menggunakan akun Admin, Panitia, atau Jamaah</p>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh: admin@mizan.test" required autofocus>
        </div>

        <div class="group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan kata sandi" required>
        </div>

        <button type="submit" class="btn-primary">Masuk Sekarang</button>
    </form>

    <div class="auth-switch">
        Belum punya akun jamaah? <a href="{{ route('register') }}">Daftar di sini</a>
    </div>
@endsection