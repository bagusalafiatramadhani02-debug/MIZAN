<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    private function validateRole(Request $request, ?Role $role = null): array
    {
        $request->merge([
            'name' => strtolower(trim((string) $request->input('name'))),
        ]);

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($role?->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama role wajib diisi.',
            'name.max'      => 'Nama role maksimal 50 karakter.',
            'name.unique'   => 'Nama role tersebut sudah ada.',
        ]);
    }

    public function index(): View
    {

        $roles = Role::withCount('users')->orderBy('id')->get();

        return view('role.index', compact('roles'));
    }

    public function create(): View
    {
        return view('roles.create');
    }

    public function store(Request $request): RedirectResponse
    {

        $validated = $this->validateRole($request);

        Role::create($validated);

        return redirect()->route('roles.index')->with('success', 'Role baru berhasil ditambahkan.');
    }

    public function edit(Role $role): View
    {

        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $this->validateRole($request, $role);

        $role->update($validated);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function delete(Role $role): RedirectResponse
    {

        if (in_array($role->name, [Role::ADMIN, Role::PANITIA, Role::JAMAAH], true)) {
            return redirect()->route('roles.index')->with('error', 'Role bawaan sistem tidak dapat dihapus.');
        }

        if ($role->users()->exists()) {
            return redirect()->route('roles.index')->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh pengguna.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
