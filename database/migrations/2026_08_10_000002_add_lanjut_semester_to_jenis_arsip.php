<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kelas_periode', 'jenis_arsip')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement(<<<'SQL'
                ALTER TABLE `kelas_periode`
                MODIFY `jenis_arsip`
                ENUM('Blockchain','Kenaikan Kelas','Lanjut Semester','Kelulusan')
                NULL
            SQL);
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('kelas_periode', 'jenis_arsip')) {
            return;
        }

        if (DB::getDriverName() === 'mysql') {
            DB::table('kelas_periode')
                ->where('jenis_arsip', 'Lanjut Semester')
                ->update(['jenis_arsip' => 'Blockchain']);

            DB::statement(<<<'SQL'
                ALTER TABLE `kelas_periode`
                MODIFY `jenis_arsip`
                ENUM('Blockchain','Kenaikan Kelas','Kelulusan')
                NULL
            SQL);
        }
    }
};
