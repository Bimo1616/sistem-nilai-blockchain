<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RaporSiswa extends Model
{
    protected $table = 'rapor_siswa';
    protected $primaryKey = 'id_rapor_siswa';

    protected $fillable = [
        'id_rekap_kelas',
        'id_kelas_periode',
        'id_siswa',
        'total_nilai',
        'rata_rata',
        'jumlah_mata_pelajaran',
        'peringkat',
        'status_rapor',
        'dibuat_pada',
    ];

    protected $casts = [
        'total_nilai' => 'decimal:2',
        'rata_rata' => 'decimal:2',
        'dibuat_pada' => 'datetime',
    ];

    public function rekapKelas()
    {
        return $this->belongsTo(
            RekapKelas::class,
            'id_rekap_kelas',
            'id_rekap_kelas'
        );
    }

    public function kelasPeriode()
    {
        return $this->belongsTo(
            KelasPeriode::class,
            'id_kelas_periode',
            'id_kelas_periode'
        );
    }

    public function siswa()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_siswa',
            'id_pengguna'
        );
    }

    public function arsipRaporSiswa()
    {
        return $this->hasOne(
            ArsipRaporSiswa::class,
            'id_rapor_siswa',
            'id_rapor_siswa'
        );
    }
}
