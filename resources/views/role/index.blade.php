@extends('layouts.app')

@section('title', 'Kelola Role - MIZAN')
@section('header', 'Kelola Role')

@section('content')
@if (session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div style="background:#ECFDF5; color:#047857; border:1px solid #A7F3D0; padding:12px 16px; border-radius:10px; margin-bottom:16px; font-size:13.5px;">
        {{ session('success') }}
    </div>
@endif
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px 28px;">
    {{-- Header Card --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 16px;">
        <div>
            <h2 style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #0f172a;">Kelola Role</h2>
            <p style="margin: 4px 0 0; font-size: 0.85rem; color: #64748b;">Daftar seluruh role dan hak akses pengguna MIZAN.</p>
<a href="{{ route('role.create') }}">
    <i data-lucide="plus"></i>
    <span>Tambah Role</span>
</a>
<div class="tabel-role">
    <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600 text-sm uppercase">
                        <th class="py-3 px-6">ID</th>
                        <th class="py-3 px-6">Nama Role</th>
                        <th class="py-3 px-6">Jumlah User</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    @forelse ($roles as $role)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-6">{{ $role->id }}</td>
                            <td class="py-3 px-6 font-medium">{{ $role->name }}</td>
                            <td class="py-3 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    {{ $role->users_count }} user
                                </span>
                            </td>
                            <td class="py-3 px-6 text-right space-x-2">
                                <a href="{{ route('role.edit', $role->id) }}" class="text-indigo-600 hover:underline text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('role.delete', $role->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus role {{ $role->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border:none; cursor:pointer; padding:5px 11px; border-radius:8px; font-size:12.5px; font-weight:600; color:#DC2626; background-color:#FEF2F2; margin-left:6px;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 px-6 text-center text-gray-500">
                                Belum ada data role.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('role.create') }}" style="display: inline-flex; align-items: center; gap: 8px; width: auto; white-space: nowrap; background-color: #047857; color: #ffffff; padding: 10px 18px; border-radius: 8px; font-size: 0.875rem; font-weight: 600; text-decoration: none; flex-shrink: 0;">
            <i data-lucide="plus" style="width: 17px; height: 17px;"></i>
            <span>Tambah Role</span>
        </a>
    </div>

    {{-- Tabel --}}
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background-color: #ffffff; border-bottom: 1px solid #e2e8f0; color: #475569; font-size: 0.82rem; font-weight: 600;">
                    <th style="padding: 12px 16px; width: 80px;">ID</th>
                    <th style="padding: 12px 16px;">Nama Role</th>
                    <th style="padding: 12px 16px;">Jumlah User</th>
                    <th style="padding: 12px 16px; text-align: center; width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody style="font-size: 0.875rem; color: #1e293b;">
                @forelse ($roles as $role)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 14px 16px; color: #475569;">{{ $role->id }}</td>
                        <td style="padding: 14px 16px; font-weight: 600; color: #0f172a;">{{ $role->name }}</td>
                        <td style="padding: 14px 16px;">
                            <span style="display: inline-block; background-color: #EFF6FF; color: #2563EB; font-size: 0.75rem; font-weight: 600; padding: 3px 10px; border-radius: 99px;">
                                {{ $role->users_count }} user
                            </span>
                        </td>
                        <td style="padding: 14px 16px; text-align: center; white-space: nowrap;">
                            <a href="{{ route('role.edit', $role->id) }}" style="display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; color: #2563EB; background-color: #ffffff; border: 1px solid #BFDBFE; text-decoration: none;">
                                <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('role.delete', $role->id) }}" method="POST" style="display: inline-flex; margin: 0;" onsubmit="return confirm('Yakin ingin menghapus role {{ $role->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="display: inline-flex; align-items: center; gap: 5px; cursor: pointer; padding: 5px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 600; color: #DC2626; background-color: #FEF2F2; border: 1px solid #FECACA; margin-left: 6px;">
                                    <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding: 24px 16px; text-align: center; color: #64748b;">
                            Belum ada data role.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<<<<<<< HEAD
@endsection
=======
@endsection


>>>>>>> ebdace5 (Membuat transaksi kajian)
