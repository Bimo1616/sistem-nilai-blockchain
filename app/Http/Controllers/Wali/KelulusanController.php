<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\KelasPeriode;
use App\Models\KenaikanKelas;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KelulusanController extends Controller
{
    private const STATUS_KELULUSAN = ['Lulus', 'Pindah'];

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
            ->whereIn('status_kenaikan', self::STATUS_KELULUSAN)
            ->where('status_proses', 'Draft')
            ->groupBy('id_kelas_periode_asal')
            ->pluck('jumlah_draft', 'id_kelas_periode_asal');

        $statusFinal = KenaikanKelas::query()
            ->selectRaw('id_kelas_periode_asal, COUNT(*) as jumlah_final')
            ->whereIn('id_kelas_periode_asal', $idKelas)
            ->whereIn('status_kenaikan', self::STATUS_KELULUSAN)
            ->where('status_proses', 'Difinalisasi')
            ->groupBy('id_kelas_periode_asal')
            ->pluck('jumlah_final', 'id_kelas_periode_asal');

        return view('wali.kelulusan.index', compact(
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

        if ($pesan = $this->alasanBelumBisaKelulusan($kelasPeriode)) {
            return redirect()
                ->route('wali.kelulusan.index')
                ->withErrors(['kelulusan' => $pesan]);
        }

        $siswa = $this->ambilSiswaAktif($kelasPeriode);
        $proses = $this->ambilProsesKelulusan($kelasPeriode, $siswa);

        $jumlahLulus = $proses->where('status_kenaikan', 'Lulus')->count();
        $jumlahPindah = $proses->where('status_kenaikan', 'Pindah')->count();
        $jumlahDiproses = $proses->count();
        $jumlahBelumDiproses = max(0, $siswa->count() - $jumlahDiproses);

        $semuaDiproses = $siswa->isNotEmpty()
            && $jumlahDiproses === $siswa->count()
            && $proses->every(
                fn (KenaikanKelas $item) => in_array(
                    $item->status_kenaikan,
                    self::STATUS_KELULUSAN,
                    true
                ) && blank($item->id_kelas_periode_tujuan)
            );

        $sudahFinal = $semuaDiproses
            && $proses->every(
                fn (KenaikanKelas $item) => $item->status_proses === 'Difinalisasi'
            );

        $konflikStatusAkademik = $this->cariKonflikStatusAkademik(
            $siswa,
            $proses,
            $sudahFinal
        );

        $bolehFinalisasi = $semuaDiproses
            && !$sudahFinal
            && $konflikStatusAkademik->isEmpty();

        return view('wali.kelulusan.show', compact(
            'kelasPeriode',
            'siswa',
            'proses',
            'jumlahLulus',
            'jumlahPindah',
            'jumlahDiproses',
            'jumlahBelumDiproses',
            'semuaDiproses',
            'sudahFinal',
            'konflikStatusAkademik',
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

        $request->validate([
            'kelulusan' => ['nullable', 'array'],
            'kelulusan.*' => [
                'nullable',
                Rule::in(self::STATUS_KELULUSAN),
            ],
        ], [
            'kelulusan.*.in' => 'Status kelulusan hanya boleh Lulus atau Pindah.',
        ]);

        $pilihan = collect($request->input('kelulusan', []));
        $idSiswaValid = $siswa
            ->pluck('id_siswa')
            ->map(fn ($id) => (int) $id);

        foreach ($pilihan as $idSiswa => $status) {
            if (!$idSiswaValid->contains((int) $idSiswa)) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Terdapat siswa yang bukan anggota aktif kelas 9 ini.',
                ]);
            }

            if (filled($status) && !in_array($status, self::STATUS_KELULUSAN, true)) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Terdapat status kelulusan yang tidak valid.',
                ]);
            }
        }

        DB::transaction(function () use ($kelasPeriode, $siswa, $pilihan) {
            $terkunci = KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->lockForUpdate()
                ->get();

            if ($terkunci->contains(
                fn (KenaikanKelas $item) => $item->status_proses === 'Difinalisasi'
            )) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Kelulusan kelas ini sudah difinalisasi dan tidak dapat diubah lagi.',
                ]);
            }

            $prosesLain = $terkunci->first(function (KenaikanKelas $item) {
                return !in_array(
                    $item->status_kenaikan,
                    self::STATUS_KELULUSAN,
                    true
                );
            });

            if ($prosesLain) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Ditemukan proses akademik lain pada siswa kelas ini. Periksa tabel kenaikan_kelas sebelum menyimpan kelulusan.',
                ]);
            }

            foreach ($siswa as $anggota) {
                $status = $pilihan->get((string) $anggota->id_siswa)
                    ?? $pilihan->get($anggota->id_siswa);

                if (blank($status)) {
                    KenaikanKelas::where([
                            'id_siswa' => $anggota->id_siswa,
                            'id_kelas_periode_asal' => $kelasPeriode->id_kelas_periode,
                            'status_proses' => 'Draft',
                        ])
                        ->whereIn('status_kenaikan', self::STATUS_KELULUSAN)
                        ->delete();

                    continue;
                }

                KenaikanKelas::updateOrCreate(
                    [
                        'id_siswa' => $anggota->id_siswa,
                        'id_kelas_periode_asal' => $kelasPeriode->id_kelas_periode,
                    ],
                    [
                        'id_kelas_periode_tujuan' => null,
                        'status_kenaikan' => $status,
                        'status_proses' => 'Draft',
                        'keterangan' => $status === 'Lulus'
                            ? 'Kelulusan kelas 9'
                            : 'Pindah setelah kelas 9',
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
            'Draft kelulusan berhasil disimpan. Lengkapi seluruh siswa sebelum finalisasi.'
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

        if ($siswa->isEmpty()) {
            return back()->withErrors([
                'kelulusan' => 'Tidak ada siswa aktif pada kelas 9 yang dapat diproses.',
            ]);
        }

        DB::transaction(function () use ($kelasPeriode, $siswa) {
            KelasPeriode::whereKey($kelasPeriode->id_kelas_periode)
                ->lockForUpdate()
                ->firstOrFail();

            $proses = KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id_siswa');

            if ($proses->contains(
                fn (KenaikanKelas $item) => $item->status_proses === 'Difinalisasi'
            )) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Kelulusan kelas ini sudah pernah difinalisasi.',
                ]);
            }

            if ($proses->count() !== $siswa->count()) {
                throw ValidationException::withMessages([
                    'kelulusan' => 'Finalisasi ditolak. Seluruh siswa wajib mendapatkan status Lulus atau Pindah terlebih dahulu.',
                ]);
            }

            foreach ($siswa as $anggota) {
                $item = $proses->get($anggota->id_siswa);

                if (
                    !$item
                    || !in_array($item->status_kenaikan, self::STATUS_KELULUSAN, true)
                    || filled($item->id_kelas_periode_tujuan)
                ) {
                    throw ValidationException::withMessages([
                        'kelulusan' => 'Finalisasi ditolak karena terdapat data kelulusan yang tidak valid.',
                    ]);
                }

                $statusAkademik = $anggota->siswa?->status_akademik;

                if (
                    filled($statusAkademik)
                    && $statusAkademik !== 'Aktif'
                    && $statusAkademik !== $item->status_kenaikan
                ) {
                    throw ValidationException::withMessages([
                        'kelulusan' => 'Finalisasi dibatalkan karena status akademik ' . ($anggota->siswa?->nama ?? 'siswa') . ' sudah ' . $statusAkademik . ' dan tidak sesuai dengan draft.',
                    ]);
                }
            }

            $waktu = now();

            KenaikanKelas::where(
                    'id_kelas_periode_asal',
                    $kelasPeriode->id_kelas_periode
                )
                ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
                ->update([
                    'status_proses' => 'Difinalisasi',
                    'difinalisasi_oleh' => Auth::id(),
                    'difinalisasi_pada' => $waktu,
                    'updated_at' => $waktu,
                ]);

            foreach ($proses as $item) {
                Pengguna::whereKey($item->id_siswa)
                    ->where('role', 'Siswa')
                    ->update([
                        'status_akademik' => $item->status_kenaikan,
                        'updated_at' => $waktu,
                    ]);
            }

            KelasPeriode::whereKey($kelasPeriode->id_kelas_periode)
                ->update([
                    'status_siklus' => 'Arsip',
                    'jenis_arsip' => 'Kelulusan',
                    'diarsipkan_pada' => $kelasPeriode->diarsipkan_pada ?: $waktu,
                    'updated_at' => $waktu,
                ]);
        });

        return redirect()
            ->route('wali.kelulusan.show', $kelasPeriode->id_kelas_periode)
            ->with(
                'success',
                'Kelulusan berhasil difinalisasi. Siswa Lulus/Pindah tidak dibuatkan kelas tujuan. Kelas 9 tetap tersimpan sebagai Arsip Kelulusan beserta rapor, IPFS, dan blockchain.'
            );
    }

    private function pastikanWaliBerhak(KelasPeriode $kelasPeriode): void
    {
        if ((int) $kelasPeriode->id_wali_kelas !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
    }

    private function alasanBelumBisaKelulusan(KelasPeriode $kelasPeriode): ?string
    {
        if ((int) ($kelasPeriode->kelas->tingkat ?? 0) !== 9) {
            return 'Fitur kelulusan hanya tersedia untuk kelas tingkat 9.';
        }

        if (($kelasPeriode->periodeSemester->semester ?? null) !== 'Genap') {
            return 'Kelulusan hanya dapat diproses pada kelas 9 semester Genap.';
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
            return 'Kelulusan baru dapat diproses setelah rapor kelas tercatat di blockchain dan transaksi berstatus Berhasil.';
        }

        return null;
    }

    private function pastikanDapatDiproses(KelasPeriode $kelasPeriode): void
    {
        if ($pesan = $this->alasanBelumBisaKelulusan($kelasPeriode)) {
            throw ValidationException::withMessages([
                'kelulusan' => $pesan,
            ]);
        }
    }

    private function ambilSiswaAktif(KelasPeriode $kelasPeriode): Collection
    {
        return AnggotaKelas::with('siswa')
            ->where('id_kelas_periode', $kelasPeriode->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->orderBy('id_anggota_kelas')
            ->get()
            ->sortBy(fn (AnggotaKelas $item) => strtolower(
                $item->siswa->nama ?? ''
            ))
            ->values();
    }

    private function ambilProsesKelulusan(
        KelasPeriode $kelasPeriode,
        Collection $siswa
    ): Collection {
        if ($siswa->isEmpty()) {
            return collect();
        }

        return KenaikanKelas::query()
            ->where('id_kelas_periode_asal', $kelasPeriode->id_kelas_periode)
            ->whereIn('id_siswa', $siswa->pluck('id_siswa'))
            ->whereIn('status_kenaikan', self::STATUS_KELULUSAN)
            ->get()
            ->keyBy('id_siswa');
    }

    private function cariKonflikStatusAkademik(
        Collection $siswa,
        Collection $proses,
        bool $sudahFinal
    ): Collection {
        if ($sudahFinal) {
            return collect();
        }

        return $siswa->filter(function (AnggotaKelas $anggota) use ($proses) {
            $status = $anggota->siswa?->status_akademik;
            $draft = $proses->get($anggota->id_siswa);

            if (blank($status) || $status === 'Aktif') {
                return false;
            }

            return !$draft || $draft->status_kenaikan !== $status;
        })->values();
    }
}
