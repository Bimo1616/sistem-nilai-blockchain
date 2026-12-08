<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('transisi_semester')) {
            return;
        }

        Schema::create('transisi_semester', function (Blueprint $table) {
            $table->bigIncrements('id_transisi_semester');
            $table->unsignedBigInteger('id_kelas_periode_asal');
            $table->unsignedBigInteger('id_kelas_periode_tujuan');
            $table->unsignedInteger('jumlah_siswa')->default(0);
            $table->unsignedBigInteger('diproses_oleh');
            $table->dateTime('diproses_pada');
            $table->timestamps();

            $table->unique(
                'id_kelas_periode_asal',
                'transisi_semester_asal_unique'
            );

            $table->foreign('id_kelas_periode_asal')
                ->references('id_kelas_periode')
                ->on('kelas_periode')
                ->onUpdate('cascade');

            $table->foreign('id_kelas_periode_tujuan')
                ->references('id_kelas_periode')
                ->on('kelas_periode')
                ->onUpdate('cascade');

            $table->foreign('diproses_oleh')
                ->references('id_pengguna')
                ->on('pengguna')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transisi_semester');
    }
};
