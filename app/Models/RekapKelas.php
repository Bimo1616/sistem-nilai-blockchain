<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapKelas extends Model
{
    protected $table = 'rekap_kelas';
    protected $primaryKey = 'id_rekap_kelas';

    protected $fillable = [
        'id_kelas_periode',
        'kode_rekap',
        'jumlah_siswa',
        'jumlah_mata_pelajaran',
        'jumlah_nilai_seharusnya',
        'jumlah_nilai_masuk',
        'status_rekap',
        'id_kurikulum',
        'diverifikasi_kurikulum_pada',
        'catatan_kurikulum',
        'id_kepala_sekolah',
        'divalidasi_kepala_sekolah_pada',
        'catatan_kepala_sekolah',
    ];

    protected $casts = [
        'diverifikasi_kurikulum_pada' => 'datetime',
        'divalidasi_kepala_sekolah_pada' => 'datetime',
    ];

    public function kelasPeriode()
    {
        return $this->belongsTo(
            KelasPeriode::class,
            'id_kelas_periode',
            'id_kelas_periode'
        );
    }

    public function kurikulum()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_kurikulum',
            'id_pengguna'
        );
    }

    public function kepalaSekolah()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_kepala_sekolah',
            'id_pengguna'
        );
    }

    public function raporSiswa()
    {
        return $this->hasMany(
            RaporSiswa::class,
            'id_rekap_kelas',
            'id_rekap_kelas'
        );
    }

    public function arsipBlockchainKelas()
    {
        return $this->hasOne(
            ArsipBlockchainKelas::class,
            'id_rekap_kelas',
            'id_rekap_kelas'
        );
    }

    public function arsipIpfsKelas()
    {
        return $this->hasOne(
            ArsipIpfsKelas::class,
            'id_rekap_kelas',
            'id_rekap_kelas'
        );
    }
}
