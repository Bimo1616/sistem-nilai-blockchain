<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\KenaikanKelas;
use App\Models\PeriodeSemester;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KenaikanKelasController extends Controller
{
    public function index(): View
    {
        $daftarKelas = KelasPeriode::with([
                'kelas',
                'periodeSemester',
                'rekapKelas.arsipBlockchainKelas',
            ])
            ->where('id_wali_kelas', Auth::id())
            ->orderByDesc('id_periode_semester')
            ->orderBy('id_kelas')
            ->get();

        $idKelas = $daftarKelas->pluck('id_kelas_periode');

        $statusDraft = KenaikanKelas::query()
            ->selectRaw('id_kelas_periode_asal, COUNT(*) as jumlah_draft')
            ->whereIn('id_kelas_periode_asal', $idKelas)
            ->where('status_kenaikan', 'Naik Kelas')
            ->where('status_proses', 'Draft')
            ->groupBy('id_kelas_periode_asal')
            ->pluck('jumlah_draft', 'id_kelas_periode_asal');

        $statusFinal = KenaikanKelas::query()
            ->selectRaw('id_kelas_periode_asal, COUNT(*) as jumlah_final')
            ->whereIn('id_kelas_periode_asal', $idKelas)
            ->where('status_kenaikan', 'Naik Kelas')
            ->where('status_proses', 'Difinalisasi')
            ->groupBy('id_kelas_periode_asal')
            ->pluck('jumlah_final', 'id_kelas_periode_asal');

        return view('wali.kenaikan-kelas.index', compact(
            'daftarKelas',
            'statusDraft',
            'statusFinal'
        ));
    }

    public function show(KelasPeriode $kelasPeriode): View|RedirectResponse
    {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'waliKelas',
            'rekapKelas.arsipBlockchainKelas',
        ]);

        $this->pastikanWaliBerhak($kelasPeriode);

        if ($pesan = $this->alasanBelumBisaNaikKelas($kelasPeriode)) {
            return redirect()
                ->route('wali.kenaikan-kelas.index')
                ->withErrors(['kenaikan_kelas' => $pesan]);
        }

        $periodeTujuan = $this->cariPeriodeTujuan($kelasPeriode);
        $tingkatTujuan = (int) $kelasPeriode->kelas->tingkat + 1;
        $kelasTujuan = $this->ambilKelasTujuanValid($kelasPeriode);
        $siswa = $this->ambilSiswaAktif($kelasPeriode)
            ->sortBy(fn (AnggotaKelas $anggota) => strtolower($anggota->siswa->nama ?? ''))
            ->values();

        $draft = KenaikanKelas::with('kelasPeriodeTujuan.kelas')
            ->where('id_kelas_periode_asal', $kelasPeriode->id_kelas_periode)
            ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
            ->get()
            ->keyBy('id_siswa');

        $sudahFinal = $siswa->isNotEmpty()
            && $draft->count() === $siswa->count()
            && $draft->every(
                fn (KenaikanKelas $item) => $item->status_proses === 'Difinalisasi'
            );

        $jumlahTerpilih = $draft
            ->filter(fn (KenaikanKelas $item) => filled($item->id_kelas_periode_tujuan))
            ->count();

        $jumlahBelumTerpilih = max(0, $siswa->count() - $jumlahTerpilih);
        $semuaTerpilih = $siswa->isNotEmpty()
            && $jumlahTerpilih === $siswa->count();

        $ringkasanTujuan = $kelasTujuan->map(function (KelasPeriode $tujuan) use ($draft) {
            return [
                'kelas' => $tujuan,
                'jumlah' => $draft
                    ->where('id_kelas_periode_tujuan', $tujuan->id_kelas_periode)
                    ->count(),
            ];
        });

        $keanggotaanPeriodeTujuan = $this->ambilKeanggotaanPeriodeTujuan(
            $periodeTujuan,
            $siswa->pluck('id_siswa')
        );

        $konflikPenempatan = $this->cariKonflikPenempatan(
            $siswa,
            $draft,
            $keanggotaanPeriodeTujuan
        );

        $jumlahKonflik = $konflikPenempatan->count();
        $bolehFinalisasi = $semuaTerpilih
            && $kelasTujuan->isNotEmpty()
            && $jumlahKonflik === 0
            && !$sudahFinal;

        return view('wali.kenaikan-kelas.show', compact(
            'kelasPeriode',
            'periodeTujuan',
            'kelasTujuan',
            'siswa',
            'draft',
            'sudahFinal',
            'jumlahTerpilih',
            'jumlahBelumTerpilih',
            'semuaTerpilih',
            'ringkasanTujuan',
            'tingkatTujuan',
            'keanggotaanPeriodeTujuan',
            'konflikPenempatan',
            'jumlahKonflik',
            'bolehFinalisasi'
        ));
    }

    public function simpanDraft(
        Request $request,
        KelasPeriode $kelasPeriode
    ): RedirectResponse {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'rekapKelas.arsipBlockchainKelas',
        ]);

        $this->pastikanWaliBerhak($kelasPeriode);
        $this->pastikanDapatDiproses($kelasPeriode);

        $siswa = $this->ambilSiswaAktif($kelasPeriode);
        $kelasTujuan = $this->ambilKelasTujuanValid($kelasPeriode);

        if ($kelasTujuan->isEmpty()) {
            return back()->withErrors([
                'kenaikan_kelas' => 'Belum ada Kelas Periode tujuan untuk tingkat berikutnya. Admin harus menyiapkan kelas pada semester Ganjil tahun ajaran berikutnya terlebih dahulu.',
            ]);
        }

        $request->validate([
            'penempatan' => ['nullable', 'array'],
            'penempatan.*' => ['nullable', 'integer'],
        ]);

        $penempatan = collect($request->input('penempatan', []));
        $idSiswaValid = $siswa->pluck('id_siswa')->map(fn ($id) => (int) $id);
        $idTujuanValid = $kelasTujuan->pluck('id_kelas_periode')->map(fn ($id) => (int) $id);

        foreach ($penempatan as $idSiswa => $idTujuan) {
            if (!$idSiswaValid->contains((int) $idSiswa)) {
                throw ValidationException::withMessages([
                    'penempatan' => 'Terdapat siswa yang bukan anggota aktif kelas asal.',
                ]);
            }

            if (filled($idTujuan) && !$idTujuanValid->contains((int) $idTujuan)) {
                throw ValidationException::withMessages([
                    'penempatan' => 'Terdapat kelas tujuan yang tidak valid untuk kenaikan kelas ini.',
                ]);
            }
        }

        DB::transaction(function () use ($kelasPeriode, $siswa, $penempatan) {
            $dataKenaikanTerkunci = KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->lockForUpdate()
                ->get();

            $sudahFinal = $dataKenaikanTerkunci
                ->contains(fn (KenaikanKelas $item) => $item->status_proses === 'Difinalisasi');

            if ($sudahFinal) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' => 'Kenaikan kelas sudah difinalisasi dan tidak dapat diubah lagi.',
                ]);
            }

            foreach ($siswa as $anggota) {
                $idTujuan = $penempatan->get((string) $anggota->id_siswa)
                    ?? $penempatan->get($anggota->id_siswa);

                if (blank($idTujuan)) {
                    KenaikanKelas::where([
                        'id_siswa' => $anggota->id_siswa,
                        'id_kelas_periode_asal' => $kelasPeriode->id_kelas_periode,
                        'status_proses' => 'Draft',
                    ])->delete();

                    continue;
                }

                KenaikanKelas::updateOrCreate(
                    [
                        'id_siswa' => $anggota->id_siswa,
                        'id_kelas_periode_asal' => $kelasPeriode->id_kelas_periode,
                    ],
                    [
                        'id_kelas_periode_tujuan' => (int) $idTujuan,
                        'status_kenaikan' => 'Naik Kelas',
                        'status_proses' => 'Draft',
                        'keterangan' => null,
                        'diproses_oleh' => Auth::id(),
                        'diproses_pada' => now(),
                        'difinalisasi_oleh' => null,
                        'difinalisasi_pada' => null,
                    ]
                );
            }
        });

        return back()->with(
            'success',
            'Draft pembagian kenaikan kelas berhasil disimpan. Draft masih dapat diubah sampai seluruh siswa terpilih dan proses difinalisasi.'
        );
    }

    public function finalisasi(KelasPeriode $kelasPeriode): RedirectResponse
    {
        $kelasPeriode->load([
            'kelas',
            'periodeSemester',
            'rekapKelas.arsipBlockchainKelas',
        ]);

        $this->pastikanWaliBerhak($kelasPeriode);
        $this->pastikanDapatDiproses($kelasPeriode);

        $siswa = $this->ambilSiswaAktif($kelasPeriode);
        $kelasTujuan = $this->ambilKelasTujuanValid($kelasPeriode);
        $periodeTujuan = $this->cariPeriodeTujuan($kelasPeriode);

        if ($siswa->isEmpty()) {
            return back()->withErrors([
                'kenaikan_kelas' => 'Tidak ada siswa aktif pada kelas asal.',
            ]);
        }

        if (!$periodeTujuan || $kelasTujuan->isEmpty()) {
            return back()->withErrors([
                'kenaikan_kelas' => 'Belum ada kelas tujuan yang valid pada semester Ganjil tahun ajaran berikutnya.',
            ]);
        }

        DB::transaction(function () use (
            $kelasPeriode,
            $siswa,
            $kelasTujuan,
            $periodeTujuan
        ) {
            KelasPeriode::whereKey($kelasPeriode->id_kelas_periode)
                ->lockForUpdate()
                ->firstOrFail();

            $draft = KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->lockForUpdate()
                ->get();

            if ($draft->where('status_proses', 'Difinalisasi')->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' => 'Kenaikan kelas ini sudah pernah difinalisasi.',
                ]);
            }

            if ($draft->count() !== $siswa->count()) {
                throw ValidationException::withMessages([
                    'kenaikan_kelas' => 'Semua siswa wajib mendapatkan satu kelas tujuan sebelum finalisasi.',
                ]);
            }

            $idTujuanValid = $kelasTujuan
                ->pluck('id_kelas_periode')
                ->map(fn ($id) => (int) $id);

            foreach ($draft as $item) {
                if (
                    blank($item->id_kelas_periode_tujuan)
                    || !$idTujuanValid->contains((int) $item->id_kelas_periode_tujuan)
                ) {
                    throw ValidationException::withMessages([
                        'kenaikan_kelas' => 'Terdapat draft siswa dengan kelas tujuan yang tidak valid.',
                    ]);
                }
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

            $konflik = collect();

            foreach ($draft as $item) {
                $existing = $keanggotaanPeriodeTujuan->get($item->id_siswa, collect());

                if ($existing->isEmpty()) {
                    continue;
                }

                $sesuaiDraft = $existing->contains(
                    fn (AnggotaKelas $anggota) =>
                        (int) $anggota->id_kelas_periode
                        === (int) $item->id_kelas_periode_tujuan
                );

                if ($existing->count() > 1 || !$sesuaiDraft) {
                    $konflik->push($existing->first());
                }
            }

            if ($konflik->isNotEmpty()) {
                $nama = $konflik
                    ->map(function (AnggotaKelas $item) {
                        $namaSiswa = $item->siswa->nama ?? ('ID ' . $item->id_siswa);
                        $kelas = $item->kelasPeriode?->kelas?->nama_kelas ?? '-';

                        return $namaSiswa . ' (sudah di ' . $kelas . ')';
                    })
                    ->unique()
                    ->take(5)
                    ->implode(', ');

                throw ValidationException::withMessages([
                    'kenaikan_kelas' => 'Finalisasi dibatalkan karena ada siswa yang sudah aktif pada kelas lain di periode tujuan: ' . $nama . '. Sesuaikan draft dengan kelas yang sudah ada atau minta Admin memperbaiki keanggotaan periode tujuan terlebih dahulu.',
                ]);
            }

            foreach ($draft as $item) {
                $existing = $keanggotaanPeriodeTujuan->get($item->id_siswa, collect());

                if ($existing->isNotEmpty()) {
                    // Sudah berada pada kelas yang sama dengan draft; tidak perlu insert ulang.
                    continue;
                }

                AnggotaKelas::create([
                    'id_kelas_periode' => $item->id_kelas_periode_tujuan,
                    'id_siswa' => $item->id_siswa,
                    'status_anggota' => 'Aktif',
                ]);
            }

            KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->update([
                    'status_proses' => 'Difinalisasi',
                    'difinalisasi_oleh' => Auth::id(),
                    'difinalisasi_pada' => now(),
                    'updated_at' => now(),
                ]);

            KelasPeriode::whereKey($kelasPeriode->id_kelas_periode)
                ->update([
                    'status_siklus' => 'Arsip',
                    'jenis_arsip' => 'Kenaikan Kelas',
                    'diarsipkan_pada' => $kelasPeriode->diarsipkan_pada ?: now(),
                    'updated_at' => now(),
                ]);
        });

        return back()->with(
            'success',
            'Kenaikan kelas berhasil difinalisasi. Seluruh siswa sudah masuk ke kelas tujuan pada periode berikutnya. Kelas asal tetap tersimpan sebagai Arsip Kenaikan Kelas dan tidak dapat diubah.'
        );
    }

    private function pastikanWaliBerhak(KelasPeriode $kelasPeriode): void
    {
        if ((int) $kelasPeriode->id_wali_kelas !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
    }

    private function alasanBelumBisaNaikKelas(KelasPeriode $kelasPeriode): ?string
    {
        if (($kelasPeriode->periodeSemester->semester ?? null) !== 'Genap') {
            return 'Kenaikan kelas hanya diproses dari semester Genap ke semester Ganjil tahun ajaran berikutnya.';
        }

        if ((int) ($kelasPeriode->kelas->tingkat ?? 0) >= 9) {
            return 'Kelas 9 tidak menggunakan fitur kenaikan kelas. Kelas 9 akan memakai alur Kelulusan.';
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
            return 'Kenaikan kelas baru dapat dibuka setelah rapor kelas tercatat di blockchain dan transaksi berstatus Berhasil.';
        }

        return null;
    }

    private function pastikanDapatDiproses(KelasPeriode $kelasPeriode): void
    {
        if ($pesan = $this->alasanBelumBisaNaikKelas($kelasPeriode)) {
            throw ValidationException::withMessages([
                'kenaikan_kelas' => $pesan,
            ]);
        }
    }

    private function cariPeriodeTujuan(KelasPeriode $kelasPeriode): ?PeriodeSemester
    {
        $tahunAjaran = trim((string) ($kelasPeriode->periodeSemester->tahun_ajaran ?? ''));

        if (preg_match('/^(\d{4})\s*\/\s*(\d{4})$/', $tahunAjaran, $match)) {
            $tahunKedua = (int) $match[2];
            $tahunTujuan = $tahunKedua . '/' . ($tahunKedua + 1);

            $periode = PeriodeSemester::query()
                ->where('tahun_ajaran', $tahunTujuan)
                ->where('semester', 'Ganjil')
                ->first();

            if ($periode) {
                return $periode;
            }
        }

        // Fallback untuk data lama yang format tahun ajarannya tidak standar.
        $tanggalAcuan = $kelasPeriode->periodeSemester->tanggal_mulai;

        return PeriodeSemester::query()
            ->where('semester', 'Ganjil')
            ->when(
                $tanggalAcuan,
                fn ($query) => $query->where('tanggal_mulai', '>', $tanggalAcuan)
            )
            ->orderBy('tanggal_mulai')
            ->first();
    }

    private function ambilSiswaAktif(KelasPeriode $kelasPeriode): Collection
    {
        return AnggotaKelas::with('siswa')
            ->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->orderBy('id_anggota_kelas')
            ->get();
    }

    private function ambilKelasTujuanValid(KelasPeriode $kelasPeriode): Collection
    {
        $periodeTujuan = $this->cariPeriodeTujuan($kelasPeriode);

        if (!$periodeTujuan) {
            return collect();
        }

        $tingkatTujuan = (int) $kelasPeriode->kelas->tingkat + 1;

        return KelasPeriode::with(['kelas', 'waliKelas'])
            ->where('id_periode_semester', $periodeTujuan->id_periode_semester)
            ->where('status_aktif', true)
            ->where('status_siklus', 'Aktif')
            ->whereHas('kelas', function ($query) use ($tingkatTujuan) {
                $query->where('tingkat', (string) $tingkatTujuan)
                    ->where('status_aktif', true);
            })
            ->get()
            ->sortBy(fn (KelasPeriode $item) => $item->kelas->nama_kelas ?? '')
            ->values();
    }

    private function ambilKeanggotaanPeriodeTujuan(
        ?PeriodeSemester $periodeTujuan,
        Collection $idSiswa
    ): Collection {
        if (!$periodeTujuan || $idSiswa->isEmpty()) {
            return collect();
        }

        return AnggotaKelas::with(['kelasPeriode.kelas'])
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

    private function cariKonflikPenempatan(
        Collection $siswa,
        Collection $draft,
        Collection $keanggotaanPeriodeTujuan
    ): Collection {
        $konflik = collect();

        foreach ($siswa as $anggota) {
            $idSiswa = (int) $anggota->id_siswa;
            $existing = $keanggotaanPeriodeTujuan->get($idSiswa, collect());
            $itemDraft = $draft->get($idSiswa);

            if ($existing->isEmpty() || !$itemDraft || blank($itemDraft->id_kelas_periode_tujuan)) {
                continue;
            }

            $sesuaiDraft = $existing->contains(
                fn (AnggotaKelas $item) =>
                    (int) $item->id_kelas_periode
                    === (int) $itemDraft->id_kelas_periode_tujuan
            );

            if ($existing->count() > 1 || !$sesuaiDraft) {
                $konflik->put($idSiswa, $existing);
            }
        }

        return $konflik;
    }
}
