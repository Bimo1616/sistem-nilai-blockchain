<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengampuMapel extends Model
{
    protected $table = 'pengampu_mapel';
    protected $primaryKey = 'id_pengampu_mapel';

    protected $fillable = [
        'kode_kelas_mapel',
        'id_kelas_periode',
        'id_mata_pelajaran',
        'id_guru',
        'ditetapkan_oleh',
        'ditetapkan_pada',
        'status_aktif',
        'status_pengiriman_nilai',
        'nilai_dikunci_pada',
    ];

    protected $casts = [
        'ditetapkan_pada' => 'datetime',
        'status_aktif' => 'boolean',
        'nilai_dikunci_pada' => 'datetime',
    ];

    public function kelasPeriode()
    {
        return $this->belongsTo(KelasPeriode::class, 'id_kelas_periode', 'id_kelas_periode');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mata_pelajaran', 'id_mata_pelajaran');
    }

    public function guru()
    {
        return $this->belongsTo(Pengguna::class, 'id_guru', 'id_pengguna');
    }

    public function ditetapkanOleh()
    {
        return $this->belongsTo(Pengguna::class, 'ditetapkan_oleh', 'id_pengguna');
    }

    public function nilaiMapel()
    {
        return $this->hasMany(NilaiMapel::class, 'id_pengampu_mapel', 'id_pengampu_mapel');
    }

    /**
     * Status Dikirim pada level pengampu adalah sumber kebenaran utama untuk
     * mengunci seluruh nilai satu mata pelajaran pada satu kelas-periode.
     */
    public function nilaiSudahDikirim(): bool
    {
        if ($this->status_pengiriman_nilai === 'Dikirim' || $this->nilai_dikunci_pada !== null) {
            return true;
        }

        // Fallback untuk data lama/legacy sebelum migration Step 3 dijalankan.
        return $this->nilaiMapel()
            ->where('status_nilai', 'Dikirim')
            ->exists();
    }
}
