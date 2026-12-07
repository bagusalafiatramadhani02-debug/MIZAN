@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="mizan-card">
    <div class="page-header">
        <div>
            <h2 class="page-title">Kelola Pengguna</h2>
            <p class="page-subtitle">Daftar seluruh akun Admin, Panitia, dan Jamaah.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn-primary btn-icon">
            <i data-lucide="user-plus"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="table-responsive">
        <table class="mizan-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="font-semibold">{{ $user->name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->role_id == 1)
                                <span class="role-badge role-admin">Admin</span>
                            @elseif($user->role_id == 2)
                                <span class="role-badge role-panitia">Panitia</span>
                            @else
                                <span class="role-badge role-jamaah">Jamaah</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-group">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn-action btn-edit" title="Edit">
                                    <i data-lucide="pencil"></i>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Hapus">
                                        <i data-lucide="trash-2"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection