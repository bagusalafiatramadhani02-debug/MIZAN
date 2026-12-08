@extends('layouts.app')

@section('title', 'Katalog Kajian - MIZAN')
@section('header', 'Katalog Kajian')

@section('content')
    <div class="kajian-list">
        @forelse ($kajians as $kajian)
            <article class="kajian-card">
                <img class="kajian-card__image" src="{{ asset('images/gambar-masjid.png') }}" alt="Masjid tempat kajian">
                <div class="kajian-card__body">
                    <h2>{{ $kajian->judul }}</h2>
                    <div class="kajian-card__info-list">
                        <div class="kajian-card__info">
                            <i data-lucide="user-round" aria-hidden="true"></i>
                            <span>{{ $kajian->pemateri }}</span>
                        </div>

                        <div class="kajian-card__info">
                            <i data-lucide="landmark" aria-hidden="true"></i>
                            <span>{{ $kajian->tempat->nama_tempat }}</span>
                        </div>

                        <div class="kajian-card__info">
                            <i data-lucide="calendar-days" aria-hidden="true"></i>
                            <span>{{ $kajian->waktu_mulai->format('d-m-Y') }}</span>
                        </div>

                        <div class="kajian-card__info">
                            <i data-lucide="clock-3" aria-hidden="true"></i>
                            <span>Pukul {{ $kajian->waktu_mulai->format('H:i') }}</span>
                        </div>

                        <div class="kajian-card__info">
                            <i data-lucide="users-round" aria-hidden="true"></i>
                            <span>Sisa kuota: {{ $kajian->kuota_tersedia }}</span>
                        </div>
                    </div>

                    <a href="{{ route('pendaftaran-kajian.create', $kajian) }}">
                        Daftar Kajian
                    </a>
                </div>
            </article>
        @empty
            <p>Belum ada kajian yang tersedia untuk didaftarkan.</p>
        @endforelse
    </div>
@endsection
