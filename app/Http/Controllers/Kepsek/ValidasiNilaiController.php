<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\NilaiMapel;
use App\Models\PengampuMapel;
use App\Models\RekapKelas;
use App\Models\RaporSiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ValidasiNilaiController extends Controller
{
    public function index()
    {
        $rekapKelas = RekapKelas::with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'kelasPeriode.waliKelas',
                'kurikulum',
                'kepalaSekolah',
            ])
            ->whereIn('status_rekap', [
                'Diverifikasi Kurikulum',
                'Divalidasi Kepala Sekolah',
                'Siap Upload Blockchain',
                'Tercatat di Blockchain',
            ])
            ->orderByDesc('id_rekap_kelas')
            ->get();

        return view('kepsek.validasi-nilai.index', compact('rekapKelas'));
    }

    public function show(RekapKelas $rekapKelas)
    {
        if (!in_array($rekapKelas->status_rekap, [
            'Diverifikasi Kurikulum',
            'Divalidasi Kepala Sekolah',
            'Siap Upload Blockchain',
            'Tercatat di Blockchain',
        ])) {
            abort(403, 'Data nilai belum diverifikasi oleh Kurikulum.');
        }

        $rekapKelas->load([
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'kelasPeriode.waliKelas',
            'kurikulum',
            'kepalaSekolah',
        ]);

        $kelasPeriode = $rekapKelas->kelasPeriode;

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

        return view('kepsek.validasi-nilai.show', compact(
            'rekapKelas',
            'kelasPeriode',
            'anggotaKelas',
            'pengampuMapel',
            'nilaiMapel'
        ));
    }

    public function validasi(Request $request, RekapKelas $rekapKelas)
    {
        if ($rekapKelas->status_rekap !== 'Diverifikasi Kurikulum') {
            return back()->withErrors([
                'validasi' => 'Data nilai tidak dapat divalidasi karena statusnya bukan Diverifikasi Kurikulum.'
            ]);
        }

        DB::transaction(function () use ($rekapKelas, $request) {
            $rekapKelas->update([
                'status_rekap' => 'Siap Upload Blockchain',
                'id_kepala_sekolah' => Auth::id(),
                'divalidasi_kepala_sekolah_pada' => now(),
                'catatan_kepala_sekolah' => $request->catatan_kepala_sekolah ?? 'Nilai telah divalidasi oleh Kepala Sekolah.',
            ]);

            $this->buatRaporSiswa($rekapKelas);
        });

        return redirect()
            ->route('kepsek.validasi-nilai.show', $rekapKelas->id_rekap_kelas)
            ->with('success', 'Nilai kelas berhasil divalidasi oleh Kepala Sekolah.');
    }

    private function buatRaporSiswa(RekapKelas $rekapKelas): void
    {
        $kelasPeriode = $rekapKelas->kelasPeriode;

        $anggotaKelas = AnggotaKelas::where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->get();

        foreach ($anggotaKelas as $anggota) {
            $nilaiSiswa = NilaiMapel::where('id_siswa', $anggota->id_siswa)
                ->where('status_nilai', 'Dikirim')
                ->whereHas('pengampuMapel', function ($query) use ($kelasPeriode) {
                    $query->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
                        ->where('status_aktif', true);
                })
                ->get();

            $jumlahMapel = $nilaiSiswa->count();
            $totalNilai = $nilaiSiswa->sum('nilai_akhir');
            $rataRata = $jumlahMapel > 0 ? round($totalNilai / $jumlahMapel, 2) : 0;

            RaporSiswa::updateOrCreate(
                [
                    'id_rekap_kelas' => $rekapKelas->id_rekap_kelas,
                    'id_siswa' => $anggota->id_siswa,
                ],
                [
                    'id_kelas_periode' => $kelasPeriode->id_kelas_periode,
                    'total_nilai' => $totalNilai,
                    'rata_rata' => $rataRata,
                    'jumlah_mata_pelajaran' => $jumlahMapel,
                    'status_rapor' => 'Final',
                    'dibuat_pada' => now(),
                ]
            );
        }
    }
}