<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Roles (RBAC)
        DB::table('roles')->insert([
            [
                'id' => 1,
                'name' => 'admin',
                'description' => 'Koordinator utama & validator kajian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'panitia',
                'description' => 'Pengelola jadwal kajian & petugas check-in',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'jamaah',
                'description' => 'Peserta umum yang mendaftar kajian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Seed Users (M1)
        DB::table('users')->insert([
            [
                'id' => 1,
                'role_id' => 1,
                'name' => 'Rama (Admin)',
                'email' => 'admin@mizan.test',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'role_id' => 2,
                'name' => 'Hamas (Panitia)',
                'email' => 'panitia@mizan.test',
                'password' => Hash::make('password123'),
                'phone' => '081234567891',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'role_id' => 3,
                'name' => 'Ghazi (Jamaah)',
                'email' => 'jamaah@mizan.test',
                'password' => Hash::make('password123'),
                'phone' => '081234567892',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Seed Tempats (M2)
        DB::table('tempats')->insert([
            [
                'id' => 1,
                'nama_tempat' => 'Masjid Ulul Azmi Kampus C UNAIR',
                'alamat' => 'Jl. Dr. Ir. H. Soekarno, Mulyorejo, Surabaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nama_tempat' => 'Masjid Al-Falah Surabaya',
                'alamat' => 'Jl. Raya Darmo No. 137A, Wonokromo, Surabaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 4. Seed Kajians (M3)
        DB::table('kajians')->insert([
            [
                'id' => 1,
                'tempat_id' => 1,
                'created_by' => 2,
                'judul' => 'Fiqih Muamalah Kontemporer untuk Mahasiswa',
                'pemateri' => 'Ustadz Ahmad Fauzi, Lc., M.A.',
                'waktu_mulai' => now()->addDays(5)->setTime(19, 30),
                'kuota_total' => 150,
                'kuota_tersedia' => 150,
                'status' => 'disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'tempat_id' => 2,
                'created_by' => 2,
                'judul' => 'Tadabbur Surah Al-Kahfi: Bekal Menghadapi Fitnah Akhir Zaman',
                'pemateri' => 'Ustadz Muhammad Ridwan, M.Pd.I.',
                'waktu_mulai' => now()->addDays(10)->setTime(8, 30),
                'kuota_total' => 200,
                'kuota_tersedia' => 200,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Reset sequence PostgreSQL agar auto-increment berikutnya tidak bentrok
        DB::statement("SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles))");
        DB::statement("SELECT setval('users_id_seq', (SELECT MAX(id) FROM users))");
        DB::statement("SELECT setval('tempats_id_seq', (SELECT MAX(id) FROM tempats))");
        DB::statement("SELECT setval('kajians_id_seq', (SELECT MAX(id) FROM kajians))");
    }
}