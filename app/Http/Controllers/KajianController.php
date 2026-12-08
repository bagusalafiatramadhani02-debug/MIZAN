<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KajianController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Kajian::with(['tempat', 'creator'])->latest('waktu_mulai');

        if ((int) $user->role_id === 2) {
            // Panitia hanya bisa melihat kajian yang dia buat sendiri
            $query->where('created_by', $user->id);
        } elseif ((int) $user->role_id !== 1) {
            // Jamaah hanya melihat yang disetujui
            $query->where('status', 'disetujui');
        }

        // Filter status untuk Admin (role 1) & Panitia (role 2)
        if (in_array((int) $user->role_id, [1, 2], true) && $request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kajian = $query->get();

        return view('kajian.index', compact('kajian'));
    }

    public function create()
    {
        // Langkah berikutnya (T3)
    }

    public function store(Request $request)
    {
        // Langkah berikutnya (T3)
    }

    public function show(Kajian $kajian)
    {
        // Langkah berikutnya (M3/T4)
    }

    public function edit(Kajian $kajian)
    {
        // Langkah berikutnya (T3)
    }

    public function update(Request $request, Kajian $kajian)
    {
        // Langkah berikutnya (T3)
    }
}
