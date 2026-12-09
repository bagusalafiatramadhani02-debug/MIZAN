<?php

namespace Database\Seeders;

use App\Models\Tempat;
use Illuminate\Database\Seeder;

class TempatSeeder extends Seeder
{
    public function run(): void
    {
        $tempats = [
            [
                'nama_tempat' => 'Masjid Ulul Azmi UNAIR (Kampus C)',
                'alamat'      => 'Jl. Dr. Ir. H. Soekarno, Mulyorejo, Surabaya',
            ],
            [
                'nama_tempat' => 'Masjid Nasional Al-Akbar Surabaya',
                'alamat'      => 'Jl. Masjid Al-Akbar Timur No. 1, Pagesangan, Jambangan, Surabaya',
            ],
            [
                'nama_tempat' => 'Masjid Nuruzzaman UNAIR (Kampus B)',
                'alamat'      => 'Jl. Airlangga No. 4-6, Gubeng, Surabaya',
            ],
            [
                'nama_tempat' => 'Masjid Al-Falah Surabaya',
                'alamat'      => 'Jl. Raya Darmo No. 137A, Wonokromo, Surabaya',
            ],
            [
                'nama_tempat' => 'Masjid Agung Sunan Ampel',
                'alamat'      => 'Jl. Petukangan I, Ampel, Semampir, Surabaya',
            ],
        ];

        foreach ($tempats as $item) {
            Tempat::firstOrCreate(
                ['nama_tempat' => $item['nama_tempat']],
                $item
            );
        }
    }
}