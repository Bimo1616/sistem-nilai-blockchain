<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KenaikanKelas extends Model
{
    protected $table = 'kenaikan_kelas';
    protected $primaryKey = 'id_kenaikan_kelas';

    protected $fillable = [
        'id_siswa',
        'id_kelas_periode_asal',
        'id_kelas_periode_tujuan',
        'status_kenaikan',
        'status_proses',
        'keterangan',
        'diproses_oleh',
        'diproses_pada',
        'difinalisasi_oleh',
        'difinalisasi_pada',
    ];

    protected $casts = [
        'diproses_pada' => 'datetime',
        'difinalisasi_pada' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Pengguna::class, 'id_siswa', 'id_pengguna');
    }

    public function kelasPeriodeAsal()
    {
        return $this->belongsTo(KelasPeriode::class, 'id_kelas_periode_asal', 'id_kelas_periode');
    }

    public function kelasPeriodeTujuan()
    {
        return $this->belongsTo(KelasPeriode::class, 'id_kelas_periode_tujuan', 'id_kelas_periode');
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(Pengguna::class, 'diproses_oleh', 'id_pengguna');
    }

    public function difinalisasiOleh()
    {
        return $this->belongsTo(Pengguna::class, 'difinalisasi_oleh', 'id_pengguna');
    }
}