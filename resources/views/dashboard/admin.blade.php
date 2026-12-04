@extends('layouts.app')

@section('title', 'Dashboard Admin - MIZAN')
@section('header', 'Dashboard Administrator')

@section('content')
    <div class="bento-grid">
        <div class="bento-card bento-span-6">
            <div>
                <span class="bento-tag tag-terracotta">Kendali Utama</span>
                <h2 class="bento-title">Assalamu'alaikum, {{ auth()->user()->name }}</h2>
                <p class="bento-desc">
                    Pantau pengajuan jadwal kajian baru dari panitia serta kelola pembagian hak akses pengguna MIZAN dalam satu panel.
                </p>
            </div>
            <div style="margin-top: 18px; display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ url('/validasi-kajian') }}" class="btn-olive">
                    <i data-lucide="shield-check"></i>
                    <span>Periksa Validasi Kajian</span>
                </a>
            </div>
        </div>

        <div class="bento-card canvas-tone bento-span-3">
            <div class="stat-header">
                <div class="stat-label">Menunggu Validasi</div>
                <div class="stat-icon warning"><i data-lucide="clock"></i></div>
            </div>
            <div>
                <div class="stat-value terracotta">{{ $kajianPending }}</div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Perlu keputusan Admin</p>
            </div>
        </div>

        <div class="bento-card bento-span-3">
            <div class="stat-header">
                <div class="stat-label">Kajian Disetujui</div>
                <div class="stat-icon"><i data-lucide="check-circle-2"></i></div>
            </div>
            <div>
                <div class="stat-value olive">{{ $kajianDisetujui }}</div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Tayang untuk jamaah</p>
            </div>
        </div>

        <div class="bento-card bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Total Akun Terdaftar</div>
                <div class="stat-icon info"><i data-lucide="users"></i></div>
            </div>
            <div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Admin, Panitia & Jamaah</p>
            </div>
        </div>

        <div class="bento-card canvas-tone bento-span-8">
            <div>
                <span class="bento-tag tag-olive">Arsip Keputusan</span>
                <h3 class="bento-title">Kajian Ditolak: {{ $kajianDitolak }} Jadwal</h3>
                <p class="bento-desc">
                    Setiap persetujuan maupun penolakan tercatat otomatis pada riwayat validasi (T1) beserta catatan revisi untuk panitia penyelenggara.
                </p>
            </div>
        </div>
    </div>
@endsection