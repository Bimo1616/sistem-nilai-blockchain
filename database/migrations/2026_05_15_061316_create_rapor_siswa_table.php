<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapor_siswa', function (Blueprint $table) {
            $table->id('id_rapor_siswa');

            $table->foreignId('id_rekap_kelas')
                ->constrained('rekap_kelas', 'id_rekap_kelas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kelas_periode')
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_siswa')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->decimal('total_nilai', 8, 2)->default(0.00);
            $table->decimal('rata_rata', 5, 2)->default(0.00);
            $table->integer('jumlah_mata_pelajaran')->default(0);
            $table->integer('peringkat')->nullable();

            $table->enum('status_rapor', [
                'Final',
                'Tercatat di Blockchain',
            ])->default('Final');

            $table->dateTime('dibuat_pada');

            $table->timestamps();

            $table->unique(['id_rekap_kelas', 'id_siswa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapor_siswa');
    }
};