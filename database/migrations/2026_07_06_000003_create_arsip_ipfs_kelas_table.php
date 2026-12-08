<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_ipfs_kelas', function (Blueprint $table) {
            $table->id('id_arsip_ipfs');

            $table->foreignId('id_rekap_kelas')
                ->unique()
                ->constrained('rekap_kelas', 'id_rekap_kelas')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_wali_kelas')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_manifest');
            $table->longText('manifest_json');
            $table->string('cid_manifest')->nullable();
            $table->string('ipfs_uri_manifest')->nullable();
            $table->char('hash_sha256_manifest', 64)->nullable();
            $table->unsignedBigInteger('ukuran_manifest')->nullable();
            $table->unsignedInteger('jumlah_dokumen')->default(0);
            $table->string('provider_ipfs', 50)->nullable();

            $table->enum('status_ipfs', [
                'Belum Dibuat',
                'Berhasil',
                'Gagal',
            ])->default('Belum Dibuat');

            $table->text('pesan_error')->nullable();
            $table->dateTime('diupload_pada')->nullable();

            $table->timestamps();

            $table->index('status_ipfs');
            $table->unique('cid_manifest');
            $table->unique('hash_sha256_manifest');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_ipfs_kelas');
    }
};
