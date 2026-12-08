<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\PeriodeSemester;
use App\Models\TransisiSemester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LanjutSemesterController extends Controller
{
    public function index(): View
    {
        $daftarKelas = KelasPeriode::with([
                'kelas',
                'periodeSemester',
                'rekapKelas.arsipBlockchainKelas',
                'transisiSemesterAsal.kelasPeriodeTujuan.kelas',
                'transisiSemesterAsal.kelasPeriodeTujuan.periodeSemester',
            ])
            ->where('id_wali_kelas', Auth::id())
            ->orderByDesc('id_periode_semester')
            ->orderBy('id_kelas')
            ->get();

        return view('wali.lanjut-semester.index', compact('daftarKelas'));
    }

    public function show(KelasPeriode $kelasPeriode): View|RedirectResponse
    {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'waliKelas',
            'rekapKelas.arsipBlockchainKelas',
            'transisiSemesterAsal.kelasPeriodeTujuan.kelas',
            'transisiSemesterAsal.kelasPeriodeTujuan.periodeSemester',
            'transisiSemesterAsal.kelasPeriodeTujuan.waliKelas',
        ]);

        $this->pastikanWaliBerhak($kelasPeriode);

        if ($pesan = $this->alasanBelumBisaLanjut($kelasPeriode, false)) {
            return redirect()
                ->route('wali.lanjut-semester.index')
                ->withErrors(['lanjut_semester' => $pesan]);
        }

        $transisi = $kelasPeriode->transisiSemesterAsal;
        $periodeTujuan = $transisi?->kelasPeriodeTujuan?->periodeSemester
            ?? $this->cariPeriodeTujuan($kelasPeriode);
        $kelasTujuan = $transisi?->kelasPeriodeTujuan
            ?? $this->cariKelasTujuan($kelasPeriode, $periodeTujuan);
        $siswa = $this->ambilSiswaAktif($kelasPeriode);

        $keanggotaanPeriodeTujuan = $this->ambilKeanggotaanPeriodeTujuan(
            $periodeTujuan,
            $siswa->pluck('id_siswa')
        );

        $konflik = $this->cariKonflik(
            $siswa,
            $kelasTujuan,
            $keanggotaanPeriodeTujuan
        );

        $jumlahSudahDiKelasTujuan = 0;

        if ($kelasTujuan) {
            $jumlahSudahDiKelasTujuan = $siswa
                ->filter(function (AnggotaKelas $anggota) use (
                    $kelasTujuan,
                    $keanggotaanPeriodeTujuan
                ) {
                    $existing = $keanggotaanPeriodeTujuan
                        ->get($anggota->id_siswa, collect());

                    return $existing->count() === 1
                        && (int) $existing->first()->id_kelas_periode
                            === (int) $kelasTujuan->id_kelas_periode;
                })
                ->count();
        }

        $jumlahAkanDitambahkan = max(
            0,
            $siswa->count() - $jumlahSudahDiKelasTujuan
        );

        $bolehFinalisasi = !$transisi
            && $kelasTujuan
            && $siswa->isNotEmpty()
            && $konflik->isEmpty();

        return view('wali.lanjut-semester.show', compact(
            'kelasPeriode',
            'periodeTujuan',
            'kelasTujuan',
            'siswa',
            'transisi',
            'keanggotaanPeriodeTujuan',
            'konflik',
            'jumlahSudahDiKelasTujuan',
            'jumlahAkanDitambahkan',
            'bolehFinalisasi'
        ));
    }

    public function finalisasi(KelasPeriode $kelasPeriode): RedirectResponse
    {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'rekapKelas.arsipBlockchainKelas',
            'transisiSemesterAsal',
        ]);

        $this->pastikanWaliBerhak($kelasPeriode);
        $this->pastikanDapatDiproses($kelasPeriode);

        $periodeTujuan = $this->cariPeriodeTujuan($kelasPeriode);
        $kelasTujuan = $this->cariKelasTujuan($kelasPeriode, $periodeTujuan);
        $siswa = $this->ambilSiswaAktif($kelasPeriode);

        if (!$periodeTujuan) {
            return back()->withErrors([
                'lanjut_semester' => 'Periode semester Genap pada tahun ajaran yang sama belum tersedia. Admin harus membuat Periode Semester Genap terlebih dahulu.',
            ]);
        }

        if (!$kelasTujuan) {
            return back()->withErrors([
                'lanjut_semester' => 'Kelas periode tujuan belum tersedia. Admin harus membuat ' . ($kelasPeriode->kelas->nama_kelas ?? 'kelas ini') . ' pada ' . $periodeTujuan->tahun_ajaran . ' Genap dan menetapkan Wali Kelas terlebih dahulu.',
            ]);
        }

        if ($siswa->isEmpty()) {
            return back()->withErrors([
                'lanjut_semester' => 'Tidak ada siswa aktif pada kelas asal yang dapat dilanjutkan ke semester Genap.',
            ]);
        }

        DB::transaction(function () use (
            $kelasPeriode,
            $periodeTujuan,
            $kelasTujuan,
            $siswa
        ) {
            $kelasAsalTerkunci = KelasPeriode::whereKey(
                    $kelasPeriode->id_kelas_periode
                )
                ->lockForUpdate()
                ->firstOrFail();

            $kelasTujuanTerkunci = KelasPeriode::whereKey(
                    $kelasTujuan->id_kelas_periode
                )
                ->lockForUpdate()
                ->firstOrFail();

            if (TransisiSemester::where(
                'id_kelas_periode_asal',
                $kelasPeriode->id_kelas_periode
            )->lockForUpdate()->exists()) {
                throw ValidationException::withMessages([
                    'lanjut_semester' => 'Kelas ini sudah pernah difinalisasi ke semester Genap.',
                ]);
            }

            if (
                (int) $kelasTujuanTerkunci->id_kelas
                    !== (int) $kelasAsalTerkunci->id_kelas
                || (int) $kelasTujuanTerkunci->id_periode_semester
                    !== (int) $periodeTujuan->id_periode_semester
            ) {
                throw ValidationException::withMessages([
                    'lanjut_semester' => 'Kelas tujuan tidak lagi sesuai. Muat ulang halaman dan periksa data kelas periode.',
                ]);
            }

            if (
                !$kelasTujuanTerkunci->status_aktif
                || $kelasTujuanTerkunci->status_siklus !== 'Aktif'
            ) {
                throw ValidationException::withMessages([
                    'lanjut_semester' => 'Kelas periode tujuan sudah tidak aktif atau sudah menjadi arsip.',
                ]);
            }

            $keanggotaanPeriodeTujuan = AnggotaKelas::with([
                    'kelasPeriode.kelas',
                    'siswa',
                ])
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->where('status_anggota', 'Aktif')
                ->whereHas('kelasPeriode', function ($query) use ($periodeTujuan) {
                    $query->where(
                        'id_periode_semester',
                        $periodeTujuan->id_periode_semester
                    );
                })
                ->lockForUpdate()
                ->get()
                ->groupBy('id_siswa');

            $konflik = $this->cariKonflik(
                $siswa,
                $kelasTujuanTerkunci,
                $keanggotaanPeriodeTujuan
            );

            if ($konflik->isNotEmpty()) {
                $nama = $konflik
                    ->map(function (AnggotaKelas $item) {
                        $namaSiswa = $item->siswa->nama
                            ?? ('ID ' . $item->id_siswa);
                        $kelas = $item->kelasPeriode?->kelas?->nama_kelas ?? '-';

                        return $namaSiswa . ' (sudah di ' . $kelas . ')';
                    })
                    ->unique()
                    ->take(5)
                    ->implode(', ');

                throw ValidationException::withMessages([
                    'lanjut_semester' => 'Finalisasi dibatalkan karena ada siswa yang sudah aktif pada kelas lain di semester Genap: ' . $nama . '. Minta Admin memperbaiki keanggotaan tujuan terlebih dahulu.',
                ]);
            }

            foreach ($siswa as $anggota) {
                $existing = $keanggotaanPeriodeTujuan
                    ->get($anggota->id_siswa, collect());

                if ($existing->isNotEmpty()) {
                    // Sudah tepat berada pada kelas yang sama di semester tujuan.
                    continue;
                }

                AnggotaKelas::create([
                    'id_kelas_periode' => $kelasTujuanTerkunci->id_kelas_periode,
                    'id_siswa' => $anggota->id_siswa,
                    'status_anggota' => 'Aktif',
                ]);
            }

            TransisiSemester::create([
                'id_kelas_periode_asal' => $kelasPeriode->id_kelas_periode,
                'id_kelas_periode_tujuan' => $kelasTujuanTerkunci->id_kelas_periode,
                'jumlah_siswa' => $siswa->count(),
                'diproses_oleh' => Auth::id(),
                'diproses_pada' => now(),
            ]);

            KelasPeriode::whereKey($kelasPeriode->id_kelas_periode)
                ->update([
                    'status_siklus' => 'Arsip',
                    'jenis_arsip' => 'Lanjut Semester',
                    'diarsipkan_pada' => $kelasPeriode->diarsipkan_pada ?: now(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('wali.lanjut-semester.show', $kelasPeriode->id_kelas_periode)
            ->with(
                'success',
                'Lanjut semester berhasil difinalisasi. Seluruh siswa tetap berada di kelas yang sama pada semester Genap. Data semester Ganjil tetap tersimpan sebagai Arsip Lanjut Semester.'
            );
    }

    private function pastikanWaliBerhak(KelasPeriode $kelasPeriode): void
    {
        if ((int) $kelasPeriode->id_wali_kelas !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
    }

    private function alasanBelumBisaLanjut(
        KelasPeriode $kelasPeriode,
        bool $cekSudahDiproses = true
    ): ?string {
        if (($kelasPeriode->periodeSemester->semester ?? null) !== 'Ganjil') {
            return 'Lanjut semester hanya diproses dari semester Ganjil ke semester Genap pada tahun ajaran yang sama.';
        }

        $rekap = $kelasPeriode->rekapKelas;
        $arsipBlockchain = $rekap?->arsipBlockchainKelas;

        if (
            !$rekap
            || $rekap->status_rekap !== 'Tercatat di Blockchain'
            || !$arsipBlockchain
            || $arsipBlockchain->status_blockchain !== 'Berhasil'
            || blank($arsipBlockchain->transaction_hash)
        ) {
            return 'Lanjut semester baru dapat diproses setelah rapor kelas tercatat di blockchain dan transaksi berstatus Berhasil.';
        }

        if ($cekSudahDiproses) {
            $sudah = $kelasPeriode->relationLoaded('transisiSemesterAsal')
                ? $kelasPeriode->transisiSemesterAsal
                : TransisiSemester::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )->first();

            if ($sudah) {
                return 'Lanjut semester untuk kelas ini sudah difinalisasi.';
            }
        }

        return null;
    }

    private function pastikanDapatDiproses(KelasPeriode $kelasPeriode): void
    {
        if ($pesan = $this->alasanBelumBisaLanjut($kelasPeriode)) {
            throw ValidationException::withMessages([
                'lanjut_semester' => $pesan,
            ]);
        }
    }

    private function cariPeriodeTujuan(
        KelasPeriode $kelasPeriode
    ): ?PeriodeSemester {
        return PeriodeSemester::query()
            ->where(
                'tahun_ajaran',
                $kelasPeriode->periodeSemester->tahun_ajaran
            )
            ->where('semester', 'Genap')
            ->first();
    }

    private function cariKelasTujuan(
        KelasPeriode $kelasPeriode,
        ?PeriodeSemester $periodeTujuan
    ): ?KelasPeriode {
        if (!$periodeTujuan) {
            return null;
        }

        return KelasPeriode::with([
                'kelas',
                'periodeSemester',
                'waliKelas',
            ])
            ->where('id_kelas', $kelasPeriode->id_kelas)
            ->where(
                'id_periode_semester',
                $periodeTujuan->id_periode_semester
            )
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->first();
    }

    private function ambilSiswaAktif(KelasPeriode $kelasPeriode): Collection
    {
        return AnggotaKelas::with('siswa')
            ->where(
                'id_kelas_periode',
                $kelasPeriode->id_kelas_periode
            )
            ->where('status_anggota', 'Aktif')
            ->orderBy('id_anggota_kelas')
            ->get()
            ->sortBy(fn (AnggotaKelas $item) => strtolower(
                $item->siswa->nama ?? ''
            ))
            ->values();
    }

    private function ambilKeanggotaanPeriodeTujuan(
        ?PeriodeSemester $periodeTujuan,
        Collection $idSiswa
    ): Collection {
        if (!$periodeTujuan || $idSiswa->isEmpty()) {
            return collect();
        }

        return AnggotaKelas::with([
                'kelasPeriode.kelas',
                'siswa',
            ])
            ->whereIn('id_siswa', $idSiswa)
            ->where('status_anggota', 'Aktif')
            ->whereHas('kelasPeriode', function ($query) use ($periodeTujuan) {
                $query->where(
                    'id_periode_semester',
                    $periodeTujuan->id_periode_semester
                );
            })
            ->get()
            ->groupBy('id_siswa');
    }

    private function cariKonflik(
        Collection $siswa,
        ?KelasPeriode $kelasTujuan,
        Collection $keanggotaanPeriodeTujuan
    ): Collection {
        if (!$kelasTujuan) {
            return collect();
        }

        $konflik = collect();

        foreach ($siswa as $anggota) {
            $existing = $keanggotaanPeriodeTujuan
                ->get($anggota->id_siswa, collect());

            if ($existing->isEmpty()) {
                continue;
            }

            $tepatDiTujuan = $existing->contains(
                fn (AnggotaKelas $item) =>
                    (int) $item->id_kelas_periode
                    === (int) $kelasTujuan->id_kelas_periode
            );

            if ($existing->count() > 1 || !$tepatDiTujuan) {
                $konflik->push($existing->first());
            }
        }

        return $konflik->values();
    }
}
