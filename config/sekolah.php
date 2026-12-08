<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Sekolah untuk PDF Rapor
    |--------------------------------------------------------------------------
    |
    | Nilai bawaan mengikuti sampel rapor yang diberikan. Anda dapat langsung
    | mengubah nilai pada file ini jika identitas sekolah berbeda.
    |
    */

    'nama' => env('SEKOLAH_NAMA', 'SMP NEGERI 1 ASTANAJAPURA'),
    'alamat' => env('SEKOLAH_ALAMAT', 'Astana Japura'),
    'fase_smp' => env('SEKOLAH_FASE_SMP', 'D'),
];
