<?php

namespace Database\Seeders;

use App\Models\Tempat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KajianSeeder extends Seeder
{
    public function run(): void
    {
        $tempatIds = Tempat::pluck('id')->toArray();
        $pembuatIds = User::whereIn('role_id', [1, 2])->pluck('id')->toArray();

        $defaultTempat = !empty($tempatIds) ? $tempatIds : [1];
        $defaultUser = !empty($pembuatIds) ? $pembuatIds[0] : 1;
        $now = Carbon::now();

        $kajians = [
            [
                'tempat_id'      => $defaultTempat[0 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Tadabbur Surah Al-Kahfi: Penjaga dari Fitnah Akhir Zaman',
                'pemateri'       => 'Ustadz Dr. Ahmad Zainuddin, Lc., M.A.',
                'waktu_mulai'    => $now->copy()->addDays(2)->setTime(18, 30, 0)->toDateTimeString(),
                'kuota_total'    => 150,
                'kuota_tersedia' => 150,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[1 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Fiqih Muamalah Kontemporer: Transaksi Digital & Paylater',
                'pemateri'       => 'Ustadz Muhammad Yusuf, S.E.I., M.E.',
                'waktu_mulai'    => $now->copy()->addDays(4)->setTime(9, 0, 0)->toDateTimeString(),
                'kuota_total'    => 120,
                'kuota_tersedia' => 120,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[0 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Adab Penuntut Ilmu dalam Kitab Ta\'lim Muta\'allim',
                'pemateri'       => 'Ustadz Hasan Al-Banna, Lc.',
                'waktu_mulai'    => $now->copy()->addDays(5)->setTime(16, 0, 0)->toDateTimeString(),
                'kuota_total'    => 200,
                'kuota_tersedia' => 200,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[1 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Sirah Nabawiyah: Strategi Hijrah dan Membangun Masyarakat Madani',
                'pemateri'       => 'Ustadz Fauzan Adzima, M.Pd.I.',
                'waktu_mulai'    => $now->copy()->addDays(7)->setTime(19, 30, 0)->toDateTimeString(),
                'kuota_total'    => 180,
                'kuota_tersedia' => 180,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[0 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Tazkiyatun Nafs: Mengobati Penyakit Hati di Era Media Sosial',
                'pemateri'       => 'Ustadz Salman Al-Farisi, Lc.',
                'waktu_mulai'    => $now->copy()->addDays(9)->setTime(18, 30, 0)->toDateTimeString(),
                'kuota_total'    => 100,
                'kuota_tersedia' => 100,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[1 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Kajian Pra-Nikah: Membangun Fondasi Keluarga Sakinah',
                'pemateri'       => 'Ustadz Ridwan Kamiluddin, M.Ag.',
                'waktu_mulai'    => $now->copy()->addDays(11)->setTime(8, 30, 0)->toDateTimeString(),
                'kuota_total'    => 80,
                'kuota_tersedia' => 80,
                'status'         => 'disetujui',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[0 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Bedah Buku Riyadhus Shalihin: Bab Sabar dan Istiqamah',
                'pemateri'       => 'Ustadz Abdul Hakim, Lc., M.H.I.',
                'waktu_mulai'    => $now->copy()->addDays(13)->setTime(19, 30, 0)->toDateTimeString(),
                'kuota_total'    => 140,
                'kuota_tersedia' => 140,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[1 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Fiqih Shalat Berjamaah & Koreksi Kesalahan Umum di Masjid',
                'pemateri'       => 'Ustadz Ibrahim Malik, Lc.',
                'waktu_mulai'    => $now->copy()->addDays(15)->setTime(18, 30, 0)->toDateTimeString(),
                'kuota_total'    => 160,
                'kuota_tersedia' => 160,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[0 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Manajemen Keuangan Keluarga & Perencanaan Zakat Maal',
                'pemateri'       => 'Ustadz Hendra Wijaya, S.E., M.M.',
                'waktu_mulai'    => $now->copy()->addDays(18)->setTime(9, 30, 0)->toDateTimeString(),
                'kuota_total'    => 90,
                'kuota_tersedia' => 90,
                'status'         => 'pending',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'tempat_id'      => $defaultTempat[1 % count($defaultTempat)],
                'created_by'     => $defaultUser,
                'judul'          => 'Kajian Khusus Muslimah: Meneladani Kemuliaan Shahabiyah',
                'pemateri'       => 'Ustadzah Fatimah Az-Zahra, Lc.',
                'waktu_mulai'    => $now->copy()->addDays(20)->setTime(13, 0, 0)->toDateTimeString(),
                'kuota_total'    => 110,
                'kuota_tersedia' => 110,
                'status'         => 'ditolak',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];

        DB::table('kajians')->insert($kajians);
    }
}