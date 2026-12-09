@extends('layouts.app')

@section('title', 'Jadwal Kajian - MIZAN')
@section('header', 'Daftar Kajian')

@section('content')
<div class="kajian-page">
    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    <div class="toolbar">
        @if (auth()->check() && in_array((int) auth()->user()->role_id, [1, 2], true))
            <form action="{{ route('kajian.index') }}" method="GET">
                <select name="status" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </form>
        @endif

        @if (auth()->check() && (int) auth()->user()->role_id === 2)
            <a href="{{ route('kajian.create') }}" class="btn-olive">
                <i data-lucide="plus"></i>
                <span>Buat Kajian</span>
            </a>
        @endif
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul &amp; Pemateri</th>
                        <th>Tempat</th>
                        <th>Waktu Mulai</th>
                        <th>Kuota</th>
                        @if (auth()->check() && in_array((int) auth()->user()->role_id, [1, 2], true))
                            <th>Status</th>
                        @endif
                        <th class="kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kajian as $k)
                        <tr>
                            <td>
                                <div class="judul">{{ $k->judul }}</div>
                                <div class="sub">{{ $k->pemateri }}</div>
                            </td>
                            <td>{{ $k->tempat->nama_tempat ?? '-' }}</td>
                            <td>{{ $k->waktu_mulai?->format('d M Y, H:i') }}</td>
                            <td>{{ $k->kuota_tersedia }} / {{ $k->kuota_total }}</td>

                            @if (auth()->check() && in_array((int) auth()->user()->role_id, [1, 2], true))
                                <td>
                                    <span class="status {{ $k->status }}">{{ ucfirst($k->status) }}</span>
                                </td>
                            @endif

                            <td class="kanan">
                                <div class="action-group">
                                    <a href="{{ route('kajian.show', $k->id) }}" class="btn-card-detail">Detail</a>

                                    @if (
                                        auth()->check() &&
                                        (int) auth()->user()->role_id === 2 &&
                                        in_array($k->status, ['pending', 'ditolak'], true)
                                    )
                                        <a href="{{ route('kajian.edit', $k->id) }}" class="btn-card-edit">Edit</a>
                                    @endif

                                    @if (
                                        auth()->check() &&
                                        (int) auth()->user()->role_id === 2 &&
                                        (int) $k->created_by === (int) auth()->id() &&
                                        in_array($k->status, ['pending', 'disetujui'], true)
                                    )
                                        <a href="{{ route('kajian.batal.form', $k->id) }}" class="btn-card-delete">Batalkan</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->check() && in_array((int) auth()->user()->role_id, [1, 2], true) ? 6 : 5 }}" class="kosong">
                                Belum ada data kajian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection