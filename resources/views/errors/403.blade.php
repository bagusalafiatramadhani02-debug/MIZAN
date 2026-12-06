@extends('layouts.guest')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="brand" style="margin-bottom: 16px;">
        <h2>Akses Ditolak</h2>
        <p class="subtitle">
            {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki wewenang untuk membuka halaman ini.' }}
        </p>
    </div>

    <a href="{{ route('dashboard') }}" class="btn-primary">
        Kembali ke Dashboard
    </a>
@endsection