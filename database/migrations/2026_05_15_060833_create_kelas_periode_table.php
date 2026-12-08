<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_periode', function (Blueprint $table) {
            $table->id('id_kelas_periode');

            $table->foreignId('id_kelas')
                ->constrained('kelas', 'id_kelas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_periode_semester')
                ->constrained('periode_semester', 'id_periode_semester')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_wali_kelas')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('kode_kelas_periode', 50)->unique();
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();

            $table->unique(['id_kelas', 'id_periode_semester']);
            $table->unique(['id_wali_kelas', 'id_periode_semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_periode');
    }
};