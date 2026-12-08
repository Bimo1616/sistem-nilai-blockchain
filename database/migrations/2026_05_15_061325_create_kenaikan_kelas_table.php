<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kenaikan_kelas', function (Blueprint $table) {
            $table->id('id_kenaikan_kelas');

            $table->foreignId('id_siswa')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kelas_periode_asal')
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_kelas_periode_tujuan')
                ->nullable()
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->enum('status_kenaikan', [
                'Naik Kelas',
                'Tinggal Kelas',
                'Lulus',
                'Pindah',
            ]);

            $table->text('keterangan')->nullable();

            $table->foreignId('diproses_oleh')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('diproses_pada');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kenaikan_kelas');
    }
};