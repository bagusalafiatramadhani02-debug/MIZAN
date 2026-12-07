@extends('layouts.guest')

@section('title', 'MIZAN - Kajian Islam')

@section('content')
    <div class="brand">
        <span class="badge">MIZAN • KAJIAN ISLAM</span>
        <h2>Selamat Datang di MIZAN</h2>
        <p class="subtitle">
            Temukan informasi dan jadwal kajian Islam bersama MIZAN.
            Silakan masuk atau buat akun untuk melanjutkan.
        </p>
    </div>
    <a href="{{ route('login') }}" class="btn-primary">Login</a>

    <div class="auth-switch">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar akun</a>
    </div>
@endsection
