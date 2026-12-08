<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('arsip_blockchain_kelas', function (Blueprint $table) {
            if (!Schema::hasColumn('arsip_blockchain_kelas', 'cid_manifest')) {
                $table->string('cid_manifest', 255)->nullable()->after('hash_arsip_nilai');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'ipfs_uri_manifest')) {
                $table->string('ipfs_uri_manifest', 255)->nullable()->after('cid_manifest');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'hash_manifest')) {
                $table->string('hash_manifest', 255)->nullable()->after('ipfs_uri_manifest');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'wallet_address')) {
                $table->string('wallet_address', 255)->nullable()->after('alamat_smart_contract');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'chain_id')) {
                $table->unsignedBigInteger('chain_id')->nullable()->after('jaringan_blockchain');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'explorer_url')) {
                $table->string('explorer_url', 255)->nullable()->after('chain_id');
            }

            if (!Schema::hasColumn('arsip_blockchain_kelas', 'gas_used')) {
                $table->string('gas_used', 100)->nullable()->after('explorer_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('arsip_blockchain_kelas', function (Blueprint $table) {
            $columns = [
                'cid_manifest',
                'ipfs_uri_manifest',
                'hash_manifest',
                'wallet_address',
                'chain_id',
                'explorer_url',
                'gas_used',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('arsip_blockchain_kelas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
