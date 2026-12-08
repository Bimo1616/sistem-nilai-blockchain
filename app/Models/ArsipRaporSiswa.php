<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArsipRaporSiswa extends Model
{
    protected $table = 'arsip_rapor_siswa';
    protected $primaryKey = 'id_arsip_rapor';

    protected $fillable = [
        'id_rapor_siswa',
        'nama_file',
        'path_pdf',
        'mime_type',
        'ukuran_file',
        'hash_sha256',
        'versi_pdf',
        'status_pdf',
        'pesan_error',
        'digenerate_oleh',
        'digenerate_pada',
        'cid_ipfs',
        'ipfs_uri',
        'status_ipfs',
        'provider_ipfs',
        'ukuran_ipfs',
        'ipfs_duplicate',
        'pesan_error_ipfs',
        'diupload_ipfs_oleh',
        'diupload_ipfs_pada',
    ];

    protected $casts = [
        'ukuran_file' => 'integer',
        'versi_pdf' => 'integer',
        'digenerate_pada' => 'datetime',
        'ukuran_ipfs' => 'integer',
        'ipfs_duplicate' => 'boolean',
        'diupload_ipfs_pada' => 'datetime',
    ];

    public function raporSiswa()
    {
        return $this->belongsTo(
            RaporSiswa::class,
            'id_rapor_siswa',
            'id_rapor_siswa'
        );
    }

    public function generator()
    {
        return $this->belongsTo(
            Pengguna::class,
            'digenerate_oleh',
            'id_pengguna'
        );
    }

    public function uploaderIpfs()
    {
        return $this->belongsTo(
            Pengguna::class,
            'diupload_ipfs_oleh',
            'id_pengguna'
        );
    }
}
