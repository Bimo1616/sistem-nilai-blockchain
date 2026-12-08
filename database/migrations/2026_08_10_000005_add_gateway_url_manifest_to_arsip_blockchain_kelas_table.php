<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('arsip_blockchain_kelas')) {
            return;
        }

        Schema::table('arsip_blockchain_kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('arsip_blockchain_kelas', 'gateway_url_manifest')) {
                $table->text('gateway_url_manifest')->nullable()->after('ipfs_uri_manifest');
            }
        });
    }

    public function down(): void
    {
        if (
            Schema::hasTable('arsip_blockchain_kelas')
            && Schema::hasColumn('arsip_blockchain_kelas', 'gateway_url_manifest')
        ) {
            Schema::table('arsip_blockchain_kelas', function (Blueprint $table) {
                $table->dropColumn('gateway_url_manifest');
            });
        }
    }
};
