@extends('layouts.app')

@section('title', 'Detail Pendaftaran - MIZAN')
@section('header', 'Detail Pendaftaran Kajian')

@section('content')
    <div class="bento-card">
        @if (session('success'))
            <p style="color: green; margin-bottom: 16px;">
                {{ session('success') }}
            </p>
        @endif

        <h2>{{ $pendaftaranKajian->kajian->judul }}</h2>

        <p><strong>Kode booking:</strong> {{ $pendaftaranKajian->kode_booking }}</p>
        <p><strong>Status:</strong> {{ ucfirst($pendaftaranKajian->status) }}</p>
        <p><strong>Pemateri:</strong> {{ $pendaftaranKajian->kajian->pemateri }}</p>
        <p><strong>Tempat:</strong> {{ $pendaftaranKajian->kajian->tempat->nama_tempat }}</p>
        <p><strong>Waktu:</strong> {{ $pendaftaranKajian->kajian->waktu_mulai->format('d-m-Y H:i') }}</p>
        <p><strong>Jumlah peserta:</strong> {{ $pendaftaranKajian->jumlah_peserta }}</p>

        <h3 style="margin-top: 24px;">Daftar Peserta</h3>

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
                            {{ $peserta->is_hadir ? 'Hadir' : 'Belum hadir' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 20px;">
            <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
        </p>
    </div>
@endsection
