@extends('layouts.app')

@section('title', 'Katalog Kajian - MIZAN')
@section('header', 'Katalog Kajian')

@section('content')
    @forelse ($kajians as $kajian)
        <div class="bento-card" style="margin-bottom: 16px;">
            <h2>{{ $kajian->judul }}</h2>
            <p>Pemateri: {{ $kajian->pemateri }}</p>
            <p>Tempat: {{ $kajian->tempat->nama_tempat }}</p>
            <p>Waktu: {{ $kajian->waktu_mulai->format('d-m-Y H:i') }}</p>
            <p>Sisa kuota: {{ $kajian->kuota_tersedia }}</p>

            <a href="{{ route('pendaftaran-kajian.create', $kajian) }}">
                Daftar Kajian
            </a>
        </div>
    @empty
        <div class="bento-card">
            <p>Belum ada kajian yang tersedia untuk didaftarkan.</p>
        </div>
    @endforelse
@endsection
