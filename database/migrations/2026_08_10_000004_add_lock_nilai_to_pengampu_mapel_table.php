<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengampu_mapel', 'status_pengiriman_nilai')) {
            Schema::table('pengampu_mapel', function (Blueprint $table) {
                $table->enum('status_pengiriman_nilai', ['Belum Diinput', 'Draft', 'Dikirim'])
                    ->default('Belum Diinput')
                    ->after('status_aktif');
            });
        }

        if (!Schema::hasColumn('pengampu_mapel', 'nilai_dikunci_pada')) {
            Schema::table('pengampu_mapel', function (Blueprint $table) {
                $table->dateTime('nilai_dikunci_pada')
                    ->nullable()
                    ->after('status_pengiriman_nilai');
            });
        }

        // Data lama yang sudah berstatus Dikirim harus langsung dianggap final.
        // Isi dikirim_pada yang kosong agar histori penguncian tetap memiliki waktu.
        if (Schema::hasColumn('nilai_mapel', 'dikirim_pada')) {
            DB::table('nilai_mapel')
                ->where('status_nilai', 'Dikirim')
                ->whereNull('dikirim_pada')
                ->update([
                    'dikirim_pada' => DB::raw('COALESCE(updated_at, created_at, NOW())'),
                ]);
        }

        $ringkasan = DB::table('nilai_mapel')
            ->selectRaw("id_pengampu_mapel, COUNT(*) AS total_baris, SUM(CASE WHEN status_nilai = 'Dikirim' THEN 1 ELSE 0 END) AS total_dikirim, MAX(dikirim_pada) AS terakhir_dikirim")
            ->groupBy('id_pengampu_mapel')
            ->get();

        foreach ($ringkasan as $item) {
            $sudahDikirim = (int) $item->total_dikirim > 0;

            DB::table('pengampu_mapel')
                ->where('id_pengampu_mapel', $item->id_pengampu_mapel)
                ->update([
                    'status_pengiriman_nilai' => $sudahDikirim ? 'Dikirim' : 'Draft',
                    'nilai_dikunci_pada' => $sudahDikirim
                        ? ($item->terakhir_dikirim ?: now())
                        : null,
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengampu_mapel', 'nilai_dikunci_pada')) {
            Schema::table('pengampu_mapel', function (Blueprint $table) {
                $table->dropColumn('nilai_dikunci_pada');
            });
        }

        if (Schema::hasColumn('pengampu_mapel', 'status_pengiriman_nilai')) {
            Schema::table('pengampu_mapel', function (Blueprint $table) {
                $table->dropColumn('status_pengiriman_nilai');
            });
        }
    }
};
