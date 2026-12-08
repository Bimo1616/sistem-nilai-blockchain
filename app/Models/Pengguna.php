<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'role',
        'nis',
        'nip',
        'jenis_kelamin',
        'no_hp',
        'alamat',
        'foto',
        'status_pengguna',
        'status_akademik',
        'wajib_ganti_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'wajib_ganti_password' => 'boolean',
    ];

    public function kelasPeriodeSebagaiWali()
    {
        return $this->hasMany(KelasPeriode::class, 'id_wali_kelas', 'id_pengguna');
    }

    public function anggotaKelas()
    {
        return $this->hasMany(AnggotaKelas::class, 'id_siswa', 'id_pengguna');
    }

    public function pengampuMapel()
    {
        return $this->hasMany(PengampuMapel::class, 'id_guru', 'id_pengguna');
    }

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiMapel::class, 'id_siswa', 'id_pengguna');
    }

    public function nilaiDiinput()
    {
        return $this->hasMany(NilaiMapel::class, 'diinput_oleh', 'id_pengguna');
    }

    public function raporSiswa()
    {
        return $this->hasMany(RaporSiswa::class, 'id_siswa', 'id_pengguna');
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_pengguna', 'id_pengguna');
    }
}