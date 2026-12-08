<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_rapor_siswa', function (Blueprint $table) {
            $table->id('id_arsip_rapor');

            $table->foreignId('id_rapor_siswa')
                ->unique()
                ->constrained('rapor_siswa', 'id_rapor_siswa')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_file')->nullable();
            $table->string('path_pdf')->nullable();
            $table->string('mime_type', 100)->default('application/pdf');
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->char('hash_sha256', 64)->nullable();
            $table->unsignedInteger('versi_pdf')->default(1);

            $table->enum('status_pdf', [
                'Belum Dibuat',
                'Tersedia',
                'Gagal',
            ])->default('Belum Dibuat');

            $table->text('pesan_error')->nullable();

            $table->foreignId('digenerate_oleh')
                ->nullable()
                ->constrained('pengguna', 'id_pengguna')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('digenerate_pada')->nullable();

            // Disiapkan untuk Tahap 3: integrasi IPFS.
            $table->string('cid_ipfs')->nullable();
            $table->string('ipfs_uri')->nullable();

            $table->enum('status_ipfs', [
                'Belum Diunggah',
                'Berhasil',
                'Gagal',
            ])->default('Belum Diunggah');

            $table->dateTime('diupload_ipfs_pada')->nullable();

            $table->timestamps();

            $table->index('status_pdf');
            $table->index('status_ipfs');
            $table->unique('hash_sha256');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_rapor_siswa');
    }
};
