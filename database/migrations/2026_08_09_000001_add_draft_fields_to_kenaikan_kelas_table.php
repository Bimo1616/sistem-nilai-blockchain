<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Sebagian instalasi proyek pernah menambahkan kolom-kolom ini
         * melalui SQL manual sebelum migration tercatat pada tabel migrations.
         * Karena itu migration dibuat idempotent agar `php artisan migrate`
         * tetap aman pada database lama maupun database baru.
         */
        if (!Schema::hasColumn('kenaikan_kelas', 'status_proses')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->enum('status_proses', ['Draft', 'Difinalisasi'])
                    ->default('Draft')
                    ->after('status_kenaikan');
            });
        }

        if (!Schema::hasColumn('kenaikan_kelas', 'difinalisasi_oleh')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->foreignId('difinalisasi_oleh')
                    ->nullable()
                    ->after('diproses_pada')
                    ->constrained('pengguna', 'id_pengguna')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            });
        }

        if (!Schema::hasColumn('kenaikan_kelas', 'difinalisasi_pada')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->dateTime('difinalisasi_pada')
                    ->nullable()
                    ->after('difinalisasi_oleh');
            });
        }

        $indexNames = collect(Schema::getIndexes('kenaikan_kelas'))
            ->pluck('name')
            ->filter();

        if (!$indexNames->contains('kenaikan_kelas_siswa_asal_unique')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->unique(
                    ['id_siswa', 'id_kelas_periode_asal'],
                    'kenaikan_kelas_siswa_asal_unique'
                );
            });
        }
    }

    public function down(): void
    {
        $indexNames = collect(Schema::getIndexes('kenaikan_kelas'))
            ->pluck('name')
            ->filter();

        if ($indexNames->contains('kenaikan_kelas_siswa_asal_unique')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->dropUnique('kenaikan_kelas_siswa_asal_unique');
            });
        }

        if (Schema::hasColumn('kenaikan_kelas', 'difinalisasi_oleh')) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) {
                $table->dropForeign(['difinalisasi_oleh']);
            });
        }

        $kolom = collect([
            'status_proses',
            'difinalisasi_oleh',
            'difinalisasi_pada',
        ])->filter(fn (string $nama) => Schema::hasColumn('kenaikan_kelas', $nama));

        if ($kolom->isNotEmpty()) {
            Schema::table('kenaikan_kelas', function (Blueprint $table) use ($kolom) {
                $table->dropColumn($kolom->all());
            });
        }
    }
};
