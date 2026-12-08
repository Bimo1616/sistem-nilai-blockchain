<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => false,
        ]);

        Pengguna::create([
            'nama' => 'Kepala Sekolah',
            'username' => 'kepsek',
            'email' => 'kepsek@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Kepala Sekolah',
            'nip' => '197001012000011001',
            'jenis_kelamin' => 'L',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);

        Pengguna::create([
            'nama' => 'Bagian Kurikulum',
            'username' => 'kurikulum',
            'email' => 'kurikulum@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Kurikulum',
            'nip' => '197502022005012001',
            'jenis_kelamin' => 'L',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);

        Pengguna::create([
            'nama' => 'Bu Dian',
            'username' => 'guru1',
            'email' => 'guru1@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Guru Mata Pelajaran',
            'nip' => '198001012010012001',
            'jenis_kelamin' => 'P',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);

        Pengguna::create([
            'nama' => 'Bu Desi',
            'username' => 'wali1',
            'email' => 'wali1@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Wali Kelas',
            'nip' => '198202022012012001',
            'jenis_kelamin' => 'P',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);

        Pengguna::create([
            'nama' => 'Nana Suryana',
            'username' => 'siswa1',
            'email' => 'siswa1@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Siswa',
            'nis' => '2025001',
            'jenis_kelamin' => 'L',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);

        Pengguna::create([
            'nama' => 'Rina Marlina',
            'username' => 'siswa2',
            'email' => 'siswa2@smpn1astanajapura.sch.id',
            'password' => Hash::make('password'),
            'role' => 'Siswa',
            'nis' => '2025002',
            'jenis_kelamin' => 'P',
            'status_pengguna' => 'Aktif',
            'wajib_ganti_password' => true,
        ]);
    }
}