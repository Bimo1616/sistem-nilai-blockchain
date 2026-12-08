<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('pengguna', 'status_akademik')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->enum('status_akademik', ['Aktif', 'Lulus', 'Pindah'])
                    ->nullable()
                    ->after('status_pengguna');
            });
        }

        $indexNames = collect(Schema::getIndexes('pengguna'))
            ->pluck('name')
            ->filter();

        if (!$indexNames->contains('pengguna_status_akademik_index')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->index('status_akademik', 'pengguna_status_akademik_index');
            });
        }

        DB::table('pengguna')
            ->where('role', 'Siswa')
            ->whereNull('status_akademik')
            ->update(['status_akademik' => 'Aktif']);

        $this->sinkronkanKelulusanLama();
    }

    private function sinkronkanKelulusanLama(): void
    {
        if (
            !Schema::hasTable('kenaikan_kelas')
            || !Schema::hasColumn('kenaikan_kelas', 'status_proses')
            || !Schema::hasTable('kelas_periode')
            || !Schema::hasTable('kelas')
            || !Schema::hasTable('periode_semester')
        ) {
            return;
        }

        $final = DB::table('kenaikan_kelas as kk')
            ->join('kelas_periode as kp', 'kp.id_kelas_periode', '=', 'kk.id_kelas_periode_asal')
            ->join('kelas as k', 'k.id_kelas', '=', 'kp.id_kelas')
            ->join('periode_semester as ps', 'ps.id_periode_semester', '=', 'kp.id_periode_semester')
            ->where('k.tingkat', '9')
            ->where('ps.semester', 'Genap')
            ->where('kk.status_proses', 'Difinalisasi')
            ->whereIn('kk.status_kenaikan', ['Lulus', 'Pindah'])
            ->select(['kk.id_siswa', 'kk.status_kenaikan'])
            ->get();

        foreach ($final as $item) {
            DB::table('pengguna')
                ->where('id_pengguna', $item->id_siswa)
                ->where('role', 'Siswa')
                ->update([
                    'status_akademik' => $item->status_kenaikan,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('pengguna', 'status_akademik')) {
            return;
        }

        $indexNames = collect(Schema::getIndexes('pengguna'))
            ->pluck('name')
            ->filter();

        if ($indexNames->contains('pengguna_status_akademik_index')) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->dropIndex('pengguna_status_akademik_index');
            });
        }

        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn('status_akademik');
        });
    }
};
