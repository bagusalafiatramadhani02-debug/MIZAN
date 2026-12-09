@extends('layouts.app')

@section('title', 'Detail Pendaftaran - MIZAN')
@section('header', 'Detail Pendaftaran Kajian')

@section('content')
    <div class="bento-card pendaftaran-card">
        @if (session('success'))
            <p style="color: green; margin-bottom: 16px;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p style="color: red; margin-bottom: 16px;">
                {{ session('error') }}
            </p>
        @endif

        <h2>{{ $pendaftaranKajian->kajian->judul }}</h2>

        <div class="kajian-card__info-list">
            <div class="kajian-card__info">
                <i data-lucide="ticket" aria-hidden="true"></i>
                <span>Kode booking: {{ $pendaftaranKajian->kode_booking }}</span>
            </div>
            <div class="kajian-card__info">
                <i data-lucide="circle-check" aria-hidden="true"></i>
                <span>Status: {{ ucfirst($pendaftaranKajian->status) }}</span>
            </div>
            <div class="kajian-card__info">
                <i data-lucide="user-round" aria-hidden="true"></i>
                <span>Pemateri: {{ $pendaftaranKajian->kajian->pemateri }}</span>
            </div>
            <div class="kajian-card__info">
                <i data-lucide="landmark" aria-hidden="true"></i>
                <span>Tempat: {{ $pendaftaranKajian->kajian->tempat->nama_tempat }}</span>
            </div>
            <div class="kajian-card__info">
                <i data-lucide="calendar-days" aria-hidden="true"></i>
                <span>Waktu: {{ $pendaftaranKajian->kajian->waktu_mulai->format('d-m-Y H:i') }}</span>
            </div>
            <div class="kajian-card__info">
                <i data-lucide="users-round" aria-hidden="true"></i>
                <span>Jumlah peserta: {{ $pendaftaranKajian->jumlah_peserta }}</span>
            </div>
        </div>

        <h3 style="margin: 20px 0 4px 0;">Daftar Peserta</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Nama</th>
                    <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Jenis Kelamin</th>
                    <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendaftaranKajian->peserta as $peserta)
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                            {{ $peserta->nama_peserta }}
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                            {{ $peserta->jenis_kelamin }}
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                            <div class="kehadiran-cell">
<<<<<<< HEAD
                                <span>{{ $peserta->is_hadir ? 'Hadir' : 'Belum hadir' }}</span>

                                @if (auth()->user()->role_id == 2)
                                    <form action="{{ route('peserta.kehadiran.toggle', $peserta) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="btn-action {{ $peserta->is_hadir ? 'btn-delete' : 'btn-olive' }}">
                                            {{ $peserta->is_hadir ? 'Batalkan hadir' : 'Tandai hadir' }}
                                        </button>
                                    </form>
=======
                                @if ($peserta->checkin)
                                    <span>
                                        Sudah check in pada :
                                        {{ $peserta->checkin->waktu_checkin->format('d-m-Y H:i') }}
                                    </span>
                                @else
                                    <span>Belum</span>

                                    @if ((int) auth()->user()->role_id === 2)
                                        <form action="{{ route('peserta.checkin.store', $peserta) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-action btn-olive">
                                                Check-in
                                            </button>
                                        </form>
                                    @endif
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('dashboard') }}" class="btn-secondary btn-icon">
            <i data-lucide="arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Dashboard</span>
        </a>
    </div>
@endsection
