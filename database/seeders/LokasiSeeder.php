<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi; 

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasi = [
            [
                'nama_lokasi' => 'Stadion Utama',
            ],
            [
                'nama_lokasi' => 'Galeri Seni Kota',
            ],
            [
                'nama_lokasi' => 'Taman Kota',
            ],
        ];

        // Simpan data ke database menggunakan model Lokasi
        foreach ($lokasi as $data) {
            Lokasi::create($data);
        }
    }
}