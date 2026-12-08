<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\PeriodeSemesterController;
use App\Http\Controllers\Admin\KelasPeriodeController;
use App\Http\Controllers\Admin\AnggotaKelasController;
use App\Http\Controllers\Kepsek\PengampuMapelController;
use App\Http\Controllers\Guru\KelasMapelController;
use App\Http\Controllers\Kurikulum\VerifikasiNilaiController;
use App\Http\Controllers\Kepsek\ValidasiNilaiController;
use App\Http\Controllers\Wali\BlockchainController;
use App\Http\Controllers\Wali\KenaikanKelasController;
use App\Http\Controllers\Wali\LanjutSemesterController;
use App\Http\Controllers\Wali\KelulusanController;
use App\Http\Controllers\Siswa\RaporController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\VerifikasiArsipController;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return match (Auth::user()->role) {
        'Admin' => redirect()->route('admin.dashboard'),

        'Guru Mata Pelajaran' =>
            redirect()->route('guru.dashboard'),

        'Kurikulum' =>
            redirect()->route('kurikulum.dashboard'),

        'Kepala Sekolah' =>
            redirect()->route('kepsek.dashboard'),

        'Wali Kelas' =>
            redirect()->route('wali.dashboard'),

        'Siswa' =>
            redirect()->route('siswa.dashboard'),

        default => abort(
            403,
            'Role pengguna tidak dikenali oleh sistem.'
        ),
    };
});


// STEP 6 - Verifikasi bukti digital kelas (publik, tanpa data pribadi siswa).
Route::get('/verifikasi-arsip/{kodeRekap}', [VerifikasiArsipController::class, 'show'])
    ->where('kodeRekap', '[A-Za-z0-9\-]+')
    ->name('verifikasi-arsip.show');

