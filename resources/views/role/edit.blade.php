@extends('layouts.app')

@section('title', 'Edit Role - MIZAN')
@section('header', 'Edit Role')

@section('content')
<div class="mizan-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Edit Role</h2>
            <p class="page-subtitle">Perbarui nama peran atau deskripsi tugas pengguna.</p>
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

    <form action="{{ route('role.update', $role->id) }}" method="POST" class="mizan-form">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group form-full">
                <label for="name" class="form-label">Nama Role</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $role->name) }}"
                    class="form-control"
                    maxlength="50"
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
                >{{ old('description', $role->description) }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary btn-icon">
                <i data-lucide="save"></i>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
<<<<<<< HEAD
    <form action="{{ route('role.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="name">Nama Role</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $role->name) }}"
                maxlength="50"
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
            >{{ old('description', $role->description) }}</textarea>
            @error('description')
                <small>{{ $message }}</small>
            @enderror
        </div>

        <div>
            <a href="{{ route('role.index') }}">Batal</a>
            <button type="submit">Simpan Perubahan</button>
        </div>
    </form>
=======
>>>>>>> b0bbc361b3fc1720c8d2680cf5667e79c8e3af8a
@endsection
