@extends('layouts.app')

@section('title', 'Edit Role - MIZAN')
@section('header', 'Edit Role')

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
@endsection
