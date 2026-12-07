@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="mizan-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Tambah Pengguna Baru</h2>
            <p class="page-subtitle">Buat akun baru untuk Admin, Panitia, atau Jamaah.</p>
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

    <form action="{{ route('users.store') }}" method="POST" class="mizan-form">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama pengguna" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="contoh@mizan.test" required>
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="081234567890">
            </div>

            <div class="form-group">
                <label for="role_id" class="form-label">Role Akses</label>
                <select id="role_id" name="role_id" class="form-control" required>
                    <option value=""> Pilih Role </option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group form-full">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary btn-icon">
                <i data-lucide="save"></i>
                <span>Simpan Pengguna</span>
            </button>
        </div>
    </form>
</div>
@endsection