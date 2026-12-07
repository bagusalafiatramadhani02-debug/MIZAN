@extends('layouts.app')

@section('title', 'Tambah Role - MIZAN')
@section('header', 'Tambah Role')

@section('content')
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('role.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nama Role</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name') }}"
                maxlength="50"
                placeholder="contoh: bendahara"
                required
            >
            @error('name')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div>
            <label for="description">Deskripsi</label>
            <textarea
                name="description"
                id="description"
                rows="3"
                placeholder="Opsional: jelaskan tugas role ini"
            >{{ old('description') }}</textarea>
            @error('description')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div>
            <a href="{{ route('role.index') }}">Batal</a>
            <button type="submit">Simpan Role</button>
        </div>
    </form>
@endsection
