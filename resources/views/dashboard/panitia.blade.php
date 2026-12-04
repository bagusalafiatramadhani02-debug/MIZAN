@extends('layouts.app')

@section('title', 'Dashboard Panitia - MIZAN')
@section('header', 'Dashboard Panitia Kajian')

@section('content')
    <div class="bento-grid">
        <div class="bento-card bento-span-7">
            <div>
                <span class="bento-tag tag-olive">Operasional Acara</span>
                <h2 class="bento-title">Assalamu'alaikum, {{ auth()->user()->name }}</h2>
                <p class="bento-desc">
                    Kelola lokasi masjid, ajukan jadwal kajian baru ke Admin, dan lakukan verifikasi kehadiran jamaah saat hari pelaksanaan.
                </p>
            </div>
        </div>

        <div class="bento-card canvas-tone bento-span-5">
            <div class="stat-header">
                <div class="stat-label">Total Jamaah Terdaftar</div>
                <div class="stat-icon"><i data-lucide="users"></i></div>
            </div>
            <div>
                <div class="stat-value olive">{{ $totalPeserta }}</div>
                <p class="bento-desc" style="margin-top: 6px; font-size: 12px;">Peserta aktif seluruh kajian</p>
            </div>
        </div>

        <div class="bento-card bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Lokasi Masjid (M2)</div>
                <div class="stat-icon info"><i data-lucide="map-pin"></i></div>
            </div>
            <div class="stat-value">{{ $totalTempat }}</div>
        </div>

        <div class="bento-card bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Total Jadwal Kajian (M3)</div>
                <div class="stat-icon"><i data-lucide="calendar"></i></div>
            </div>
            <div class="stat-value">{{ $totalKajian }}</div>
        </div>

        <div class="bento-card canvas-tone bento-span-4">
            <div class="stat-header">
                <div class="stat-label">Menunggu Validasi</div>
                <div class="stat-icon warning"><i data-lucide="clock"></i></div>
            </div>
            <div class="stat-value terracotta">{{ $kajianPending }}</div>
        </div>
    </div>
@endsection