@extends('layouts.app')

@section('title', 'Detail Kajian - MIZAN')
@section('header', 'Detail Kajian')

@section('content')
<div class="kajian-page">
    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <a href="{{ route('kajian.index') }}" class="btn-batal">Kembali ke Daftar Kajian</a>

        @if (
            auth()->check() &&
            (
                (int) auth()->user()->role_id === 1 ||
                ((int) auth()->user()->role_id === 2 && (int) $kajian->created_by === (int) auth()->id())
            ) &&
            in_array($kajian->status, ['pending', 'ditolak'], true)
        )
            <a href="{{ route('kajian.edit', $kajian->id) }}" class="btn-olive">Edit Kajian</a>
        @endif
    </div>

    <div class="card card-pad">
        <h2 class="bento-title">{{ $kajian->judul }}</h2>

        <table>
            <tr>
                <th>Pemateri</th>
                <td>{{ $kajian->pemateri }}</td>
            </tr>
            <tr>
                <th>Lokasi / Tempat</th>
                <td>
                    {{ $kajian->tempat->nama_tempat ?? '-' }}
                    @if (! empty($kajian->tempat?->alamat))
                        ({{ $kajian->tempat->alamat }})
                    @endif
                </td>
            </tr>
            <tr>
                <th>Waktu Mulai</th>
                <td>{{ $kajian->waktu_mulai?->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <th>Kuota</th>
                <td>{{ $kajian->kuota_tersedia }} / {{ $kajian->kuota_total }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td><span class="status {{ $kajian->status }}">{{ ucfirst($kajian->status) }}</span></td>
            </tr>
            <tr>
                <th>Dibuat Oleh</th>
                <td>{{ $kajian->creator->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal Dibuat</th>
                <td>{{ $kajian->created_at?->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
