<?php

namespace Database\Seeders;

use App\Models\JenisFasilitas;
use Illuminate\Database\Seeder;

class JenisFasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisList = [
            [
                'nama_jenis' => 'PJU',
                'ikon_marker' => 'lightbulb',
                'warna_marker' => '#f59e0b',
            ],
            [
                'nama_jenis' => 'Jalan',
                'ikon_marker' => 'road',
                'warna_marker' => '#475569',
            ],
            [
                'nama_jenis' => 'Jembatan',
                'ikon_marker' => 'bridge',
                'warna_marker' => '#b45309',
            ],
            [
                'nama_jenis' => 'Lapangan Sepak Bola',
                'ikon_marker' => 'futbol',
                'warna_marker' => '#16a34a',
            ],
            [
                'nama_jenis' => 'Lapangan Voli',
                'ikon_marker' => 'volleyball',
                'warna_marker' => '#2563eb',
            ],
            [
                'nama_jenis' => 'Jaringan Pipa Air Umum',
                'ikon_marker' => 'water',
                'warna_marker' => '#0891b2',
            ],
            [
                'nama_jenis' => 'Pintu Air',
                'ikon_marker' => 'water-gate',
                'warna_marker' => '#0f766e',
            ],
            [
                'nama_jenis' => 'Sumur Bor',
                'ikon_marker' => 'droplet',
                'warna_marker' => '#059669',
            ],
        ];

        foreach ($jenisList as $jenis) {
            JenisFasilitas::updateOrCreate(
                ['nama_jenis' => $jenis['nama_jenis']],
                $jenis
            );
        }
    }
}
