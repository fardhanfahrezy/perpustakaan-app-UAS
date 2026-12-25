<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['kd_kategori' => 'K01', 'nama_kategori' => 'Pemrograman'],
            ['kd_kategori' => 'K02', 'nama_kategori' => 'Jaringan'],
        ];

        foreach ($items as $item) {
            Kategori::updateOrCreate(
                ['kd_kategori' => $item['kd_kategori']],
                ['nama_kategori' => $item['nama_kategori']],
            );
        }
    }
}