Route::get('/verifikasi-arsip/{kodeRekap}/json', [VerifikasiArsipController::class, 'json'])
    ->where('kodeRekap', '[A-Za-z0-9\-]+')
    ->name('verifikasi-arsip.json');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:Admin')
        ->name('admin.dashboard');

    Route::get('/dashboard/guru', [DashboardController::class, 'guru'])
        ->middleware('role:Guru Mata Pelajaran')
        ->name('guru.dashboard');

    Route::get('/dashboard/kurikulum', [DashboardController::class, 'kurikulum'])
        ->middleware('role:Kurikulum')
        ->name('kurikulum.dashboard');

    Route::get('/dashboard/kepala-sekolah', [DashboardController::class, 'kepsek'])
        ->middleware('role:Kepala Sekolah')
        ->name('kepsek.dashboard');

    Route::get('/dashboard/wali-kelas', [DashboardController::class, 'wali'])
        ->middleware('role:Wali Kelas')
        ->name('wali.dashboard');

    Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])
        ->middleware('role:Siswa')
        ->name('siswa.dashboard');

Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('pengguna', PenggunaController::class);

    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas']);

    Route::resource('mata-pelajaran', MataPelajaranController::class)
        ->parameters(['mata-pelajaran' => 'mataPelajaran']);

    Route::resource('periode-semester', PeriodeSemesterController::class)
        ->parameters(['periode-semester' => 'periodeSemester']);

    Route::resource('kelas-periode', KelasPeriodeController::class)
        ->parameters(['kelas-periode' => 'kelasPeriode']);

    Route::resource('anggota-kelas', AnggotaKelasController::class)
        ->parameters(['anggota-kelas' => 'anggotaKela']);
    });

    Route::middleware(['role:Kepala Sekolah'])
        ->prefix('kepsek')
        ->name('kepsek.')
        ->group(function () {
            Route::resource('pengampu-mapel', PengampuMapelController::class)
                ->parameters(['pengampu-mapel' => 'pengampuMapel']);

            Route::get('/validasi-nilai', [ValidasiNilaiController::class, 'index'])
                ->name('validasi-nilai.index');

            Route::get('/validasi-nilai/{rekapKelas}', [ValidasiNilaiController::class, 'show'])
                ->name('validasi-nilai.show');

            Route::post('/validasi-nilai/{rekapKelas}/validasi', [ValidasiNilaiController::class, 'validasi'])
                ->name('validasi-nilai.validasi');
    });

    Route::middleware(['role:Guru Mata Pelajaran'])
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {
            Route::get('/kelas-mapel', [KelasMapelController::class, 'index'])
                ->name('kelas-mapel.index');

            Route::get('/kelas-mapel/{pengampuMapel}/input-nilai', [KelasMapelController::class, 'inputNilai'])
                ->name('kelas-mapel.input-nilai');

            Route::post('/kelas-mapel/{pengampuMapel}/input-nilai', [KelasMapelController::class, 'simpanNilai'])
                ->name('kelas-mapel.simpan-nilai');
    });

    Route::middleware(['role:Kurikulum'])
    ->prefix('kurikulum')
    ->name('kurikulum.')
    ->group(function () {
        Route::get('/verifikasi-nilai', [VerifikasiNilaiController::class, 'index'])
            ->name('verifikasi-nilai.index');

        Route::get('/verifikasi-nilai/{kelasPeriode}', [VerifikasiNilaiController::class, 'show'])
            ->name('verifikasi-nilai.show');

        Route::post('/verifikasi-nilai/{kelasPeriode}/verifikasi', [VerifikasiNilaiController::class, 'verifikasi'])
            ->name('verifikasi-nilai.verifikasi');
    });

    Route::middleware(['role:Wali Kelas'])
    ->prefix('wali')
    ->name('wali.')
    ->group(function () {
        Route::get('/blockchain', [BlockchainController::class, 'index'])
            ->name('blockchain.index');

        Route::get('/blockchain/{rekapKelas}', [BlockchainController::class, 'show'])
            ->name('blockchain.show');

        Route::post('/blockchain/{rekapKelas}/generate-pdf', [BlockchainController::class, 'generatePdf'])
            ->name('blockchain.generate-pdf');

        Route::get('/blockchain/{rekapKelas}/rapor/{raporSiswa}/preview', [BlockchainController::class, 'previewPdf'])
            ->name('blockchain.rapor.preview');

        Route::get('/blockchain/{rekapKelas}/rapor/{raporSiswa}/download', [BlockchainController::class, 'downloadPdf'])
            ->name('blockchain.rapor.download');

        Route::post('/blockchain/{rekapKelas}/ipfs/upload-semua', [BlockchainController::class, 'uploadSemuaIpfs'])
            ->name('blockchain.ipfs.upload-all');

        Route::post('/blockchain/{rekapKelas}/ipfs/rapor/{raporSiswa}', [BlockchainController::class, 'uploadRaporIpfs'])
            ->name('blockchain.ipfs.upload-one');

        Route::get('/blockchain/{rekapKelas}/ipfs/manifest', [BlockchainController::class, 'manifestIpfs'])
            ->name('blockchain.ipfs.manifest');

        Route::post('/blockchain/{rekapKelas}/simpan-transaksi', [BlockchainController::class, 'simpanTransaksiBlockchain'])
            ->name('blockchain.simpan-transaksi');

        Route::post('/blockchain/{rekapKelas}/upload', [BlockchainController::class, 'upload'])
            ->name('blockchain.upload');


        Route::get('/kenaikan-kelas', [KenaikanKelasController::class, 'index'])
            ->name('kenaikan-kelas.index');

        Route::get('/kenaikan-kelas/{kelasPeriode}', [KenaikanKelasController::class, 'show'])
            ->name('kenaikan-kelas.show');

        Route::post('/kenaikan-kelas/{kelasPeriode}/draft', [KenaikanKelasController::class, 'simpanDraft'])
            ->name('kenaikan-kelas.simpan-draft');

        Route::post('/kenaikan-kelas/{kelasPeriode}/finalisasi', [KenaikanKelasController::class, 'finalisasi'])
            ->name('kenaikan-kelas.finalisasi');

        Route::get('/lanjut-semester', [LanjutSemesterController::class, 'index'])
            ->name('lanjut-semester.index');

        Route::get('/lanjut-semester/{kelasPeriode}', [LanjutSemesterController::class, 'show'])
            ->name('lanjut-semester.show');

        Route::post('/lanjut-semester/{kelasPeriode}/finalisasi', [LanjutSemesterController::class, 'finalisasi'])
            ->name('lanjut-semester.finalisasi');


        Route::get('/kelulusan', [KelulusanController::class, 'index'])
            ->name('kelulusan.index');

        Route::get('/kelulusan/{kelasPeriode}', [KelulusanController::class, 'show'])
            ->name('kelulusan.show');

        Route::post('/kelulusan/{kelasPeriode}/draft', [KelulusanController::class, 'simpanDraft'])
            ->name('kelulusan.simpan-draft');

        Route::post('/kelulusan/{kelasPeriode}/finalisasi', [KelulusanController::class, 'finalisasi'])
            ->name('kelulusan.finalisasi');
    });

    Route::middleware(['role:Siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/rapor', [RaporController::class, 'index'])
            ->name('rapor.index');

        Route::get('/rapor/{raporSiswa}', [RaporController::class, 'show'])
            ->name('rapor.show');
    });

    Route::middleware(['auth'])->group(function () {
    Route::get('/akun/ubah-password', [AkunController::class, 'editPassword'])
        ->name('akun.ubah-password');

    Route::post('/akun/ubah-password', [AkunController::class, 'updatePassword'])
        ->name('akun.update-password');

    // route dashboard dan role kamu tetap di bawah sini
    });

});