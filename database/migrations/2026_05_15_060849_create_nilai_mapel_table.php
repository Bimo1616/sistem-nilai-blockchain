<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_mapel', function (Blueprint $table) {
            $table->id('id_nilai_mapel');

            $table->foreignId('id_pengampu_mapel')
                ->constrained('pengampu_mapel', 'id_pengampu_mapel')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('id_siswa')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->decimal('nilai_tugas', 5, 2)->nullable();
            $table->decimal('nilai_uts', 5, 2)->nullable();
            $table->decimal('nilai_uas', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();

            $table->string('predikat', 5)->nullable();
            $table->text('deskripsi')->nullable();

            $table->enum('status_nilai', ['Draft', 'Dikirim'])->default('Draft');

            $table->foreignId('diinput_oleh')
                ->constrained('pengguna', 'id_pengguna')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->dateTime('dikirim_pada')->nullable();

            $table->timestamps();

            $table->unique(['id_pengampu_mapel', 'id_siswa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_mapel');
    }
};