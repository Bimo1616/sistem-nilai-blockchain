<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_kelas', function (Blueprint $table) {
            $table->id('id_anggota_kelas');

            $table->foreignId('id_kelas_periode')
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_siswa')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('status_anggota', ['Aktif', 'Pindah', 'Keluar'])->default('Aktif');

            $table->timestamps();

            $table->unique(['id_kelas_periode', 'id_siswa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_kelas');
    }
};