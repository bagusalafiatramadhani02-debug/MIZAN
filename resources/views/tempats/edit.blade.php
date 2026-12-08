@extends('layouts.app')

@section('title', 'Edit Tempat - MIZAN')
@section('header', 'Edit Tempat')

@section('content')
    <div class="bento-card">
        <form action="{{ route('tempats.update', $tempat) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label for="nama_tempat">Nama Tempat</label>
                <input
                    type="text"
                    id="nama_tempat"
                    name="nama_tempat"
                    value="{{ old('nama_tempat', $tempat->nama_tempat) }}"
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
                >{{ old('alamat', $tempat->alamat) }}</textarea>
                @error('alamat')
                    <p style="color: red;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('tempats.index') }}">Batal</a>
        </form>
    </div>
@endsection
