<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KelasPeriode extends Model
{
    protected $table = 'kelas_periode';
    protected $primaryKey = 'id_kelas_periode';

    protected $fillable = [
        'id_kelas',
        'id_periode_semester',
        'id_wali_kelas',
        'kode_kelas_periode',
        'status_aktif',
        'status_siklus',
        'jenis_arsip',
        'diarsipkan_pada',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'diarsipkan_pada' => 'datetime',
    ];


    public function sudahDiarsipkan(): bool
    {
        return $this->status_siklus === 'Arsip';
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function periodeSemester()
    {
        return $this->belongsTo(PeriodeSemester::class, 'id_periode_semester', 'id_periode_semester');
    }

    public function waliKelas()
    {
        return $this->belongsTo(Pengguna::class, 'id_wali_kelas', 'id_pengguna');
    }

    public function anggotaKelas()
    {
        return $this->hasMany(AnggotaKelas::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function pengampuMapel()
    {
        return $this->hasMany(PengampuMapel::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function rekapKelas()
    {
        return $this->hasOne(RekapKelas::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function raporSiswa()
    {
        return $this->hasMany(RaporSiswa::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function transisiSemesterAsal()
    {
        return $this->hasOne(
            TransisiSemester::class,
            'id_kelas_periode_asal',
            'id_kelas_periode'
        );
    }

    public function transisiSemesterTujuan()
    {
        return $this->hasMany(
            TransisiSemester::class,
            'id_kelas_periode_tujuan',
            'id_kelas_periode'
        );
    }
}