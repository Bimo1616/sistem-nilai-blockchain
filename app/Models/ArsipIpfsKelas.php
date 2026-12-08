<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipIpfsKelas extends Model
{
    protected $table = 'arsip_ipfs_kelas';
    protected $primaryKey = 'id_arsip_ipfs';

    protected $fillable = [
        'id_rekap_kelas',
        'id_wali_kelas',
        'nama_manifest',
        'manifest_json',
        'cid_manifest',
        'ipfs_uri_manifest',
        'hash_sha256_manifest',
        'ukuran_manifest',
        'jumlah_dokumen',
        'provider_ipfs',
        'status_ipfs',
        'pesan_error',
        'diupload_pada',
    ];

    protected $casts = [
        'ukuran_manifest' => 'integer',
        'jumlah_dokumen' => 'integer',
        'diupload_pada' => 'datetime',
    ];

    public function rekapKelas()
    {
        return $this->belongsTo(
            RekapKelas::class,
            'id_rekap_kelas',
            'id_rekap_kelas'
        );
    }

    public function uploader()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_wali_kelas',
            'id_pengguna'
        );
    }
}
