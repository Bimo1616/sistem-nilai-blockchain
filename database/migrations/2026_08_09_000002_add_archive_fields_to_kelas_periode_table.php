<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kelas_periode', 'status_siklus')) {
            Schema::table('kelas_periode', function (Blueprint $table) {
                $table->enum('status_siklus', ['Aktif', 'Arsip'])
                    ->default('Aktif')
                    ->after('status_aktif');
            });
        }

        if (!Schema::hasColumn('kelas_periode', 'jenis_arsip')) {
            Schema::table('kelas_periode', function (Blueprint $table) {
                $table->enum('jenis_arsip', [
                    'Blockchain',
                    'Kenaikan Kelas',
                    'Kelulusan',
                ])
                    ->nullable()
                    ->after('status_siklus');
            });
        }

        if (!Schema::hasColumn('kelas_periode', 'diarsipkan_pada')) {
            Schema::table('kelas_periode', function (Blueprint $table) {
                $table->dateTime('diarsipkan_pada')
                    ->nullable()
                    ->after('jenis_arsip');
            });
        }

        $indexNames = collect(Schema::getIndexes('kelas_periode'))
            ->pluck('name')
            ->filter();

        if (!$indexNames->contains('kelas_periode_status_siklus_index')) {
            Schema::table('kelas_periode', function (Blueprint $table) {
                $table->index('status_siklus', 'kelas_periode_status_siklus_index');
            });
        }

        $this->arsipkanDataBlockchainLama();
        $this->tandaiKenaikanYangSudahFinal();
    }

    private function arsipkanDataBlockchainLama(): void
    {
        if (
            !Schema::hasTable('rekap_kelas')
            || !Schema::hasTable('arsip_blockchain_kelas')
        ) {
            return;
        }

        $kelasSelesai = DB::table('rekap_kelas as r')
            ->join(
                'arsip_blockchain_kelas as b',
                'b.id_rekap_kelas',
                '=',
                'r.id_rekap_kelas'
            )
            ->where('r.status_rekap', 'Tercatat di Blockchain')
            ->where('b.status_blockchain', 'Berhasil')
            ->select([
                'r.id_kelas_periode',
                'b.diupload_pada',
            ])
            ->get();

        foreach ($kelasSelesai as $item) {
            DB::table('kelas_periode')
                ->where('id_kelas_periode', $item->id_kelas_periode)
                ->update([
                    'status_siklus' => 'Arsip',
                    'jenis_arsip' => 'Blockchain',
                    'diarsipkan_pada' => $item->diupload_pada ?: now(),
                    'updated_at' => now(),
                ]);
        }
    }

    private function tandaiKenaikanYangSudahFinal(): void
    {
        if (
            !Schema::hasTable('kenaikan_kelas')
            || !Schema::hasColumn('kenaikan_kelas', 'status_proses')
        ) {
            return;
        }

        $kelasFinal = DB::table('kenaikan_kelas')
            ->where('status_proses', 'Difinalisasi')
            ->distinct()
            ->pluck('id_kelas_periode_asal');

        if ($kelasFinal->isEmpty()) {
            return;
        }

        DB::table('kelas_periode')
            ->whereIn('id_kelas_periode', $kelasFinal)
            ->update([
                'status_siklus' => 'Arsip',
                'jenis_arsip' => 'Kenaikan Kelas',
                'diarsipkan_pada' => DB::raw('COALESCE(diarsipkan_pada, CURRENT_TIMESTAMP)'),
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        $indexNames = collect(Schema::getIndexes('kelas_periode'))
            ->pluck('name')
            ->filter();

        if ($indexNames->contains('kelas_periode_status_siklus_index')) {
            Schema::table('kelas_periode', function (Blueprint $table) {
                $table->dropIndex('kelas_periode_status_siklus_index');
            });
        }

        $kolom = collect([
            'status_siklus',
            'jenis_arsip',
            'diarsipkan_pada',
        ])->filter(fn (string $nama) => Schema::hasColumn('kelas_periode', $nama));

        if ($kolom->isNotEmpty()) {
            Schema::table('kelas_periode', function (Blueprint $table) use ($kolom) {
                $table->dropColumn($kolom->all());
            });
        }
    }
};
