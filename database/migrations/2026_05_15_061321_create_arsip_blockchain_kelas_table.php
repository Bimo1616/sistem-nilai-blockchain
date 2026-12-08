<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip_blockchain_kelas', function (Blueprint $table) {
            $table->id('id_arsip_blockchain');

            $table->foreignId('id_rekap_kelas')
                ->constrained('rekap_kelas', 'id_rekap_kelas')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_wali_kelas')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('hash_arsip_nilai', 255);
            $table->string('transaction_hash', 255)->nullable();
            $table->unsignedBigInteger('block_number')->nullable();
            $table->string('alamat_smart_contract', 255)->nullable();
            $table->string('jaringan_blockchain', 100)->nullable();

            $table->enum('status_blockchain', [
                'Belum Diupload',
                'Menunggu',
                'Berhasil',
                'Gagal',
            ])->default('Belum Diupload');

            $table->text('pesan_error')->nullable();
            $table->dateTime('diupload_pada')->nullable();

            $table->timestamps();

            $table->unique('id_rekap_kelas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip_blockchain_kelas');
    }
};