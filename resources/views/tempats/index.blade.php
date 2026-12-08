@extends('layouts.app')

@section('title', 'Data Tempat - MIZAN')
@section('header', 'Data Tempat')

@section('content')
    <div class="bento-card">
        @if (auth()->user()->role_id == 1)
            <p style="margin-bottom: 16px;">
                <a href="{{ route('tempats.create') }}">+ Tambah Tempat</a>
            </p>
        @endif

        @if (session('success'))
            <p style="color: green; margin-bottom: 16px;">
                {{ session('success') }}
            </p>
        @endif

        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr>
                    <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Nama Tempat</th>
                    <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Alamat</th>
                    @if (auth()->user()->role_id == 1)
                        <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($tempats as $tempat)
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                            {{ $tempat->nama_tempat }}
                        </td>
                        <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                            {{ $tempat->alamat }}
                        </td>

                        @if (auth()->user()->role_id == 1)
                            <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                                <a href="{{ route('tempats.edit', $tempat) }}">Edit</a>

                                <form
                                    action="{{ route('tempats.destroy', $tempat) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus tempat ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="{{ auth()->user()->role_id == 1 ? 3 : 2 }}"
                            style="padding: 12px;"
                        >
                            Belum ada data tempat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
