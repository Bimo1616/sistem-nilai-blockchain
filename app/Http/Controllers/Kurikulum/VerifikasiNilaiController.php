<?php

namespace App\Http\Controllers\Kurikulum;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\NilaiMapel;
use App\Models\PengampuMapel;
use App\Models\RekapKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiNilaiController extends Controller
{
    public function index()
    {
        $kelasPeriode = KelasPeriode::with([
                'kelas',
                'periodeSemester',
                'waliKelas',
                'rekapKelas',
            ])
            ->where('status_aktif', true)
            ->orderByDesc('id_periode_semester')
            ->orderBy('id_kelas')
            ->get();

        return view('kurikulum.verifikasi-nilai.index', compact('kelasPeriode'));
    }

    public function show(KelasPeriode $kelasPeriode)
    {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'waliKelas',
            'rekapKelas',
        ]);

        $anggotaKelas = AnggotaKelas::with('siswa')
            ->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->get();

        $pengampuMapel = PengampuMapel::with(['mataPelajaran', 'guru'])
            ->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_aktif', true)
            ->get();

        $nilaiMapel = NilaiMapel::with(['pengampuMapel.mataPelajaran', 'siswa'])
            ->whereHas('pengampuMapel', function ($query) use ($kelasPeriode) {
                $query->where('id_kelas_periode', $kelasPeriode->id_kelas_periode);
            })
            ->get()
            ->keyBy(function ($nilai) {
                return $nilai->id_siswa . '-' . $nilai->pengampuMapel->id_mata_pelajaran;
            });

        $kelengkapan = $this->hitungKelengkapan($kelasPeriode);

        $this->sinkronRekapKelas($kelasPeriode, $kelengkapan);

        $kelasPeriode->refresh();
        $kelasPeriode->load('rekapKelas');

        return view('kurikulum.verifikasi-nilai.show', compact(
            'kelasPeriode',
            'anggotaKelas',
            'pengampuMapel',
            'nilaiMapel',
            'kelengkapan'
        ));
    }

    public function verifikasi(Request $request, KelasPeriode $kelasPeriode)
    {
        if ($kelasPeriode->sudahDiarsipkan()) {
            return back()->withErrors([
                'verifikasi' => 'Kelas periode ini sudah menjadi arsip setelah pencatatan blockchain dan tidak dapat diverifikasi ulang.',
            ]);
        }

        $kelengkapan = $this->hitungKelengkapan($kelasPeriode);

        if (!$kelengkapan['lengkap']) {
            return back()->withErrors([
                'verifikasi' => 'Nilai belum lengkap. Masih terdapat siswa yang belum memiliki nilai pada mata pelajaran tertentu.'
            ]);
        }

        DB::transaction(function () use ($kelasPeriode, $kelengkapan) {
            RekapKelas::updateOrCreate(
                [
                    'id_kelas_periode' => $kelasPeriode->id_kelas_periode,
                ],
                [
                    'kode_rekap' => $this->buatKodeRekap($kelasPeriode),
                    'jumlah_siswa' => $kelengkapan['jumlah_siswa'],
                    'jumlah_mata_pelajaran' => $kelengkapan['jumlah_mata_pelajaran'],
                    'jumlah_nilai_seharusnya' => $kelengkapan['jumlah_nilai_seharusnya'],
                    'jumlah_nilai_masuk' => $kelengkapan['jumlah_nilai_masuk'],
                    'status_rekap' => 'Diverifikasi Kurikulum',
                    'id_kurikulum' => Auth::id(),
                    'diverifikasi_kurikulum_pada' => now(),
                    'catatan_kurikulum' => 'Nilai telah diverifikasi oleh Kurikulum.',
                ]
            );
        });

        return redirect()
            ->route('kurikulum.verifikasi-nilai.show', $kelasPeriode->id_kelas_periode)
            ->with('success', 'Nilai kelas berhasil diverifikasi oleh Kurikulum.');
    }

    private function hitungKelengkapan(KelasPeriode $kelasPeriode): array
    {
        $jumlahSiswa = AnggotaKelas::where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->count();

        $jumlahMataPelajaran = PengampuMapel::where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_aktif', true)
            ->count();

        $jumlahNilaiSeharusnya = $jumlahSiswa * $jumlahMataPelajaran;

        $jumlahPengampuDikirim = PengampuMapel::where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_aktif', true)
            ->where('status_pengiriman_nilai', 'Dikirim')
            ->count();

        $jumlahNilaiMasuk = NilaiMapel::where('status_nilai', 'Dikirim')
            ->whereHas('pengampuMapel', function ($query) use ($kelasPeriode) {
                $query->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
                    ->where('status_aktif', true);
            })
            ->count();

        $lengkap = $jumlahNilaiSeharusnya > 0
            && $jumlahNilaiMasuk >= $jumlahNilaiSeharusnya
            && $jumlahPengampuDikirim === $jumlahMataPelajaran;

        return [
            'jumlah_siswa' => $jumlahSiswa,
            'jumlah_mata_pelajaran' => $jumlahMataPelajaran,
            'jumlah_pengampu_dikirim' => $jumlahPengampuDikirim,
            'jumlah_nilai_seharusnya' => $jumlahNilaiSeharusnya,
            'jumlah_nilai_masuk' => $jumlahNilaiMasuk,
            'lengkap' => $lengkap,
        ];
    }

    private function sinkronRekapKelas(KelasPeriode $kelasPeriode, array $kelengkapan): void
    {
        $rekap = RekapKelas::where('id_kelas_periode', $kelasPeriode->id_kelas_periode)->first();

        if ($rekap && in_array($rekap->status_rekap, [
            'Diverifikasi Kurikulum',
            'Divalidasi Kepala Sekolah',
            'Siap Upload Blockchain',
            'Tercatat di Blockchain',
        ])) {
            return;
        }

        RekapKelas::updateOrCreate(
            [
                'id_kelas_periode' => $kelasPeriode->id_kelas_periode,
            ],
            [
                'kode_rekap' => $this->buatKodeRekap($kelasPeriode),
                'jumlah_siswa' => $kelengkapan['jumlah_siswa'],
                'jumlah_mata_pelajaran' => $kelengkapan['jumlah_mata_pelajaran'],
                'jumlah_nilai_seharusnya' => $kelengkapan['jumlah_nilai_seharusnya'],
                'jumlah_nilai_masuk' => $kelengkapan['jumlah_nilai_masuk'],
                'status_rekap' => $kelengkapan['lengkap']
                    ? 'Menunggu Verifikasi Kurikulum'
                    : 'Menunggu Kelengkapan Nilai',
            ]
        );
    }

    private function buatKodeRekap(KelasPeriode $kelasPeriode): string
    {
        $kelasPeriode->loadMissing(['kelas', 'periodeSemester']);

        return 'REKAP-' .
            $kelasPeriode->kelas->nama_kelas . '-' .
            str_replace('/', '', $kelasPeriode->periodeSemester->tahun_ajaran) . '-' .
            strtoupper($kelasPeriode->periodeSemester->semester);
    }
}