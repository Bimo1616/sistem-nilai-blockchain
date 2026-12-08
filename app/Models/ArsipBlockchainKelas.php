<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipBlockchainKelas extends Model
{
    protected $table = 'arsip_blockchain_kelas';
    protected $primaryKey = 'id_arsip_blockchain';

    protected $fillable = [
        'id_rekap_kelas',
        'id_wali_kelas',
        'hash_arsip_nilai',
        'cid_manifest',
        'ipfs_uri_manifest',
        'gateway_url_manifest',
        'hash_manifest',
        'transaction_hash',
        'block_number',
        'alamat_smart_contract',
        'wallet_address',
        'jaringan_blockchain',
        'chain_id',
        'explorer_url',
        'gas_used',
        'status_blockchain',
        'pesan_error',
        'diupload_pada',
    ];

    protected $casts = [
        'diupload_pada' => 'datetime',
        'block_number' => 'integer',
        'chain_id' => 'integer',
    ];

    public function rekapKelas()
    {
        return $this->belongsTo(RekapKelas::class, 'id_rekap_kelas', 'id_rekap_kelas');
    }

    public function waliKelas()
    {
        return $this->belongsTo(Pengguna::class, 'id_wali_kelas', 'id_pengguna');
    }
}