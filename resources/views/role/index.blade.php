@extends('layouts.app')

@section('title', 'Kelola Role - MIZAN')
@section('header', 'Kelola Role')

@section('content')
<div class="tabel">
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
                                <a href="#" class="text-indigo-600 hover:underline text-sm">Edit</a>
                                <a href="#" class="text-red-600 hover:underline text-sm">Hapus</a>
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
