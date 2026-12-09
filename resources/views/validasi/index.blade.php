@extends('layouts.app')

@section('title', 'Validasi Kajian - MIZAN')
@section('header', 'Validasi Kajian')

@section('content')
<div class="kajian-page">
    @if (session('success'))
        <div class="alert-ok">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    {{-- Tabel 1: Antrean Kajian Pending --}}
    <div class="card">
        <div class="card-pad" style="padding-bottom: 12px;">
            <h2 class="bento-title">Menunggu Validasi</h2>
            <p class="sub">Kajian yang diajukan panitia dan perlu keputusan Admin.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Judul &amp; Pemateri</th>
                        <th>Tempat &amp; Waktu</th>
                        <th>Pengaju</th>
                        <th>Keputusan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kajianPending as $k)
                        <tr>
                            <td>
                                <div class="judul">{{ $k->judul }}</div>
                                <div class="sub">{{ $k->pemateri }} &middot; Kuota {{ $k->kuota_total }}</div>
                            </td>
                            <td>
                                <div>{{ $k->tempat->nama_tempat ?? '-' }}</div>
                                <div class="sub">{{ $k->waktu_mulai?->format('d M Y, H:i') }}</div>
                            </td>
                            <td>{{ $k->creator->name ?? '-' }}</td>
                            <td>
                                <form action="{{ route('validasi.store', $k->id) }}" method="POST" style="display:flex; gap:8px; align-items:center; flex-wrap:nowrap;">
                                    @csrf
                                    <input
                                        type="text"
                                        name="catatan"
                                        placeholder="Catatan (wajib jika ditolak)"
                                        style="width:200px; min-width:160px;"
                                    >
                                    <button type="submit" name="status_keputusan" value="disetujui" class="btn-olive" style="width:auto; white-space:nowrap; flex-shrink:0;">
                                        Setujui
                                    </button>
                                    <button type="submit" name="status_keputusan" value="ditolak" class="btn-logout" style="width:auto; padding:10px 14px; white-space:nowrap; flex-shrink:0;">
                                        Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="kosong">Tidak ada kajian yang menunggu validasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel 2: Riwayat Keputusan Validasi --}}
    <div class="card">
        <div class="card-pad" style="padding-bottom: 12px;">
            <h2 class="bento-title">Riwayat Validasi</h2>
            <p class="sub">Catatan keputusan validasi yang sudah dilakukan.</p>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kajian</th>
                        <th>Validator</th>
                        <th>Keputusan</th>
                        <th>Catatan</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatValidasi as $v)
                        <tr>
                            <td>
                                <div class="judul">{{ $v->kajian->judul ?? '-' }}</div>
                                <div class="sub">{{ $v->kajian->tempat->nama_tempat ?? '-' }}</div>
                            </td>
                            <td>{{ $v->validator->name ?? '-' }}</td>
                            <td>
                                <span class="status {{ $v->status_keputusan }}">
                                    {{ ucfirst($v->status_keputusan) }}
                                </span>
                            </td>
                            <td>{{ $v->catatan ?: '-' }}</td>
                            <td>{{ $v->created_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kosong">Belum ada riwayat validasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
