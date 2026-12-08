@extends('layouts.app')

@section('title', 'Daftar Peserta Kajian - MIZAN')
@section('header', 'Daftar Peserta Kajian')

@section('content')
    <div class="bento-card" style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th style="padding: 12px;">Kode Booking</th>
                    <th style="padding: 12px;">Kajian</th>
                    <th style="padding: 12px;">Pendaftar</th>
                    <th style="padding: 12px;">Peserta</th>
                    <th style="padding: 12px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $pendaftaran)
                    <tr>
                        <td style="padding: 12px;">
                            {{ $pendaftaran->kode_booking }}
                        </td>
                        <td style="padding: 12px;">
                            {{ $pendaftaran->kajian->judul }}
                            <br>
                            {{ $pendaftaran->kajian->tempat->nama_tempat }}
                        </td>
                        <td style="padding: 12px;">
                            {{ $pendaftaran->user->name }}
                        </td>
                        <td style="padding: 12px;">
                            <ul style="list-style: none; margin: 0; padding: 0;">
                                @foreach ($pendaftaran->peserta as $peserta)
                                    <li>
                                        {{ $peserta->nama_peserta }}
                                        ({{ $peserta->jenis_kelamin }})
                                        — {{ $peserta->is_hadir ? 'Hadir' : 'Belum hadir' }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td style="padding: 12px;">
                            <a href="{{ route('pendaftaran-kajian.show', $pendaftaran) }}">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 12px;">
                            Belum ada pendaftaran kajian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
