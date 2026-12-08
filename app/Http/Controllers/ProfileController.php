<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = User::findOrFail(Auth::id());

        $roleModel = is_object($user->role)
            ? $user->role
            : Role::find($user->role_id ?? $user->id_role ?? null);

        if ($roleModel) {
            $roleName = $roleModel->nama_role
                ?? $roleModel->name
                ?? $roleModel->role
                ?? $roleModel->nama
                ?? $roleModel->role_name
                ?? 'User';
        } else {
            $roleName = $user->getRawOriginal('role') ?? $user->role ?? 'User';
        }

        return view('profile.show', compact('user', 'roleName'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }
}