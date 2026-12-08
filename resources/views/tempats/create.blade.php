@extends('layouts.app')

@section('title', 'Tambah Tempat - MIZAN')
@section('header', 'Tambah Tempat')

@section('content')
    <div class="bento-card">
        <form action="{{ route('tempats.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 16px;">
                <label for="nama_tempat">Nama Tempat</label>
                <input
                    type="text"
                    id="nama_tempat"
                    name="nama_tempat"
                    value="{{ old('nama_tempat') }}"
                    maxlength="150"
                    required
                    style="display: block; width: 100%; padding: 10px; margin-top: 6px;"
                >
                @error('nama_tempat')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 16px;">
                <label for="alamat">Alamat</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="4"
                    required
                    style="display: block; width: 100%; padding: 10px; margin-top: 6px;"
                >{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan</button>
            <a href="{{ route('tempats.index') }}">Batal</a>
        </form>
    </div>
@endsection
