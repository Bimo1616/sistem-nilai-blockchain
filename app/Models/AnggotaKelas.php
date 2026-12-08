<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaKelas extends Model
{
    protected $table = 'anggota_kelas';
    protected $primaryKey = 'id_anggota_kelas';

    protected $fillable = [
        'id_kelas_periode',
        'id_siswa',
        'status_anggota',
    ];

    public function kelasPeriode()
    {
        return $this->belongsTo(KelasPeriode::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function siswa()
    {
        return $this->belongsTo(Pengguna::class, 'id_siswa', 'id_pengguna');
    }
}