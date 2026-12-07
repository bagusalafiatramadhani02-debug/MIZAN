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
    </div>
</div>
@endsection


