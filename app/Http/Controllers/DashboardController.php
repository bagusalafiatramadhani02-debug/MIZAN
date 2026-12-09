<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role_id == 1) {
            return view('dashboard.admin', [
                'totalUsers'      => DB::table('users')->count(),
                'kajianPending'   => DB::table('kajians')->where('status', 'pending')->count(),
                'kajianDisetujui' => DB::table('kajians')->where('status', 'disetujui')->count(),
                'kajianDitolak'   => DB::table('kajians')->where('status', 'ditolak')->count(),
            ]);
        }

        if ($user->role_id == 2) {
            return view('dashboard.panitia', [
                'totalTempat'   => DB::table('tempats')->count(),
                'totalKajian'   => DB::table('kajians')->count(),
                'kajianPending' => DB::table('kajians')
                    ->where('status', 'pending')
                    ->where('created_by', $user->id)->count(),
                'totalPeserta'  => DB::table('daftar_pesertas')->count(),
            ]);
        }

        return view('dashboard.jamaah', [
            'kajianTersedia' => DB::table('kajians')->where('status', 'disetujui')->count(),
            'tiketAktif'     => DB::table('pendaftaran_kajians')
                ->where('user_id', $user->id)
                ->where('status', 'aktif')
                ->count(),
        ]);
    }
}
