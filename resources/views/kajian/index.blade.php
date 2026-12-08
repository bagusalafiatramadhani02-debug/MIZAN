@extends('layouts.app')

@section('title', 'Jadwal Kajian - MIZAN')
@section('header', 'Daftar Kajian')

@section('content')
    @if (session('success'))
        <div style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13.5px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
        @if (auth()->check() && in_array((int) auth()->user()->role_id, [1], true))
            <form action="{{ route('kajian.index') }}" method="GET" style="display:flex; gap:8px; align-items:center;">
                <select name="status" onchange="this.form.submit()" style="width:auto;">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </form>
        @endif

        @if (in_array((int) auth()->user()->role_id, [2], true))
            <a href="{{ route('kajian.create') }}" class="btn-olive">
                <i data-lucide="plus"></i>
                <span>Buat Kajian (T3)</span>
            </a>
        @endif
    </div>

    <div class="bento-card" style="padding:0; overflow:hidden;">
        <div style="width:100%; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background-color:var(--bg-elevated); border-bottom:1px solid var(--border-subtle);">
                        <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Judul &amp; Pemateri</th>
                        <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Tempat</th>
                        <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Waktu Mulai</th>
                        <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Kuota</th>
                        @if (in_array((int) auth()->user()->role_id, [1], true))
                         <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted);">Status</th>
                        @endif
                         <th style="padding:13px 18px; font-size:12px; text-transform:uppercase; color:var(--text-muted); text-align:right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kajian as $k)
                        <tr style="border-bottom:1px solid var(--border-subtle);">
                            <td style="padding:14px 18px;">
                                <div style="font-weight:700; color:var(--text-primary);">{{ $k->judul }}</div>
                                <div style="font-size:12.5px; color:var(--text-muted); margin-top:2px;">{{ $k->pemateri }}</div>
                            </td>
                            <td style="padding:14px 18px; font-size:13.5px;">
                                {{ $k->tempat->nama_tempat ?? '-' }}
                            </td>
                            <td style="padding:14px 18px; font-size:13.5px; white-space:nowrap;">
                                {{ $k->waktu_mulai?->format('d M Y, H:i') }}
                            </td>
                            <td style="padding:14px 18px; font-size:13.5px; white-space:nowrap;">
                                {{ $k->kuota_tersedia }} / {{ $k->kuota_total }}
                            </td>
                            @if (in_array((int) auth()->user()->role_id, [1], true))
                            <td style="padding:14px 18px;">
                                @if ($k->status === 'disetujui')
                                    <span class="bento-tag tag-olive" style="margin-bottom:0;">Disetujui</span>
                                @elseif ($k->status === 'pending')
                                    <span class="bento-tag tag-terracotta" style="margin-bottom:0;">Pending</span>
                                @else
                                    <span class="bento-tag" style="margin-bottom:0; background:#FEF2F2; color:#DC2626;">
                                        {{ ucfirst($k->status) }}
                                    </span>
                                @endif
                            @endif
                            </td>
                            <td style="padding:14px 18px; text-align:right; white-space:nowrap;">
                                <a href="{{ route('kajian.show', $k->id) }}" class="btn-card-detail">
                                    <i data-lucide="eye"></i>
                                    <span>Detail</span>
                                </a>

                                @if (auth()->check() && in_array((int) auth()->user()->role_id, [1,2], true))
                                    <a href="{{ route('kajian.edit', $k->id) }}" class="btn-card-edit" style="margin-left: 6px;">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:32px 18px; text-align:center; color:var(--text-muted);">
                                Belum ada data kajian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
