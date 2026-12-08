<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeSemester extends Model
{
    protected $table = 'periode_semester';
    protected $primaryKey = 'id_periode_semester';

    protected $fillable = [
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'status_aktif' => 'boolean',
    ];

    public function kelasPeriode()
    {
        return $this->hasMany(KelasPeriode::class, 'id_periode_semester', 'id_periode_semester');
    }
}