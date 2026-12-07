@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="mizan-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Edit Pengguna</h2>
            <p class="page-subtitle">Perbarui informasi akun dan hak akses pengguna.</p>
        </div>

        <a href="{{ route('users.index') }}" class="btn-secondary btn-icon">
            <i data-lucide="arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="alert-danger">
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" class="mizan-form">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control" placeholder="081234567890">
            </div>

            <div class="form-group">
                <label for="role_id" class="form-label">Role Akses</label>
                <select id="role_id" name="role_id" class="form-control" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group form-full">
                <label for="password" class="form-label">Password Baru</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                <small class="form-hint">Isi minimal 6 karakter hanya jika ingin mengganti password lama.</small>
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
@endsection
