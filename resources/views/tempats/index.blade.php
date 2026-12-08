@extends('layouts.app')

@section('title', 'Data Tempat - MIZAN')
@section('header', 'Data Tempat')

@section('content')
<div class="mizan-card tempat-header-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Data Tempat</h2>
            <p class="page-subtitle">Daftar seluruh masjid dan lokasi pelaksanaan kajian MIZAN.</p>
        </div>

        @if (auth()->user()?->role_id == 1)
            <a href="{{ route('tempats.create') }}" class="btn-primary btn-icon">
                <i data-lucide="plus"></i>
                <span>Tambah Tempat</span>
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert-success tempat-alert">
            {{ session('success') }}
        </div>
    @endif
</div>

<div class="tempat-grid">
    @forelse ($tempats as $tempat)
        <div class="tempat-card">
            <div>
                <div class="tempat-card-top">
                    <div class="tempat-icon-badge">
                        <i data-lucide="map-pin"></i>
                    </div>
                    <span class="tempat-tag">Lokasi Kajian</span>
                </div>

                <h3 class="tempat-title">{{ $tempat->nama_tempat }}</h3>
                <p class="tempat-address">{{ $tempat->alamat }}</p>
            </div>

            @if (auth()->user()?->role_id == 1)
                <div class="tempat-card-footer">
                    <a href="{{ route('tempats.edit', $tempat) }}" class="btn-card-edit">
                        <i data-lucide="pencil"></i>
                        <span>Edit</span>
                    </a>

                    <form
                        action="{{ route('tempats.destroy', $tempat) }}"
                        method="POST"
                        class="tempat-delete-form"
                        onsubmit="return confirm('Yakin ingin menghapus tempat {{ $tempat->nama_tempat }}?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-card-delete">
                            <i data-lucide="trash-2"></i>
                            <span>Hapus</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="tempat-empty">
            Belum ada data tempat yang terdaftar.
        </div>
    @endforelse
</div>
@endsection