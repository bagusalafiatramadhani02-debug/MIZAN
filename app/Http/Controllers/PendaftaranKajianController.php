<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\PendaftaranKajian;
use App\Models\DaftarPeserta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PendaftaranKajianController extends Controller
{
    public function index(): View
    {
        $kajians = Kajian::with('tempat')
            ->where('status', 'disetujui')
            ->where('kuota_tersedia', '>', 0)
            ->orderBy('waktu_mulai')
            ->get();

        return view('pendaftaran-kajian.index', compact('kajians'));
    }

    public function create(Request $request, Kajian $kajian): View
    {
        abort_unless(
            $kajian->status === 'disetujui' && $kajian->kuota_tersedia > 0,
            403,
            'Kajian ini tidak tersedia untuk pendaftaran.'
        );

        $jumlahPeserta = 0;

        if ($request->query('jumlah_peserta') !== null) {
            $validated = $request->validate([
                'jumlah_peserta' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:' . $kajian->kuota_tersedia,
                ],
            ]);

            $jumlahPeserta = (int) $validated['jumlah_peserta'];
        }

        return view('pendaftaran-kajian.create', compact('kajian', 'jumlahPeserta'));
    }

    public function store(Request $request, Kajian $kajian): RedirectResponse
    {
        $validated = $request->validate([
            'nama_peserta' => [
                'required',
                'array',
                'min:1',
                'max:' . $kajian->kuota_tersedia,
            ],
            'nama_peserta.*' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'array'],
            'jenis_kelamin.*' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
        ], [
            'nama_peserta.max' => 'Jumlah peserta melebihi kuota yang tersedia.',
        ]);

        if (count($validated['nama_peserta']) !== count($validated['jenis_kelamin'])) {
            throw ValidationException::withMessages([
                'jenis_kelamin' => 'Data jenis kelamin harus diisi untuk setiap peserta.',
            ]);
        }

        $pendaftaran = DB::transaction(function () use ($validated, $kajian) {
            $kajianTerkunci = Kajian::query()
                ->lockForUpdate()
                ->findOrFail($kajian->id);

            if ($kajianTerkunci->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'kajian' => 'Kajian ini belum disetujui untuk pendaftaran.',
                ]);
            }

            $jumlahPeserta = count($validated['nama_peserta']);

            if ($kajianTerkunci->kuota_tersedia < $jumlahPeserta) {
                throw ValidationException::withMessages([
                    'nama_peserta' => 'Kuota tidak mencukupi. Silakan kurangi jumlah peserta.',
                ]);
            }

            $pendaftaran = PendaftaranKajian::create([
                'kode_booking' => 'REG-' . Str::upper((string) Str::ulid()),
                'kajian_id' => $kajianTerkunci->id,
                'user_id' => Auth::id(),
                'jumlah_peserta' => $jumlahPeserta,
                'status' => 'aktif',
            ]);

            foreach ($validated['nama_peserta'] as $index => $nama) {
                $pendaftaran->peserta()->create([
                    'kajian_id' => $kajianTerkunci->id,
                    'nama_peserta' => $nama,
                    'jenis_kelamin' => $validated['jenis_kelamin'][$index],
                ]);
            }

            $kajianTerkunci->kuota_tersedia -= $jumlahPeserta;
            $kajianTerkunci->save();

            return $pendaftaran;
        });

        return redirect()
            ->route('pendaftaran-kajian.show', $pendaftaran)
            ->with('success', 'Pendaftaran kajian berhasil.');
    }

    public function show(PendaftaranKajian $pendaftaranKajian): View
    {
        abort_unless(
            (int) Auth::user()->role_id !== 3
                || (int) $pendaftaranKajian->user_id === (int) Auth::id(),
            403
        );
        $pendaftaranKajian->load(['kajian.tempat', 'peserta.checkin']);
        return view('pendaftaran-kajian.show', compact('pendaftaranKajian'));
    }

    public function tiket(): View
    {
        $pendaftarans = PendaftaranKajian::with('kajian.tempat')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pendaftaran-kajian.tiket', compact('pendaftarans'));
    }

    public function adminIndex(): View
    {
        $pendaftarans = PendaftaranKajian::with([
            'kajian.tempat',
            'user',
            'peserta',
        ])->latest()->get();

        return view('pendaftaran-kajian.admin-index', compact('pendaftarans'));
    }


    public function checkIn(DaftarPeserta $peserta): RedirectResponse
    {
        if ($peserta->checkin()->exists()) {
            return back()->with('error', 'Peserta sudah check-in.');
        }

        DB::transaction(function () use ($peserta): void {
            $peserta->checkin()->create([
                'petugas_id' => Auth::id(),
            ]);

            $peserta->update([
                'is_hadir' => true,
            ]);
        });

        return back()->with('success', 'Check-in peserta berhasil.');
    }
}
