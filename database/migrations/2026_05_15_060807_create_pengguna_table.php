<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');

            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('email', 100)->nullable()->unique();
            $table->string('password');

            $table->enum('role', [
                'Admin',
                'Guru Mata Pelajaran',
                'Kurikulum',
                'Kepala Sekolah',
                'Wali Kelas',
                'Siswa',
            ]);

            $table->string('nis', 30)->nullable()->unique();
            $table->string('nip', 30)->nullable()->unique();

            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('foto')->nullable();

            $table->enum('status_pengguna', ['Aktif', 'Tidak Aktif'])->default('Aktif');
            $table->boolean('wajib_ganti_password')->default(false);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};