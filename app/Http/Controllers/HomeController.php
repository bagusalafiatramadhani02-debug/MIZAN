<?php

namespace App\Http\Controllers;

use App\Models\Kajian;
use App\Models\Tempat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $query = Kajian::with('tempat')
            ->where('status', 'disetujui')
            ->orderBy('waktu_mulai');

        if ($request->filled('q')) {
            $keyword = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'ilike', $keyword)
                  ->orWhere('pemateri', 'ilike', $keyword);
            });
        }

        if ($request->filled('tempat_id')) {
            $query->where('tempat_id', $request->tempat_id);
        }

        $kajians = $query->get();
        $tempats = Tempat::orderBy('nama_tempat')->get();

        return view('guest.home', compact('kajians', 'tempats'));
    }
}
