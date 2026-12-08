<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\ValidasiKajian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ValidasiKajianController extends Controller
{
    public function index(): View
    {
        $kajianPending = Kajian::with(['tempat', 'creator'])
            ->where('status', 'pending')
            ->orderBy('waktu_mulai')
            ->get();

        $riwayatValidasi = ValidasiKajian::with(['kajian.tempat', 'validator'])
            ->latest()
            ->get();

        return view('validasi.index', compact('kajianPending', 'riwayatValidasi'));
    }

    public function store(Request $request, Kajian $kajian): RedirectResponse
    {
        if ($kajian->status !== 'pending') {
            return redirect()->route('validasi.index')->with('error', 'Kajian ini sudah divalidasi sebelumnya.');
        }

        $validated = $request->validate([
            'status_keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan'          => ['nullable', 'string', 'max:1000', 'required_if:status_keputusan,ditolak'],
        ], [
            'catatan.required_if' => 'Catatan wajib diisi jika kajian ditolak.',
        ]);

        DB::transaction(function () use ($request, $kajian, $validated) {
            ValidasiKajian::create([
                'kajian_id'        => $kajian->id,
                'validator_id'     => $request->user()->id,
                'status_keputusan' => $validated['status_keputusan'],
                'catatan'          => $validated['catatan'] ?? null,
            ]);

            $kajian->update([
                'status' => $validated['status_keputusan'],
            ]);
        });

        $pesan = $validated['status_keputusan'] === 'disetujui'
            ? 'Kajian berhasil disetujui.'
            : 'Kajian telah ditolak beserta catatan untuk panitia.';

        return redirect()->route('validasi.index')->with('success', $pesan);
    }
}
