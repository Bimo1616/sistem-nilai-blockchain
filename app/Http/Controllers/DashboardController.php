<?php

namespace App\Http\Controllers;

use App\Models\KelasPeriode;
use App\Models\MataPelajaran;
use App\Models\Pengguna;
use App\Models\PeriodeSemester;
use App\Models\PengampuMapel;
use Illuminate\Support\Facades\Auth;
use App\Models\RekapKelas;
use App\Models\AnggotaKelas;
use App\Models\RaporSiswa;
use App\Models\NilaiMapel;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin.
     */
    public function admin()
    {
        /*
        |--------------------------------------------------------------------------
        | Periode semester aktif
        |--------------------------------------------------------------------------
        */
        $periodeAktif = PeriodeSemester::query()
            ->where('status_aktif', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Card statistik Admin
        |--------------------------------------------------------------------------
        */

        // Seluruh akun yang tersimpan di sistem.
        $totalPengguna = Pengguna::query()->count();

        // Hanya siswa yang masih berstatus aktif.
        $totalSiswa = Pengguna::query()
            ->where('role', 'Siswa')
            ->where('status_pengguna', 'Aktif')
            ->count();

        // Kelas periode yang aktif pada periode semester berjalan.
        $totalKelasPeriodeAktif = KelasPeriode::query()
            ->where('status_aktif', true)
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query->where(
                        'id_periode_semester',
                        $periodeAktif->id_periode_semester
                    );
                }
            )
            ->count();

        // Mata pelajaran yang masih aktif.
        $totalMataPelajaranAktif = MataPelajaran::query()
            ->where('status_aktif', true)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Chart 1: Jumlah pengguna berdasarkan role
        |--------------------------------------------------------------------------
        */

        // Urutan role dibuat tetap agar chart selalu konsisten.
        $roleLabels = [
            'Admin',
            'Guru Mata Pelajaran',
            'Kurikulum',
            'Kepala Sekolah',
            'Wali Kelas',
            'Siswa',
        ];

        $jumlahPenggunaDatabase = Pengguna::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        $jumlahPenggunaPerRole = collect($roleLabels)
            ->map(function ($role) use ($jumlahPenggunaDatabase) {
                return (int) ($jumlahPenggunaDatabase[$role] ?? 0);
            })
            ->values()
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Chart 2: Jumlah siswa berdasarkan kelas periode
        |--------------------------------------------------------------------------
        */

        $kelasPeriode = KelasPeriode::query()
            ->with([
                'kelas:id_kelas,nama_kelas',
                'periodeSemester:id_periode_semester,tahun_ajaran,semester',
            ])
            ->withCount([
                'anggotaKelas as jumlah_siswa' => function ($query) {
                    $query->where('status_anggota', 'Aktif');
                },
            ])
            ->where('status_aktif', true)
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query->where(
                        'id_periode_semester',
                        $periodeAktif->id_periode_semester
                    );
                }
            )
            ->get()
            ->sortBy(function ($item) {
                return $item->kelas?->nama_kelas ?? '';
            })
            ->values();

        $kelasLabels = $kelasPeriode
            ->map(function ($item) use ($periodeAktif) {
                $namaKelas = $item->kelas?->nama_kelas
                    ?? $item->kode_kelas_periode;

                /*
                 * Apabila belum ada periode aktif, tambahkan informasi
                 * periode supaya nama kelas tidak membingungkan.
                 */
                if (!$periodeAktif && $item->periodeSemester) {
                    return $namaKelas
                        . ' - '
                        . $item->periodeSemester->tahun_ajaran
                        . ' '
                        . $item->periodeSemester->semester;
                }

                return $namaKelas;
            })
            ->all();

        $jumlahSiswaPerKelas = $kelasPeriode
            ->map(function ($item) {
                return (int) $item->jumlah_siswa;
            })
            ->all();

        return view('dashboard.admin', [
            'periodeAktif' => $periodeAktif,

            'totalPengguna' => $totalPengguna,
            'totalSiswa' => $totalSiswa,
            'totalKelasPeriodeAktif' => $totalKelasPeriodeAktif,
            'totalMataPelajaranAktif' => $totalMataPelajaranAktif,

            'roleLabels' => $roleLabels,
            'jumlahPenggunaPerRole' => $jumlahPenggunaPerRole,

            'kelasLabels' => $kelasLabels,
            'jumlahSiswaPerKelas' => $jumlahSiswaPerKelas,
        ]);
    }

    /**
     * Dashboard Guru Mata Pelajaran.
     */
    public function guru()
{
    /*
    |--------------------------------------------------------------------------
    | Identitas guru dan periode aktif
    |--------------------------------------------------------------------------
    */

    $idGuru = Auth::id();

    $periodeAktif = PeriodeSemester::query()
        ->where('status_aktif', true)
        ->first();

    /*
    |--------------------------------------------------------------------------
    | Daftar kelas dan mata pelajaran yang diampu
    |--------------------------------------------------------------------------
    */

    $kelasMapel = PengampuMapel::query()
        ->with([
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',

            'kelasPeriode.anggotaKelas' => function ($query) {
                $query->where('status_anggota', 'Aktif');
            },

            'mataPelajaran',
            'nilaiMapel',
        ])
        ->where('id_guru', $idGuru)
        ->where('status_aktif', true)
        ->when(
            $periodeAktif,
            function ($query) use ($periodeAktif) {
                $query->whereHas(
                    'kelasPeriode',
                    function ($kelasQuery) use ($periodeAktif) {
                        $kelasQuery
                            ->where(
                                'id_periode_semester',
                                $periodeAktif->id_periode_semester
                            )
                            ->where('status_aktif', true);
                    }
                );
            }
        )
        ->orderByDesc('id_pengampu_mapel')
        ->get();

    /*
    |--------------------------------------------------------------------------
    | Membuat ringkasan setiap kelas mapel
    |--------------------------------------------------------------------------
    */

    $ringkasanKelasMapel = $kelasMapel
        ->map(function ($item) {
            $anggotaAktif = $item->kelasPeriode?->anggotaKelas
                ?? collect();

            $idSiswaAktif = $anggotaAktif
                ->pluck('id_siswa')
                ->map(function ($idSiswa) {
                    return (int) $idSiswa;
                });

            /*
             * Nilai yang dihitung hanya nilai milik siswa yang
             * masih menjadi anggota aktif pada kelas tersebut.
             */
            $nilaiSiswaAktif = $item->nilaiMapel
                ->filter(function ($nilai) use ($idSiswaAktif) {
                    return $idSiswaAktif->contains(
                        (int) $nilai->id_siswa
                    );
                });

            $jumlahSiswa = $idSiswaAktif->count();

            $jumlahDraft = $nilaiSiswaAktif
                ->where('status_nilai', 'Draft')
                ->count();

            $jumlahDikirim = $nilaiSiswaAktif
                ->where('status_nilai', 'Dikirim')
                ->count();

            $jumlahSudahDiisi = $jumlahDraft + $jumlahDikirim;

            $jumlahBelumDiisi = max(
                $jumlahSiswa - $jumlahSudahDiisi,
                0
            );

            $persentaseDikirim = $jumlahSiswa > 0
                ? round(($jumlahDikirim / $jumlahSiswa) * 100)
                : 0;

            if ($jumlahSiswa === 0) {
                $status = 'Belum Ada Siswa';
                $statusClass = 'gray';
            } elseif ($jumlahDikirim >= $jumlahSiswa) {
                $status = 'Sudah Dikirim';
                $statusClass = 'success';
            } elseif ($jumlahDraft > 0 || $jumlahDikirim > 0) {
                $status = 'Dalam Proses';
                $statusClass = 'warning';
            } else {
                $status = 'Belum Diisi';
                $statusClass = 'danger';
            }

            $namaKelas = $item->kelasPeriode?->kelas?->nama_kelas
                ?? '-';

            $namaMataPelajaran =
                $item->mataPelajaran?->nama_mata_pelajaran
                ?? '-';

            $tahunAjaran =
                $item->kelasPeriode?->periodeSemester?->tahun_ajaran
                ?? '-';

            $semester =
                $item->kelasPeriode?->periodeSemester?->semester
                ?? '-';

            return [
                'id_pengampu_mapel' =>
                    $item->id_pengampu_mapel,

                'kode_kelas_mapel' =>
                    $item->kode_kelas_mapel,

                'nama_kelas' =>
                    $namaKelas,

                'mata_pelajaran' =>
                    $namaMataPelajaran,

                'tahun_ajaran' =>
                    $tahunAjaran,

                'semester' =>
                    $semester,

                'jumlah_siswa' =>
                    $jumlahSiswa,

                'jumlah_draft' =>
                    $jumlahDraft,

                'jumlah_dikirim' =>
                    $jumlahDikirim,

                'jumlah_belum_diisi' =>
                    $jumlahBelumDiisi,

                'persentase_dikirim' =>
                    $persentaseDikirim,

                'status' =>
                    $status,

                'status_class' =>
                    $statusClass,

                'chart_label' =>
                    $namaKelas . ' • ' . $namaMataPelajaran,
            ];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Card statistik
    |--------------------------------------------------------------------------
    */

    $totalKelasDiampu = $kelasMapel
        ->pluck('id_kelas_periode')
        ->unique()
        ->count();

    /*
     * Satu siswa hanya dihitung satu kali walaupun guru mengampu
     * lebih dari satu mata pelajaran pada kelas yang sama.
     */
    $totalSiswa = $kelasMapel
        ->pluck('kelasPeriode')
        ->filter()
        ->unique('id_kelas_periode')
        ->flatMap(function ($kelasPeriode) {
            return $kelasPeriode->anggotaKelas;
        })
        ->pluck('id_siswa')
        ->unique()
        ->count();

    $totalNilaiDraft = $ringkasanKelasMapel
        ->sum('jumlah_draft');

    $totalNilaiDikirim = $ringkasanKelasMapel
        ->sum('jumlah_dikirim');

    /*
    |--------------------------------------------------------------------------
    | Data Chart Progres Pengisian Nilai
    |--------------------------------------------------------------------------
    */

    $chartLabels = $ringkasanKelasMapel
        ->pluck('chart_label')
        ->all();

    $chartNilaiDikirim = $ringkasanKelasMapel
        ->pluck('jumlah_dikirim')
        ->map(function ($jumlah) {
            return (int) $jumlah;
        })
        ->all();

    $chartNilaiDraft = $ringkasanKelasMapel
        ->pluck('jumlah_draft')
        ->map(function ($jumlah) {
            return (int) $jumlah;
        })
        ->all();

    $chartBelumDiisi = $ringkasanKelasMapel
        ->pluck('jumlah_belum_diisi')
        ->map(function ($jumlah) {
            return (int) $jumlah;
        })
        ->all();

    return view('dashboard.guru', [
        'periodeAktif' => $periodeAktif,

        'totalKelasDiampu' => $totalKelasDiampu,
        'totalSiswa' => $totalSiswa,
        'totalNilaiDraft' => $totalNilaiDraft,
        'totalNilaiDikirim' => $totalNilaiDikirim,

        'ringkasanKelasMapel' => $ringkasanKelasMapel,

        'chartLabels' => $chartLabels,
        'chartNilaiDikirim' => $chartNilaiDikirim,
        'chartNilaiDraft' => $chartNilaiDraft,
        'chartBelumDiisi' => $chartBelumDiisi,
    ]);
}

    /**
     * Dashboard Kurikulum.
     */
    public function kurikulum()
    {
        /*
        |--------------------------------------------------------------------------
        | Periode semester aktif
        |--------------------------------------------------------------------------
        */

        $periodeAktif = PeriodeSemester::query()
            ->where('status_aktif', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Mengambil kelas periode aktif
        |--------------------------------------------------------------------------
        */

        $kelasPeriode = KelasPeriode::query()
            ->with([
                'kelas',
                'periodeSemester',
                'waliKelas',
                'rekapKelas',

                'anggotaKelas' => function ($query) {
                    $query->where('status_anggota', 'Aktif');
                },

                'pengampuMapel' => function ($query) {
                    $query
                        ->where('status_aktif', true)
                        ->with('nilaiMapel');
                },
            ])
            ->where('status_aktif', true)
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query->where(
                        'id_periode_semester',
                        $periodeAktif->id_periode_semester
                    );
                }
            )
            ->orderBy('id_kelas')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Status yang dianggap sudah diverifikasi Kurikulum
        |--------------------------------------------------------------------------
        */

        $statusSudahDiverifikasi = [
            'Diverifikasi Kurikulum',
            'Divalidasi Kepala Sekolah',
            'Siap Upload Blockchain',
            'Tercatat di Blockchain',
        ];

        /*
        |--------------------------------------------------------------------------
        | Membuat ringkasan setiap kelas
        |--------------------------------------------------------------------------
        */

        $ringkasanKelas = $kelasPeriode
            ->map(function ($item) use ($statusSudahDiverifikasi) {
                $anggotaAktif = $item->anggotaKelas ?? collect();
                $pengampuAktif = $item->pengampuMapel ?? collect();

                $idSiswaAktif = $anggotaAktif
                    ->pluck('id_siswa')
                    ->map(function ($idSiswa) {
                        return (int) $idSiswa;
                    });

                $jumlahSiswa = $idSiswaAktif->count();
                $jumlahMataPelajaran = $pengampuAktif->count();

                $jumlahNilaiSeharusnya =
                    $jumlahSiswa * $jumlahMataPelajaran;

                /*
                * Nilai yang dihitung hanya:
                * 1. Berstatus Dikirim
                * 2. Milik siswa aktif
                * 3. Berasal dari pengampu aktif
                */
                $jumlahNilaiMasuk = $pengampuAktif
                    ->flatMap(function ($pengampu) {
                        return $pengampu->nilaiMapel;
                    })
                    ->filter(function ($nilai) use ($idSiswaAktif) {
                        return
                            $nilai->status_nilai === 'Dikirim' &&
                            $idSiswaAktif->contains(
                                (int) $nilai->id_siswa
                            );
                    })
                    ->count();

                /*
                * Mencegah nilai masuk melebihi jumlah yang seharusnya.
                */
                if ($jumlahNilaiSeharusnya > 0) {
                    $jumlahNilaiMasuk = min(
                        $jumlahNilaiMasuk,
                        $jumlahNilaiSeharusnya
                    );
                }

                $jumlahNilaiBelumMasuk = max(
                    $jumlahNilaiSeharusnya - $jumlahNilaiMasuk,
                    0
                );

                $persentaseKelengkapan =
                    $jumlahNilaiSeharusnya > 0
                        ? round(
                            (
                                $jumlahNilaiMasuk /
                                $jumlahNilaiSeharusnya
                            ) * 100
                        )
                        : 0;

                $lengkap =
                    $jumlahNilaiSeharusnya > 0 &&
                    $jumlahNilaiMasuk >= $jumlahNilaiSeharusnya;

                $statusRekap =
                    $item->rekapKelas?->status_rekap;

                /*
                * Menentukan status dashboard.
                * Tidak menggunakan status Dikembalikan.
                */
                if (
                    $statusRekap &&
                    in_array(
                        $statusRekap,
                        $statusSudahDiverifikasi,
                        true
                    )
                ) {
                    $status = 'Sudah Diverifikasi';
                    $statusKey = 'sudah_diverifikasi';
                    $statusClass = 'success';
                } elseif ($lengkap) {
                    $status = 'Menunggu Verifikasi';
                    $statusKey = 'menunggu_verifikasi';
                    $statusClass = 'warning';
                } else {
                    $status = 'Belum Lengkap';
                    $statusKey = 'belum_lengkap';
                    $statusClass = 'danger';
                }

                $namaKelas =
                    $item->kelas?->nama_kelas ?? '-';

                $tahunAjaran =
                    $item->periodeSemester?->tahun_ajaran ?? '-';

                $semester =
                    $item->periodeSemester?->semester ?? '-';

                return [
                    'id_kelas_periode' =>
                        $item->id_kelas_periode,

                    'kode_kelas_periode' =>
                        $item->kode_kelas_periode,

                    'nama_kelas' =>
                        $namaKelas,

                    'wali_kelas' =>
                        $item->waliKelas?->nama ?? '-',

                    'tahun_ajaran' =>
                        $tahunAjaran,

                    'semester' =>
                        $semester,

                    'jumlah_siswa' =>
                        $jumlahSiswa,

                    'jumlah_mata_pelajaran' =>
                        $jumlahMataPelajaran,

                    'jumlah_nilai_seharusnya' =>
                        $jumlahNilaiSeharusnya,

                    'jumlah_nilai_masuk' =>
                        $jumlahNilaiMasuk,

                    'jumlah_nilai_belum_masuk' =>
                        $jumlahNilaiBelumMasuk,

                    'persentase_kelengkapan' =>
                        $persentaseKelengkapan,

                    'status' =>
                        $status,

                    'status_key' =>
                        $statusKey,

                    'status_class' =>
                        $statusClass,

                    'chart_label' =>
                        $namaKelas . ' · ' . $semester,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Card statistik
        |--------------------------------------------------------------------------
        */

        $totalKelasAktif = $ringkasanKelas->count();

        $totalBelumLengkap = $ringkasanKelas
            ->where('status_key', 'belum_lengkap')
            ->count();

        $totalMenungguVerifikasi = $ringkasanKelas
            ->where('status_key', 'menunggu_verifikasi')
            ->count();

        $totalSudahDiverifikasi = $ringkasanKelas
            ->where('status_key', 'sudah_diverifikasi')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Kelas yang perlu diperiksa
        |--------------------------------------------------------------------------
        */

        $kelasPerluDiperiksa = $ringkasanKelas
            ->filter(function ($item) {
                return $item['status_key']
                    !== 'sudah_diverifikasi';
            })
            ->sortBy(function ($item) {
                $urutan =
                    $item['status_key'] === 'menunggu_verifikasi'
                        ? '0'
                        : '1';

                return $urutan . $item['nama_kelas'];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Data Chart Kelengkapan Nilai
        |--------------------------------------------------------------------------
        */

        $chartKelasLabels = $ringkasanKelas
            ->pluck('chart_label')
            ->all();

        $chartNilaiMasuk = $ringkasanKelas
            ->pluck('jumlah_nilai_masuk')
            ->map(function ($jumlah) {
                return (int) $jumlah;
            })
            ->all();

        $chartNilaiBelumMasuk = $ringkasanKelas
            ->pluck('jumlah_nilai_belum_masuk')
            ->map(function ($jumlah) {
                return (int) $jumlah;
            })
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Data Chart Status Verifikasi
        |--------------------------------------------------------------------------
        */

        $chartStatusLabels = [
            'Belum Lengkap',
            'Menunggu Verifikasi',
            'Sudah Diverifikasi',
        ];

        $chartStatusValues = [
            $totalBelumLengkap,
            $totalMenungguVerifikasi,
            $totalSudahDiverifikasi,
        ];

        return view('dashboard.kurikulum', [
            'periodeAktif' =>
                $periodeAktif,

            'totalKelasAktif' =>
                $totalKelasAktif,

            'totalBelumLengkap' =>
                $totalBelumLengkap,

            'totalMenungguVerifikasi' =>
                $totalMenungguVerifikasi,

            'totalSudahDiverifikasi' =>
                $totalSudahDiverifikasi,

            'ringkasanKelas' =>
                $ringkasanKelas,

            'kelasPerluDiperiksa' =>
                $kelasPerluDiperiksa,

            'chartKelasLabels' =>
                $chartKelasLabels,

            'chartNilaiMasuk' =>
                $chartNilaiMasuk,

            'chartNilaiBelumMasuk' =>
                $chartNilaiBelumMasuk,

            'chartStatusLabels' =>
                $chartStatusLabels,

            'chartStatusValues' =>
                $chartStatusValues,
        ]);
    }

    /**
     * Dashboard Kepala Sekolah.
     */
    public function kepsek()
    {
        /*
        |--------------------------------------------------------------------------
        | Periode semester aktif
        |--------------------------------------------------------------------------
        */

        $periodeAktif = PeriodeSemester::query()
            ->where('status_aktif', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Kelas periode aktif
        |--------------------------------------------------------------------------
        */

        $queryKelasAktif = KelasPeriode::query()
            ->where('status_aktif', true)
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query->where(
                        'id_periode_semester',
                        $periodeAktif->id_periode_semester
                    );
                }
            );

        $totalKelasAktif = (clone $queryKelasAktif)->count();

        /*
        |--------------------------------------------------------------------------
        | Penugasan guru pengampu aktif
        |--------------------------------------------------------------------------
        */

        $totalPenugasanGuru = PengampuMapel::query()
            ->where('status_aktif', true)
            ->whereHas(
                'kelasPeriode',
                function ($query) use ($periodeAktif) {
                    $query->where('status_aktif', true);

                    if ($periodeAktif) {
                        $query->where(
                            'id_periode_semester',
                            $periodeAktif->id_periode_semester
                        );
                    }
                }
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Rekap nilai yang dapat dilihat Kepala Sekolah
        |--------------------------------------------------------------------------
        */

        $statusSudahDivalidasi = [
            'Divalidasi Kepala Sekolah',
            'Siap Upload Blockchain',
            'Tercatat di Blockchain',
        ];

        $rekapKelas = RekapKelas::query()
            ->with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'kelasPeriode.waliKelas',
                'kurikulum',
                'kepalaSekolah',
                'raporSiswa',
            ])
            ->whereHas(
                'kelasPeriode',
                function ($query) use ($periodeAktif) {
                    $query->where('status_aktif', true);

                    if ($periodeAktif) {
                        $query->where(
                            'id_periode_semester',
                            $periodeAktif->id_periode_semester
                        );
                    }
                }
            )
            ->whereIn('status_rekap', [
                'Diverifikasi Kurikulum',
                'Divalidasi Kepala Sekolah',
                'Siap Upload Blockchain',
                'Tercatat di Blockchain',
            ])
            ->orderByDesc('id_rekap_kelas')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Card statistik validasi
        |--------------------------------------------------------------------------
        */

        $totalMenungguValidasi = $rekapKelas
            ->where(
                'status_rekap',
                'Diverifikasi Kurikulum'
            )
            ->count();

        $totalSudahDivalidasi = $rekapKelas
            ->whereIn(
                'status_rekap',
                $statusSudahDivalidasi
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Daftar kelas yang menunggu validasi
        |--------------------------------------------------------------------------
        */

        $kelasMenungguValidasi = $rekapKelas
            ->where(
                'status_rekap',
                'Diverifikasi Kurikulum'
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Data chart rata-rata nilai setiap kelas
        |--------------------------------------------------------------------------
        |
        | Rata-rata hanya diambil dari kelas yang sudah divalidasi,
        | karena data rapor siswa dibuat setelah validasi Kepala Sekolah.
        |
        */

        $rataRataKelas = $rekapKelas
            ->filter(function ($rekap) use ($statusSudahDivalidasi) {
                return in_array(
                    $rekap->status_rekap,
                    $statusSudahDivalidasi,
                    true
                );
            })
            ->map(function ($rekap) {
                $namaKelas =
                    $rekap->kelasPeriode?->kelas?->nama_kelas
                    ?? '-';

                $semester =
                    $rekap->kelasPeriode
                        ?->periodeSemester
                        ?->semester
                    ?? '-';

                $rataRata = $rekap->raporSiswa->isNotEmpty()
                    ? round(
                        (float) $rekap->raporSiswa
                            ->avg('rata_rata'),
                        2
                    )
                    : 0;

                return [
                    'label' =>
                        $namaKelas . ' · ' . $semester,

                    'rata_rata' =>
                        $rataRata,
                ];
            })
            ->sortBy('label')
            ->values();

        $chartKelasLabels = $rataRataKelas
            ->pluck('label')
            ->all();

        $chartRataRataKelas = $rataRataKelas
            ->pluck('rata_rata')
            ->map(function ($nilai) {
                return (float) $nilai;
            })
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Data chart status validasi
        |--------------------------------------------------------------------------
        |
        | Tidak menyertakan status Dikembalikan.
        |
        */

        $chartStatusLabels = [
            'Menunggu Validasi',
            'Sudah Divalidasi',
        ];

        $chartStatusValues = [
            $totalMenungguValidasi,
            $totalSudahDivalidasi,
        ];

        return view('dashboard.kepsek', [
            'periodeAktif' =>
                $periodeAktif,

            'totalPenugasanGuru' =>
                $totalPenugasanGuru,

            'totalKelasAktif' =>
                $totalKelasAktif,

            'totalMenungguValidasi' =>
                $totalMenungguValidasi,

            'totalSudahDivalidasi' =>
                $totalSudahDivalidasi,

            'kelasMenungguValidasi' =>
                $kelasMenungguValidasi,

            'chartKelasLabels' =>
                $chartKelasLabels,

            'chartRataRataKelas' =>
                $chartRataRataKelas,

            'chartStatusLabels' =>
                $chartStatusLabels,

            'chartStatusValues' =>
                $chartStatusValues,
        ]);
    }

    /**
     * Dashboard Wali Kelas.
     */
    public function wali()
    {
        /*
        |--------------------------------------------------------------------------
        | Periode semester aktif
        |--------------------------------------------------------------------------
        */

        $periodeAktif = PeriodeSemester::query()
            ->where('status_aktif', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Kelas periode yang menjadi tanggung jawab Wali Kelas
        |--------------------------------------------------------------------------
        */

        $kelasPeriode = KelasPeriode::query()
            ->with([
                'kelas',
                'periodeSemester',

                'rekapKelas.arsipIpfsKelas',
                'rekapKelas.arsipBlockchainKelas',
            ])
            ->where('id_wali_kelas', Auth::id())
            ->where('status_aktif', true)
            ->when(
                $periodeAktif,
                function ($query) use ($periodeAktif) {
                    $query->where(
                        'id_periode_semester',
                        $periodeAktif->id_periode_semester
                    );
                }
            )
            ->orderBy('id_kelas')
            ->get();

        $idKelasPeriode = $kelasPeriode
            ->pluck('id_kelas_periode')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Jumlah siswa aktif
        |--------------------------------------------------------------------------
        */

        $totalSiswa = $idKelasPeriode->isNotEmpty()
            ? AnggotaKelas::query()
                ->whereIn(
                    'id_kelas_periode',
                    $idKelasPeriode
                )
                ->where('status_anggota', 'Aktif')
                ->distinct()
                ->count('id_siswa')
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Rekap kelas milik Wali Kelas
        |--------------------------------------------------------------------------
        */

        $rekapKelas = $kelasPeriode
            ->pluck('rekapKelas')
            ->filter()
            ->values();

        $idRekapKelas = $rekapKelas
            ->pluck('id_rekap_kelas')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Rapor siswa beserta arsip PDF dan IPFS
        |--------------------------------------------------------------------------
        */

        $daftarRapor = $idRekapKelas->isNotEmpty()
            ? RaporSiswa::query()
                ->with([
                    'siswa',
                    'arsipRaporSiswa',
                ])
                ->whereIn(
                    'id_rekap_kelas',
                    $idRekapKelas
                )
                ->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | Card statistik
        |--------------------------------------------------------------------------
        */

        $totalRapor = $daftarRapor->count();

        $totalPdfTersedia = $daftarRapor
            ->filter(function ($rapor) {
                return $rapor
                    ->arsipRaporSiswa
                    ?->status_pdf === 'Tersedia';
            })
            ->count();

        $totalIpfsBerhasil = $daftarRapor
            ->filter(function ($rapor) {
                $arsip = $rapor->arsipRaporSiswa;

                return
                    $arsip?->status_ipfs === 'Berhasil' &&
                    filled($arsip->cid_ipfs);
            })
            ->count();

        /*
        * Blockchain dicatat pada tingkat manifest kelas.
        * Satu transaksi blockchain melindungi satu paket rapor kelas.
        */
        $rekapTercatatBlockchain = $rekapKelas
            ->filter(function ($rekap) {
                return
                    $rekap->status_rekap ===
                        'Tercatat di Blockchain' ||

                    filled(
                        $rekap
                            ->arsipBlockchainKelas
                            ?->transaction_hash
                    );
            })
            ->values();

        $totalKelasBlockchain = $rekapTercatatBlockchain
            ->count();

        /*
        * Menghitung dokumen rapor yang sudah termasuk di dalam
        * manifest kelas yang tercatat di blockchain.
        */
        $totalDokumenBlockchain = $rekapTercatatBlockchain
            ->sum(function ($rekap) use ($daftarRapor) {
                return $daftarRapor
                    ->where(
                        'id_rekap_kelas',
                        $rekap->id_rekap_kelas
                    )
                    ->count();
            });

        /*
        |--------------------------------------------------------------------------
        | Ringkasan proses setiap kelas
        |--------------------------------------------------------------------------
        */

        $ringkasanKelas = $kelasPeriode
            ->map(function ($kelasItem) use ($daftarRapor) {
                $rekap = $kelasItem->rekapKelas;

                $raporKelas = $rekap
                    ? $daftarRapor
                        ->where(
                            'id_rekap_kelas',
                            $rekap->id_rekap_kelas
                        )
                        ->values()
                    : collect();

                $jumlahRapor = $raporKelas->count();

                $jumlahPdf = $raporKelas
                    ->filter(function ($rapor) {
                        return $rapor
                            ->arsipRaporSiswa
                            ?->status_pdf === 'Tersedia';
                    })
                    ->count();

                $jumlahIpfs = $raporKelas
                    ->filter(function ($rapor) {
                        $arsip = $rapor->arsipRaporSiswa;

                        return
                            $arsip?->status_ipfs === 'Berhasil' &&
                            filled($arsip->cid_ipfs);
                    })
                    ->count();

                $manifestBerhasil =
                    $rekap?->arsipIpfsKelas?->status_ipfs
                        === 'Berhasil' &&

                    filled(
                        $rekap
                            ?->arsipIpfsKelas
                            ?->cid_manifest
                    );

                $blockchainTercatat =
                    $rekap?->status_rekap
                        === 'Tercatat di Blockchain' ||

                    filled(
                        $rekap
                            ?->arsipBlockchainKelas
                            ?->transaction_hash
                    );

                /*
                * Status proses utama.
                */
                if ($blockchainTercatat) {
                    $status = 'Tercatat Blockchain';
                    $statusClass = 'success';
                } elseif ($manifestBerhasil) {
                    $status = 'Siap ke Blockchain';
                    $statusClass = 'purple';
                } elseif (
                    $jumlahRapor > 0 &&
                    $jumlahIpfs === $jumlahRapor
                ) {
                    $status = 'Menunggu Manifest';
                    $statusClass = 'info';
                } elseif ($jumlahIpfs > 0) {
                    $status = 'Proses Upload IPFS';
                    $statusClass = 'warning';
                } elseif (
                    $jumlahRapor > 0 &&
                    $jumlahPdf === $jumlahRapor
                ) {
                    $status = 'PDF Siap';
                    $statusClass = 'info';
                } elseif ($jumlahPdf > 0) {
                    $status = 'Proses Generate PDF';
                    $statusClass = 'warning';
                } elseif (
                    $rekap?->status_rekap
                    === 'Siap Upload Blockchain'
                ) {
                    $status = 'Perlu Generate PDF';
                    $statusClass = 'warning';
                } elseif ($rekap) {
                    $status = $rekap->status_rekap;
                    $statusClass = 'gray';
                } else {
                    $status = 'Menunggu Nilai Final';
                    $statusClass = 'gray';
                }

                return [
                    'id_kelas_periode' =>
                        $kelasItem->id_kelas_periode,

                    'id_rekap_kelas' =>
                        $rekap?->id_rekap_kelas,

                    'kode_rekap' =>
                        $rekap?->kode_rekap ?? '-',

                    'nama_kelas' =>
                        $kelasItem->kelas?->nama_kelas ?? '-',

                    'tahun_ajaran' =>
                        $kelasItem
                            ->periodeSemester
                            ?->tahun_ajaran ?? '-',

                    'semester' =>
                        $kelasItem
                            ->periodeSemester
                            ?->semester ?? '-',

                    'status_rekap' =>
                        $rekap?->status_rekap
                        ?? 'Belum Ada Rekap',

                    'jumlah_siswa' =>
                        (int) (
                            $rekap?->jumlah_siswa ?? 0
                        ),

                    'jumlah_rapor' =>
                        $jumlahRapor,

                    'jumlah_pdf' =>
                        $jumlahPdf,

                    'jumlah_ipfs' =>
                        $jumlahIpfs,

                    'manifest_berhasil' =>
                        $manifestBerhasil,

                    'cid_manifest' =>
                        $rekap
                            ?->arsipIpfsKelas
                            ?->cid_manifest,

                    'blockchain_tercatat' =>
                        $blockchainTercatat,

                    'transaction_hash' =>
                        $rekap
                            ?->arsipBlockchainKelas
                            ?->transaction_hash,

                    'status' =>
                        $status,

                    'status_class' =>
                        $statusClass,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Chart progres arsip
        |--------------------------------------------------------------------------
        */

        $chartProgresLabels = [
            'Total Rapor',
            'PDF Tersedia',
            'IPFS Berhasil',
            'Blockchain',
        ];

        $chartProgresValues = [
            $totalRapor,
            $totalPdfTersedia,
            $totalIpfsBerhasil,
            $totalDokumenBlockchain,
        ];

        /*
        |--------------------------------------------------------------------------
        | Chart posisi terakhir dokumen
        |--------------------------------------------------------------------------
        |
        | Setiap dokumen hanya masuk ke satu kategori agar total doughnut
        | tidak melebihi jumlah rapor.
        |
        */

        $jumlahBelumPdf = max(
            $totalRapor - $totalPdfTersedia,
            0
        );

        $jumlahHanyaPdf = max(
            $totalPdfTersedia - $totalIpfsBerhasil,
            0
        );

        $jumlahHanyaIpfs = max(
            $totalIpfsBerhasil - $totalDokumenBlockchain,
            0
        );

        $chartStatusLabels = [
            'Belum PDF',
            'PDF Tersedia',
            'Sudah di IPFS',
            'Blockchain',
        ];

        $chartStatusValues = [
            $jumlahBelumPdf,
            $jumlahHanyaPdf,
            $jumlahHanyaIpfs,
            $totalDokumenBlockchain,
        ];

        return view('dashboard.wali', [
            'periodeAktif' =>
                $periodeAktif,

            'totalSiswa' =>
                $totalSiswa,

            'totalRapor' =>
                $totalRapor,

            'totalPdfTersedia' =>
                $totalPdfTersedia,

            'totalIpfsBerhasil' =>
                $totalIpfsBerhasil,

            'totalKelasBlockchain' =>
                $totalKelasBlockchain,

            'totalDokumenBlockchain' =>
                $totalDokumenBlockchain,

            'ringkasanKelas' =>
                $ringkasanKelas,

            'chartProgresLabels' =>
                $chartProgresLabels,

            'chartProgresValues' =>
                $chartProgresValues,

            'chartStatusLabels' =>
                $chartStatusLabels,

            'chartStatusValues' =>
                $chartStatusValues,
        ]);
    }

    /**
     * Dashboard Siswa.
     */
    public function siswa()
    {
        /*
        |--------------------------------------------------------------------------
        | Mengambil seluruh rapor final milik siswa
        |--------------------------------------------------------------------------
        */

        $daftarRapor = RaporSiswa::query()
            ->with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'rekapKelas.arsipBlockchainKelas',
                'arsipRaporSiswa',
            ])
            ->where('id_siswa', Auth::id())
            ->where('status_rapor', 'Final')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Mengurutkan rapor berdasarkan tahun ajaran dan semester
        |--------------------------------------------------------------------------
        */

        $daftarRapor = $daftarRapor
            ->sortBy(function ($rapor) {
                $tahunAjaran = (string) (
                    $rapor
                        ->kelasPeriode
                        ?->periodeSemester
                        ?->tahun_ajaran
                    ?? '0000'
                );

                preg_match(
                    '/\d{4}/',
                    $tahunAjaran,
                    $hasilTahun
                );

                $tahunAwal = isset($hasilTahun[0])
                    ? (int) $hasilTahun[0]
                    : 0;

                $semester = strtolower(
                    (string) (
                        $rapor
                            ->kelasPeriode
                            ?->periodeSemester
                            ?->semester
                        ?? ''
                    )
                );

                $urutanSemester = (
                    str_contains($semester, 'genap') ||
                    $semester === '2'
                ) ? 2 : 1;

                return sprintf(
                    '%04d-%d-%010d',
                    $tahunAwal,
                    $urutanSemester,
                    $rapor->id_rapor_siswa
                );
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Rapor terbaru
        |--------------------------------------------------------------------------
        */

        $raporTerbaru = $daftarRapor->last();

        $kelasTerbaru =
            $raporTerbaru
                ?->kelasPeriode
                ?->kelas;

        $periodeTerbaru =
            $raporTerbaru
                ?->kelasPeriode
                ?->periodeSemester;

        $namaKelasTerbaru =
            $kelasTerbaru?->nama_kelas ?? '-';

        $tahunAjaranTerbaru =
            $periodeTerbaru?->tahun_ajaran ?? '-';

        $semesterTerbaru =
            $periodeTerbaru?->semester ?? '-';

        $rataRataTerbaru = $raporTerbaru
            ? round((float) $raporTerbaru->rata_rata, 2)
            : 0;

        $statusRaporTerbaru =
            $raporTerbaru?->status_rapor
            ?? 'Belum Tersedia';

        /*
        |--------------------------------------------------------------------------
        | Status blockchain rapor terbaru
        |--------------------------------------------------------------------------
        */

        $arsipBlockchain =
            $raporTerbaru
                ?->rekapKelas
                ?->arsipBlockchainKelas;

        $blockchainTercatat =
            filled($arsipBlockchain?->transaction_hash);

        $statusBlockchain = $blockchainTercatat
            ? 'Terverifikasi'
            : 'Belum Tercatat';

        /*
        |--------------------------------------------------------------------------
        | Nilai mata pelajaran pada rapor terbaru
        |--------------------------------------------------------------------------
        */

        $nilaiTerbaru = collect();

        if ($raporTerbaru) {
            $nilaiTerbaru = NilaiMapel::query()
                ->with([
                    'pengampuMapel.mataPelajaran',
                ])
                ->where('id_siswa', Auth::id())
                ->where('status_nilai', 'Dikirim')
                ->whereHas(
                    'pengampuMapel',
                    function ($query) use ($raporTerbaru) {
                        $query
                            ->where(
                                'id_kelas_periode',
                                $raporTerbaru->id_kelas_periode
                            )
                            ->where('status_aktif', true);
                    }
                )
                ->get()
                ->sortBy(function ($nilai) {
                    return strtolower(
                        $nilai
                            ->pengampuMapel
                            ?->mataPelajaran
                            ?->nama_mata_pelajaran
                        ?? ''
                    );
                })
                ->values();
        }

        /*
        |--------------------------------------------------------------------------
        | Data chart nilai mata pelajaran
        |--------------------------------------------------------------------------
        */

        $chartMapelLabels = $nilaiTerbaru
            ->map(function ($nilai) {
                return $nilai
                    ->pengampuMapel
                    ?->mataPelajaran
                    ?->nama_mata_pelajaran
                    ?? 'Mata Pelajaran';
            })
            ->all();

        $chartNilaiMapel = $nilaiTerbaru
            ->map(function ($nilai) {
                return round(
                    (float) $nilai->nilai_akhir,
                    2
                );
            })
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Fungsi membaca tingkat kelas
        |--------------------------------------------------------------------------
        |
        | Mendukung tingkat 7, 8, 9 maupun penulisan VII, VIII, IX.
        |
        */

        $ambilTingkatKelas = function ($kelas) {
            $tingkat = trim(
                (string) ($kelas?->tingkat ?? '')
            );

            $namaKelas = strtoupper(
                trim(
                    (string) ($kelas?->nama_kelas ?? '')
                )
            );

            $sumber = strtoupper(
                $tingkat . ' ' . $namaKelas
            );

            if (
                preg_match(
                    '/(?:^|\D)(7|8|9)(?:\D|$)/',
                    $sumber,
                    $hasil
                )
            ) {
                return (int) $hasil[1];
            }

            /*
            * Urutan VIII harus diperiksa sebelum VII,
            * karena tulisan VIII juga mengandung VII.
            */
            $tingkatRomawi = [
                'VIII' => 8,
                'VII' => 7,
                'IX' => 9,
            ];

            foreach (
                $tingkatRomawi as $romawi => $angka
            ) {
                if (str_contains($sumber, $romawi)) {
                    return $angka;
                }
            }

            return $tingkat !== ''
                ? $tingkat
                : ($namaKelas !== '' ? $namaKelas : '-');
        };

        /*
        |--------------------------------------------------------------------------
        | Data chart perkembangan rata-rata
        |--------------------------------------------------------------------------
        |
        | Label dibuat dua baris:
        | Kelas 7
        | Semester 1
        |
        | Chart.js otomatis menampilkan array label sebagai teks dua baris.
        |
        */

        $chartPerkembanganLabels = $daftarRapor
            ->map(function ($rapor) use ($ambilTingkatKelas) {
                $kelas =
                    $rapor
                        ->kelasPeriode
                        ?->kelas;

                $tingkat = $ambilTingkatKelas($kelas);

                $semester = strtolower(
                    (string) (
                        $rapor
                            ->kelasPeriode
                            ?->periodeSemester
                            ?->semester
                        ?? ''
                    )
                );

                $nomorSemester = (
                    str_contains($semester, 'genap') ||
                    $semester === '2'
                ) ? 2 : 1;

                return [
                    'Kelas ' . $tingkat,
                    'Semester ' . $nomorSemester,
                ];
            })
            ->all();

        $chartPerkembanganNilai = $daftarRapor
            ->map(function ($rapor) {
                return round(
                    (float) $rapor->rata_rata,
                    2
                );
            })
            ->all();

        /*
        |--------------------------------------------------------------------------
        | Riwayat rapor untuk tabel
        |--------------------------------------------------------------------------
        */

        $riwayatRapor = $daftarRapor
            ->reverse()
            ->values();

        return view('dashboard.siswa', [
            'raporTerbaru' =>
                $raporTerbaru,

            'namaKelasTerbaru' =>
                $namaKelasTerbaru,

            'tahunAjaranTerbaru' =>
                $tahunAjaranTerbaru,

            'semesterTerbaru' =>
                $semesterTerbaru,

            'rataRataTerbaru' =>
                $rataRataTerbaru,

            'statusRaporTerbaru' =>
                $statusRaporTerbaru,

            'statusBlockchain' =>
                $statusBlockchain,

            'blockchainTercatat' =>
                $blockchainTercatat,

            'nilaiTerbaru' =>
                $nilaiTerbaru,

            'riwayatRapor' =>
                $riwayatRapor,

            'chartMapelLabels' =>
                $chartMapelLabels,

            'chartNilaiMapel' =>
                $chartNilaiMapel,

            'chartPerkembanganLabels' =>
                $chartPerkembanganLabels,

            'chartPerkembanganNilai' =>
                $chartPerkembanganNilai,
        ]);
    }
}