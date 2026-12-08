@extends('layouts.app')

@section('header', 'Profil Saya')

@section('content')
<div class="profile-simple">
    @if(session('success'))
        <div class="alert-success" style="margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-danger" style="margin-bottom: 16px;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kartu Info Akun --}}
    <div class="profile-box">
        <div class="profile-header">
            <div class="profile-initial">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            <div>
                <h2 style="margin: 0; font-size: 1.15rem;">{{ $user->name }}</h2>
                <span class="role-tag">{{ ucfirst($roleName) }}</span>
            </div>
        </div>

        <table class="profile-info-table">
            <tr>
                <td>Email</td>
                <td><strong>{{ $user->email }}</strong></td>
            </tr>
            <tr>
                <td>Role</td>
                <td>{{ ucfirst($roleName) }}</td>
            </tr>
            <tr>
                <td>Bergabung</td>
                <td>{{ $user->created_at?->format('d M Y') ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- Kartu Edit Profil --}}
    <div class="profile-box">
        <h3 style="margin: 0 0 14px; font-size: 1rem;">Edit Profil</h3>

        <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label>Password Baru <small style="color: #64748b;">(kosongkan jika tidak diganti)</small></label>
                <input type="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru">
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection