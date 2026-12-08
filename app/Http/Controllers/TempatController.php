<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Tempat;

class TempatController extends Controller
{
    public function index(): View
    {
        $tempats = Tempat::orderBy('nama_tempat')->get();

        return view('tempats.index', compact('tempats'));
    }

    public function create(): View
    {
        return view('tempats.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string'],
        ]);

        Tempat::create($validated);

        return redirect()->route('tempats.index')->with('success', 'Tempat berhasil ditambahkan.');
    }

    public function edit(Tempat $tempat): View
    {
        return view('tempats.edit', compact('tempat'));
    }

    public function update(Request $request, Tempat $tempat): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tempat' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string'],
        ]);

        $tempat->update($validated);

        return redirect()->route('tempats.index')->with('success', 'Tempat berhasil diperbarui.');
    }

    public function destroy(Tempat $tempat): RedirectResponse
    {
        $tempat->delete();

        return redirect()->route('tempats.index')->with('success', 'Tempat berhasil dihapus.');
    }
}
