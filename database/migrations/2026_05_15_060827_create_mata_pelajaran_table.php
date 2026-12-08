<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_pelajaran', function (Blueprint $table) {
            $table->id('id_mata_pelajaran');

            $table->string('kode_mapel', 20)->unique();
            $table->string('nama_mata_pelajaran', 100);
            $table->string('kelompok_mapel', 50)->nullable();
            $table->decimal('kkm', 5, 2)->default(75.00);
            $table->boolean('status_aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajaran');
    }
};