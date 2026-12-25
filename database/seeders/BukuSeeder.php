<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'kd_buku' => 'BK01',
                'judul_buku' => 'Pemrograman Web dengan Laravel',
                'tahun_terbit' => 2025,
                'kd_kategori' => 'K01',
            ],
            [
                'kd_buku' => 'BK02',
                'judul_buku' => 'Algoritma dan Struktur Data',
                'tahun_terbit' => 2024,
                'kd_kategori' => 'K01',
            ],
            [
                'kd_buku' => 'BK03',
                'judul_buku' => 'Administrasi Jaringan Komputer',
                'tahun_terbit' => 2024,
                'kd_kategori' => 'K02',
            ],
            [
                'kd_buku' => 'BK04',
                'judul_buku' => 'Keamanan Jaringan Modern',
                'tahun_terbit' => 2025,
                'kd_kategori' => 'K02',
            ],
        ];

        foreach ($items as $item) {
            Buku::updateOrCreate(
                ['kd_buku' => $item['kd_buku']],
                [
                    'judul_buku' => $item['judul_buku'],
                    'tahun_terbit' => $item['tahun_terbit'],
                    'kd_kategori' => $item['kd_kategori'],
                ],
            );
        }
    }
}
