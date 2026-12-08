<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengampu_mapel', function (Blueprint $table) {
            $table->id('id_pengampu_mapel');

            $table->string('kode_kelas_mapel', 50)->unique();

            $table->foreignId('id_kelas_periode')
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_mata_pelajaran')
                ->constrained('mata_pelajaran', 'id_mata_pelajaran')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_guru')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('ditetapkan_oleh')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('ditetapkan_pada');
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();

            $table->unique(['id_kelas_periode', 'id_mata_pelajaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengampu_mapel');
    }
};