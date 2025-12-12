<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $layanans = [
            [
                'nama' => 'Servis Motor',
                'deskripsi' => 'Servis rutin motor termasuk tune-up, pembersihan, dan pengecekan komponen',
                'harga' => 75000,
                'jenis_kendaraan' => 'Motor',
            ],
            [
                'nama' => 'Servis Mobil',
                'deskripsi' => 'Servis rutin mobil termasuk tune-up, pembersihan, dan pengecekan komponen',
                'harga' => 200000,
                'jenis_kendaraan' => 'Mobil',
            ],
            [
                'nama' => 'Ganti Oli',
                'deskripsi' => 'Penggantian oli mesin dengan oli berkualitas',
                'harga' => 50000,
                'jenis_kendaraan' => 'Semua',
            ],
        ];

        foreach ($layanans as $layanan) {
            \App\Models\Layanan::create($layanan);
        }
    }
}
