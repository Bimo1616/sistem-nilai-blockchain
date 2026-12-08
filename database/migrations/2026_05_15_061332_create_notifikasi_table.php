<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');

            $table->foreignId('id_pengguna')
                ->constrained('pengguna', 'id_pengguna')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul', 150);
            $table->text('pesan');
            $table->string('tipe_notifikasi', 50)->default('Info');
            $table->string('url', 255)->nullable();

            $table->boolean('status_baca')->default(false);
            $table->dateTime('dibaca_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};