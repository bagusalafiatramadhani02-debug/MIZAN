@extends('layouts.app')

@section('title', 'Data Tempat - MIZAN')
@section('header', 'Data Tempat')

@section('content')
    <div class="bento-card">
        @forelse ($tempats as $tempat)
            @if ($loop->first)
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr>
                            <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Nama Tempat</th>
                            <th style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

                        <tr>
                            <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                                {{ $tempat->nama_tempat }}
                            </td>
                            <td style="padding: 12px; border-bottom: 1px solid var(--border-subtle);">
                                {{ $tempat->alamat }}
                            </td>
                        </tr>

            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <p>Belum ada data tempat.</p>
        @endforelse
    </div>
@endsection
