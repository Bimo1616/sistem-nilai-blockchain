<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'id_mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mata_pelajaran',
        'kelompok_mapel',
        'kkm',
        'status_aktif',
    ];

    protected $casts = [
        'kkm' => 'decimal:2',
        'status_aktif' => 'boolean',
    ];

    public function pengampuMapel()
    {
        return $this->hasMany(PengampuMapel::class, 'id_mata_pelajaran', 'id_mata_pelajaran');
    }
}