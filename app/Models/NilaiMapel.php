<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class NilaiMapel extends Model
{
    protected $table = 'nilai_mapel';
    protected $primaryKey = 'id_nilai_mapel';

    protected $fillable = [
        'id_pengampu_mapel',
        'id_siswa',
        'nilai_tugas',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'predikat',
        'deskripsi',
        'status_nilai',
        'diinput_oleh',
        'dikirim_pada',
    ];

    protected $casts = [
        'nilai_tugas' => 'decimal:2',
        'nilai_uts' => 'decimal:2',
        'nilai_uas' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'dikirim_pada' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Defense-in-depth pada level model. Walaupun ada controller lain di
        // masa depan yang keliru mencoba mengubah nilai, baris yang sudah
        // Dikirim tetap tidak dapat dimutasi melalui Eloquent.
        static::updating(function (NilaiMapel $nilai) {
            if ($nilai->getOriginal('status_nilai') === 'Dikirim') {
                throw new RuntimeException(
                    'Nilai yang sudah dikirim bersifat final dan tidak dapat diubah.'
                );
            }
        });

        static::deleting(function (NilaiMapel $nilai) {
            if ($nilai->getOriginal('status_nilai') === 'Dikirim') {
                throw new RuntimeException(
                    'Nilai yang sudah dikirim bersifat final dan tidak dapat dihapus.'
                );
            }
        });
    }

    public function pengampuMapel()
    {
        return $this->belongsTo(PengampuMapel::class, 'id_pengampu_mapel', 'id_pengampu_mapel');
    }

    public function siswa()
    {
        return $this->belongsTo(Pengguna::class, 'id_siswa', 'id_pengguna');
    }

    public function penginput()
    {
        return $this->belongsTo(Pengguna::class, 'diinput_oleh', 'id_pengguna');
    }
}
