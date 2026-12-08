<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mapel = [
            ['kode_mapel' => 'PAI', 'nama_mata_pelajaran' => 'Pendidikan Agama Islam dan Budi Pekerti'],
            ['kode_mapel' => 'PPKN', 'nama_mata_pelajaran' => 'Pendidikan Pancasila dan Kewarganegaraan'],
            ['kode_mapel' => 'BIN', 'nama_mata_pelajaran' => 'Bahasa Indonesia'],
            ['kode_mapel' => 'MTK', 'nama_mata_pelajaran' => 'Matematika'],
            ['kode_mapel' => 'IPA', 'nama_mata_pelajaran' => 'Ilmu Pengetahuan Alam'],
            ['kode_mapel' => 'IPS', 'nama_mata_pelajaran' => 'Ilmu Pengetahuan Sosial'],
            ['kode_mapel' => 'BIG', 'nama_mata_pelajaran' => 'Bahasa Inggris'],
            ['kode_mapel' => 'SBK', 'nama_mata_pelajaran' => 'Seni Budaya'],
            ['kode_mapel' => 'PJOK', 'nama_mata_pelajaran' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['kode_mapel' => 'PRA', 'nama_mata_pelajaran' => 'Prakarya'],
        ];

        foreach ($mapel as $item) {
            MataPelajaran::create([
                'kode_mapel' => $item['kode_mapel'],
                'nama_mata_pelajaran' => $item['nama_mata_pelajaran'],
                'kelompok_mapel' => 'Umum',
                'kkm' => 75.00,
                'status_aktif' => true,
            ]);
        }
    }
}