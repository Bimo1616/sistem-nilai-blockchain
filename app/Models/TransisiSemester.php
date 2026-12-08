<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransisiSemester extends Model
{
    protected $table = 'transisi_semester';
    protected $primaryKey = 'id_transisi_semester';

    protected $fillable = [
        'id_kelas_periode_asal',
        'id_kelas_periode_tujuan',
        'jumlah_siswa',
        'diproses_oleh',
        'diproses_pada',
    ];

    protected $casts = [
        'diproses_pada' => 'datetime',
    ];

    public function kelasPeriodeAsal()
    {
        return $this->belongsTo(
            KelasPeriode::class,
            'id_kelas_periode_asal',
            'id_kelas_periode'
        );
    }

    public function kelasPeriodeTujuan()
    {
        return $this->belongsTo(
            KelasPeriode::class,
            'id_kelas_periode_tujuan',
            'id_kelas_periode'
        );
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(
            Pengguna::class,
            'diproses_oleh',
            'id_pengguna'
        );
    }
}
