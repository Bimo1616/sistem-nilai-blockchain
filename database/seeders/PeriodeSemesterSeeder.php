<?php

namespace Database\Seeders;

use App\Models\PeriodeSemester;
use Illuminate\Database\Seeder;

class PeriodeSemesterSeeder extends Seeder
{
    public function run(): void
    {
        PeriodeSemester::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 'Ganjil',
            'tanggal_mulai' => '2025-07-14',
            'tanggal_selesai' => '2025-12-20',
            'status_aktif' => true,
        ]);

        PeriodeSemester::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 'Genap',
            'tanggal_mulai' => '2026-01-05',
            'tanggal_selesai' => '2026-06-20',
            'status_aktif' => false,
        ]);
    }
}