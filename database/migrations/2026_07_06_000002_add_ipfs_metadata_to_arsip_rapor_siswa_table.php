<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsip_rapor_siswa', function (Blueprint $table) {
            $table->string('provider_ipfs', 50)
                ->nullable()
                ->after('status_ipfs');

            $table->unsignedBigInteger('ukuran_ipfs')
                ->nullable()
                ->after('provider_ipfs');

            $table->boolean('ipfs_duplicate')
                ->default(false)
                ->after('ukuran_ipfs');

            $table->text('pesan_error_ipfs')
                ->nullable()
                ->after('ipfs_duplicate');

            $table->foreignId('diupload_ipfs_oleh')
                ->nullable()
                ->after('pesan_error_ipfs')
                ->constrained('pengguna', 'id_pengguna')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('arsip_rapor_siswa', function (Blueprint $table) {
            $table->dropForeign([
                'diupload_ipfs_oleh',
            ]);

            $table->dropColumn([
                'provider_ipfs',
                'ukuran_ipfs',
                'ipfs_duplicate',
                'pesan_error_ipfs',
                'diupload_ipfs_oleh',
            ]);
        });
    }
};
