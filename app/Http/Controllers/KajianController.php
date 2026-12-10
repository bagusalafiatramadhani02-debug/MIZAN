<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\RiwayatPembatalanKajian;
use App\Models\Tempat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;

class KajianController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Kajian::with(['tempat', 'creator'])->latest('waktu_mulai');

        if ((int) $user->role_id === 2) {

            $query->where('created_by', $user->id);
        } elseif ((int) $user->role_id !== 1) {

            $query->where('status', 'disetujui');
        }


        if (in_array((int) $user->role_id, [1, 2], true) && $request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kajian = $query->get();

        return view('kajian.index', compact('kajian'));
    }

        public function create(): View
    {
        $tempats = Tempat::orderBy('nama_tempat')->get();

        return view('kajian.create', compact('tempats'));
    }

    public function store(Request $request): RedirectResponse
    {
         $validated = $request->validate([
            'tempat_id'   => ['required', 'exists:tempats,id'],
            'judul'       => ['required', 'string', 'max:200'],
            'pemateri'    => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date', 'after:now'],
            'kuota_total' => ['required', 'integer', 'min:1'],
        ], [
            'waktu_mulai.after' => 'Waktu kajian harus diisi setelah waktu sekarang.',
        ]);

        $tanggal = Carbon::parse($validated['waktu_mulai'])->toDateString();

        $bentrok = Kajian::where('tempat_id', $validated['tempat_id'])
            ->whereDate('waktu_mulai', $tanggal)
            ->whereIn('status', ['pending', 'disetujui'])
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors([
                    'waktu_mulai' => 'Sudah ada kajian di tempat tersebut pada tanggal yang sama.',
                ]);
        }

        Kajian::create([
            'tempat_id'      => $validated['tempat_id'],
            'created_by'     => $request->user()->id,
            'judul'          => $validated['judul'],
            'pemateri'       => $validated['pemateri'],
            'waktu_mulai'    => $validated['waktu_mulai'],
            'kuota_total'    => $validated['kuota_total'],
            'kuota_tersedia' => $validated['kuota_total'],
            'status'         => 'pending',
        ]);

        return redirect()->route('kajian.index')->with('success', 'Kajian berhasil dibuat dan menunggu validasi Admin.');
    }

        public function show(Request $request, Kajian $kajian): View
    {
        $user = $request->user();

        if ((int) $user->role_id === 2 && (int) $kajian->created_by !== (int) $user->id) {
            abort(403, 'Anda hanya dapat melihat detail kajian yang Anda buat sendiri.');
        }

        if ((int) $user->role_id === 3 && $kajian->status !== 'disetujui') {
            abort(403, 'Kajian ini belum tersedia.');
        }

        $kajian->load([
            'tempat',
            'creator',
            'validasis.validator',
            'riwayatPembatalans.pelaku',
        ]);

        return view('kajian.detail', compact('kajian'));
    }

        public function edit(Kajian $kajian): View|RedirectResponse
    {
        if (! in_array($kajian->status, ['pending', 'ditolak'], true)) {
            return redirect()->route('kajian.index')->with('error', 'Kajian yang sudah disetujui atau dibatalkan tidak dapat diedit.');
        }

        $tempats = Tempat::orderBy('nama_tempat')->get();

        return view('kajian.edit', compact('kajian', 'tempats'));
    }

    public function update(Request $request, Kajian $kajian): RedirectResponse
    {
        if (! in_array($kajian->status, ['pending', 'ditolak'], true)) {
            return redirect()->route('kajian.index')->with('error', 'Kajian yang sudah disetujui atau dibatalkan tidak dapat diedit.');
        }

        $validated = $request->validate([
            'tempat_id'   => ['required', 'exists:tempats,id'],
            'judul'       => ['required', 'string', 'max:200'],
            'pemateri'    => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date', 'after:now'],
            'kuota_total' => ['required', 'integer', 'min:1'],
        ]);

        $tanggal = Carbon::parse($validated['waktu_mulai'])->toDateString();

        $bentrok = Kajian::where('tempat_id', $validated['tempat_id'])
            ->whereDate('waktu_mulai', $tanggal)
            ->whereIn('status', ['pending', 'disetujui'])
            ->where('id', '!=', $kajian->id)
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors([
                    'waktu_mulai' => 'Sudah ada kajian lain di tempat tersebut pada tanggal yang sama.',
                ]);
        }

        $kajian->update([
            'tempat_id'      => $validated['tempat_id'],
            'judul'          => $validated['judul'],
            'pemateri'       => $validated['pemateri'],
            'waktu_mulai'    => $validated['waktu_mulai'],
            'kuota_total'    => $validated['kuota_total'],
            'kuota_tersedia' => $validated['kuota_total'],
            'status'         => 'pending',
        ]);

        return redirect()->route('kajian.index')->with('success', 'Kajian berhasil diperbarui dan diajukan ulang untuk validasi.');
    }

        public function batalForm(Kajian $kajian): View|RedirectResponse
    {
        if (! in_array($kajian->status, ['pending', 'disetujui'], true)) {
            return redirect()->route('kajian.index')->with('error', 'Kajian ini tidak dapat dibatalkan.');
        }

        return view('kajian.batal', compact('kajian'));
    }

        public function batal(Request $request, Kajian $kajian): RedirectResponse
    {
        if (! in_array($kajian->status, ['pending', 'disetujui'], true)) {
            return redirect()->route('kajian.index')->with('error', 'Kajian ini tidak dapat dibatalkan.');
        }

        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min'      => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($request, $kajian, $validated) {
            RiwayatPembatalanKajian::create([
                'kajian_id'       => $kajian->id,
                'dibatalkan_oleh' => $request->user()->id,
                'alasan'          => $validated['alasan'],
                'waktu_batal'     => now(),
            ]);

            $kajian->update(['status' => 'dibatalkan']);

            DB::table('pendaftaran_kajians')
                ->where('kajian_id', $kajian->id)
                ->where('status', 'aktif')
                ->update([
                    'status'     => 'dibatalkan',
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('kajian.index')->with('success', 'Kajian berhasil dibatalkan.');
    }
}
