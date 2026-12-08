@extends('layouts.app')

@section('title', 'Pendaftaran Saya - MIZAN')
@section('header', 'Pendaftaran Saya')

@section('content')
    @forelse ($pendaftarans as $pendaftaran)
        <div class="bento-card" style="margin-bottom: 16px;">
            <h2>{{ $pendaftaran->kajian->judul }}</h2>
            <p>Kode booking: {{ $pendaftaran->kode_booking }}</p>
            <p>Tempat: {{ $pendaftaran->kajian->tempat->nama_tempat }}</p>
            <p>Waktu: {{ $pendaftaran->kajian->waktu_mulai->format('d-m-Y H:i') }}</p>
            <p>Jumlah peserta: {{ $pendaftaran->jumlah_peserta }}</p>
            <p>Status: {{ ucfirst($pendaftaran->status) }}</p>

            <a href="{{ route('pendaftaran-kajian.show', $pendaftaran) }}">
                Lihat detail
            </a>
        </div>
    @empty
        <div class="bento-card">
            <p>Anda belum memiliki pendaftaran kajian.</p>
            <a href="{{ route('katalog-kajian.index') }}">Cari kajian</a>
        </div>
    @endforelse
@endsection
