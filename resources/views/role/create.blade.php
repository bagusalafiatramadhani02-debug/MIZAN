@extends('layouts.app')

@section('title', 'Tambah Role - MIZAN')
@section('header', 'Tambah Role')

@section('content')
<div class="mizan-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Tambah Role Baru</h2>
            <p class="page-subtitle">Buat peran baru beserta deskripsi tugas pengguna MIZAN.</p>
        </div>

        <a href="{{ route('role.index') }}" class="btn-secondary btn-icon">
            <i data-lucide="arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="alert-danger">
            <ul class="error-list">
<<<<<<< HEAD
    @if ($errors->any())
        <div>
            <ul>
=======
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('role.store') }}" method="POST" class="mizan-form">
        @csrf

        <div class="form-grid">
            <div class="form-group form-full">
                <label for="name" class="form-label">Nama Role</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control"
                    maxlength="50"
                    placeholder="contoh: bendahara"
                    required
                >
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group form-full">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control"
                    placeholder="Opsional: jelaskan tugas role ini"
                >{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary btn-icon">
                <i data-lucide="save"></i>
                <span>Simpan Role</span>
            </button>
        </div>
    </form>
</div>
<<<<<<< HEAD
@endsection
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
=======
@endsection
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
