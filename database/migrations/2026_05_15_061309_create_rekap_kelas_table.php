<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kelas', function (Blueprint $table) {
            $table->id('id_rekap_kelas');

            $table->foreignId('id_kelas_periode')
                ->constrained('kelas_periode', 'id_kelas_periode')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('kode_rekap', 50)->unique();

            $table->integer('jumlah_siswa')->default(0);
            $table->integer('jumlah_mata_pelajaran')->default(0);
            $table->integer('jumlah_nilai_seharusnya')->default(0);
            $table->integer('jumlah_nilai_masuk')->default(0);

            $table->enum('status_rekap', [
                'Menunggu Kelengkapan Nilai',
                'Menunggu Verifikasi Kurikulum',
                'Diverifikasi Kurikulum',
                'Divalidasi Kepala Sekolah',
                'Siap Upload Blockchain',
                'Tercatat di Blockchain',
            ])->default('Menunggu Kelengkapan Nilai');

            $table->foreignId('id_kurikulum')
                ->nullable()
                ->constrained('pengguna', 'id_pengguna')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('diverifikasi_kurikulum_pada')->nullable();
            $table->text('catatan_kurikulum')->nullable();

            $table->foreignId('id_kepala_sekolah')
                ->nullable()
                ->constrained('pengguna', 'id_pengguna')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('divalidasi_kepala_sekolah_pada')->nullable();
            $table->text('catatan_kepala_sekolah')->nullable();

            $table->timestamps();

            $table->unique('id_kelas_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kelas');
    }
};