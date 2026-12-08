@extends('layouts.app')

@section('title', 'Pendaftaran Saya - MIZAN')
@section('header', 'Pendaftaran Saya')

@section('content')
    @forelse ($pendaftarans as $pendaftaran)
        <div class="bento-card pendaftaran-card" style="margin-bottom: 16px;">
            <h2>{{ $pendaftaran->kajian->judul }}</h2>

            <div class="kajian-card__info-list">
                <div class="kajian-card__info">
                    <i data-lucide="ticket" aria-hidden="true"></i>
                    <span>Kode booking: {{ $pendaftaran->kode_booking }}</span>
                </div>

                <div class="kajian-card__info">
                    <i data-lucide="landmark" aria-hidden="true"></i>
                    <span>Tempat: {{ $pendaftaran->kajian->tempat->nama_tempat }}</span>
                </div>

                <div class="kajian-card__info">
                    <i data-lucide="calendar-days" aria-hidden="true"></i>
                    <span>Waktu: {{ $pendaftaran->kajian->waktu_mulai->format('d-m-Y H:i') }}</span>
                </div>

                <div class="kajian-card__info">
                    <i data-lucide="users-round" aria-hidden="true"></i>
                    <span>Jumlah peserta: {{ $pendaftaran->jumlah_peserta }}</span>
                </div>

                <div class="kajian-card__info">
                    <i data-lucide="circle-check" aria-hidden="true"></i>
                    <span>Status: {{ ucfirst($pendaftaran->status) }}</span>
                </div>
            </div>

            <a href="{{ route('pendaftaran-kajian.show', $pendaftaran) }}" class="btn-primary btn-icon">
                <i data-lucide="eye" aria-hidden="true"></i>
                <span>Lihat detail</span>
            </a>
        </div>
    @empty
        <div class="bento-card">
            <p>Anda belum memiliki pendaftaran kajian.</p>
            <a href="{{ route('katalog-kajian.index') }}">Cari kajian</a>
        </div>
    @endforelse
@endsection
