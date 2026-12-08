<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\NilaiMapel;
use App\Models\PengampuMapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class KelasMapelController extends Controller
{
    private const STATUS_REKAP_MENGUNCI = [
        'Menunggu Verifikasi Kurikulum',
        'Diverifikasi Kurikulum',
        'Divalidasi Kepala Sekolah',
        'Siap Upload Blockchain',
        'Tercatat di Blockchain',
    ];

    public function index()
    {
        $kelasMapel = PengampuMapel::with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'kelasPeriode.rekapKelas',
                'mataPelajaran',
                'nilaiMapel',
            ])
            ->where('id_guru', Auth::id())
            ->where('status_aktif', true)
            ->orderByDesc('id_pengampu_mapel')
            ->get();

        return view('guru.kelas-mapel.index', compact('kelasMapel'));
    }

    public function inputNilai(PengampuMapel $pengampuMapel)
    {
        $this->pastikanGuruBerhak($pengampuMapel);

        $pengampuMapel->load([
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'kelasPeriode.rekapKelas',
            'mataPelajaran',
        ]);

        $kelasTerkunci = $pengampuMapel->kelasPeriode?->sudahDiarsipkan() ?? false;
        $nilaiTerkunci = $kelasTerkunci || $this->nilaiSudahTerkunci($pengampuMapel);
        $alasanKunci = $nilaiTerkunci
            ? $this->alasanNilaiTerkunci($pengampuMapel, $kelasTerkunci)
            : null;

        $anggotaKelas = AnggotaKelas::with('siswa')
            ->where('id_kelas_periode', $pengampuMapel->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->orderBy('id_anggota_kelas')
            ->get();

        $nilaiMapel = NilaiMapel::where(
                'id_pengampu_mapel',
                $pengampuMapel->id_pengampu_mapel
            )
            ->get()
            ->keyBy('id_siswa');

        return view('guru.kelas-mapel.input-nilai', compact(
            'pengampuMapel',
            'anggotaKelas',
            'nilaiMapel',
            'kelasTerkunci',
            'nilaiTerkunci',
            'alasanKunci'
        ));
    }

    public function simpanNilai(Request $request, PengampuMapel $pengampuMapel)
    {
        $this->pastikanGuruBerhak($pengampuMapel);

        $pengampuMapel->loadMissing([
            'kelasPeriode.rekapKelas',
        ]);

        if ($pengampuMapel->kelasPeriode?->sudahDiarsipkan()) {
            return back()->withErrors([
                'nilai' => 'Kelas periode ini sudah menjadi arsip. Nilai hanya dapat dilihat dan tidak dapat diubah.',
            ]);
        }

        if ($this->nilaiSudahTerkunci($pengampuMapel)) {
            return back()->withErrors([
                'nilai' => $this->alasanNilaiTerkunci($pengampuMapel, false),
            ]);
        }

        $anggotaKelas = AnggotaKelas::with('siswa')
            ->where('id_kelas_periode', $pengampuMapel->id_kelas_periode)
            ->where('status_anggota', 'Aktif')
            ->orderBy('id_anggota_kelas')
            ->get()
            ->keyBy('id_siswa');

        $validator = Validator::make($request->all(), [
            'status_nilai' => ['required', 'in:Draft,Dikirim'],
            'nilai' => ['required', 'array'],
            'nilai.*' => ['array'],
            'nilai.*.nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uts' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.deskripsi' => ['nullable', 'string', 'max:2000'],
        ], [
            'status_nilai.required' => 'Tindakan penyimpanan tidak ditemukan.',
            'status_nilai.in' => 'Status nilai tidak valid.',
            'nilai.required' => 'Data nilai siswa tidak diterima oleh sistem.',
            'nilai.array' => 'Format data nilai siswa tidak valid.',
            'nilai.*.nilai_tugas.numeric' => 'Nilai tugas harus berupa angka.',
            'nilai.*.nilai_uts.numeric' => 'Nilai UTS harus berupa angka.',
            'nilai.*.nilai_uas.numeric' => 'Nilai UAS harus berupa angka.',
            'nilai.*.nilai_tugas.min' => 'Nilai tugas minimal 0.',
            'nilai.*.nilai_uts.min' => 'Nilai UTS minimal 0.',
            'nilai.*.nilai_uas.min' => 'Nilai UAS minimal 0.',
            'nilai.*.nilai_tugas.max' => 'Nilai tugas maksimal 100.',
            'nilai.*.nilai_uts.max' => 'Nilai UTS maksimal 100.',
            'nilai.*.nilai_uas.max' => 'Nilai UAS maksimal 100.',
            'nilai.*.deskripsi.max' => 'Capaian Kompetensi maksimal 2000 karakter.',
        ]);

        $validator->after(function ($validator) use ($request, $anggotaKelas) {
            if ($request->input('status_nilai') !== 'Dikirim') {
                return;
            }

            foreach ($anggotaKelas as $idSiswa => $anggota) {
                $item = $request->input('nilai.' . $idSiswa, []);
                $namaSiswa = $anggota->siswa->nama ?? ('ID siswa ' . $idSiswa);

                if (($item['nilai_tugas'] ?? '') === '') {
                    $validator->errors()->add(
                        'nilai.' . $idSiswa . '.nilai_tugas',
                        'Nilai Tugas untuk ' . $namaSiswa . ' wajib diisi sebelum dikirim.'
                    );
                }

                if (($item['nilai_uts'] ?? '') === '') {
                    $validator->errors()->add(
                        'nilai.' . $idSiswa . '.nilai_uts',
                        'Nilai UTS untuk ' . $namaSiswa . ' wajib diisi sebelum dikirim.'
                    );
                }

                if (($item['nilai_uas'] ?? '') === '') {
                    $validator->errors()->add(
                        'nilai.' . $idSiswa . '.nilai_uas',
                        'Nilai UAS untuk ' . $namaSiswa . ' wajib diisi sebelum dikirim.'
                    );
                }

                if (trim((string) ($item['deskripsi'] ?? '')) === '') {
                    $validator->errors()->add(
                        'nilai.' . $idSiswa . '.deskripsi',
                        'Capaian Kompetensi untuk ' . $namaSiswa . ' wajib diisi sebelum dikirim.'
                    );
                }
            }
        });

        $validated = $validator->validate();
        $statusNilai = $validated['status_nilai'];
        $jumlahTersimpan = 0;
        $waktuKirim = $statusNilai === 'Dikirim' ? now() : null;

        DB::transaction(function () use (
            $validated,
            $statusNilai,
            $pengampuMapel,
            $anggotaKelas,
            $waktuKirim,
            &$jumlahTersimpan
        ) {
            // Lock assignment row agar dua tab/browser tidak dapat mengirim/edit
            // nilai pada waktu bersamaan setelah pengiriman final pertama berhasil.
            $pengampuTerkunci = PengampuMapel::where(
                    'id_pengampu_mapel',
                    $pengampuMapel->id_pengampu_mapel
                )
                ->lockForUpdate()
                ->firstOrFail();

            $pengampuTerkunci->loadMissing('kelasPeriode.rekapKelas');
            $this->pastikanGuruBerhak($pengampuTerkunci);

            if ($pengampuTerkunci->kelasPeriode?->sudahDiarsipkan()) {
                throw ValidationException::withMessages([
                    'nilai' => 'Kelas periode ini sudah menjadi arsip. Nilai tidak dapat diubah.',
                ]);
            }

            if ($this->nilaiSudahTerkunci($pengampuTerkunci)) {
                throw ValidationException::withMessages([
                    'nilai' => $this->alasanNilaiTerkunci($pengampuTerkunci, false),
                ]);
            }

            foreach ($anggotaKelas as $idSiswa => $anggota) {
                $item = $validated['nilai'][$idSiswa]
                    ?? $validated['nilai'][(string) $idSiswa]
                    ?? [];

                $nilaiTugas = $this->normalisasiNilai($item['nilai_tugas'] ?? null);
                $nilaiUts = $this->normalisasiNilai($item['nilai_uts'] ?? null);
                $nilaiUas = $this->normalisasiNilai($item['nilai_uas'] ?? null);

                $deskripsi = trim((string) ($item['deskripsi'] ?? ''));
                $deskripsi = $deskripsi !== '' ? $deskripsi : null;

                $adaIsi = $nilaiTugas !== null
                    || $nilaiUts !== null
                    || $nilaiUas !== null
                    || $deskripsi !== null;

                $nilaiLama = NilaiMapel::where(
                        'id_pengampu_mapel',
                        $pengampuTerkunci->id_pengampu_mapel
                    )
                    ->where('id_siswa', $idSiswa)
                    ->first();

                // Defense-in-depth: baris nilai Dikirim tidak boleh pernah ditimpa.
                if ($nilaiLama?->status_nilai === 'Dikirim') {
                    throw ValidationException::withMessages([
                        'nilai' => 'Nilai sudah pernah dikirim dan telah dikunci permanen. Muat ulang halaman untuk melihat data final.',
                    ]);
                }

                if ($statusNilai === 'Draft' && !$adaIsi) {
                    if ($nilaiLama && $this->nilaiBenarBenarKosong($nilaiLama)) {
                        $nilaiLama->delete();
                    }

                    continue;
                }

                $nilaiAkhir = null;
                $predikat = null;

                if ($nilaiTugas !== null && $nilaiUts !== null && $nilaiUas !== null) {
                    $nilaiAkhir = round(
                        ($nilaiTugas * 0.30)
                        + ($nilaiUts * 0.30)
                        + ($nilaiUas * 0.40),
                        2
                    );

                    $predikat = $this->hitungPredikat($nilaiAkhir);
                }

                NilaiMapel::updateOrCreate(
                    [
                        'id_pengampu_mapel' => $pengampuTerkunci->id_pengampu_mapel,
                        'id_siswa' => $idSiswa,
                    ],
                    [
                        'nilai_tugas' => $nilaiTugas,
                        'nilai_uts' => $nilaiUts,
                        'nilai_uas' => $nilaiUas,
                        'nilai_akhir' => $nilaiAkhir,
                        'predikat' => $predikat,
                        'deskripsi' => $deskripsi,
                        'status_nilai' => $statusNilai,
                        'diinput_oleh' => Auth::id(),
                        'dikirim_pada' => $waktuKirim,
                    ]
                );

                $jumlahTersimpan++;
            }

            if ($statusNilai === 'Dikirim') {
                $pengampuTerkunci->update([
                    'status_pengiriman_nilai' => 'Dikirim',
                    'nilai_dikunci_pada' => $waktuKirim,
                ]);
            } else {
                $adaDraft = NilaiMapel::where(
                        'id_pengampu_mapel',
                        $pengampuTerkunci->id_pengampu_mapel
                    )
                    ->exists();

                $pengampuTerkunci->update([
                    'status_pengiriman_nilai' => $adaDraft ? 'Draft' : 'Belum Diinput',
                    'nilai_dikunci_pada' => null,
                ]);
            }
        });

        if ($statusNilai === 'Dikirim') {
            $pesan = 'Nilai seluruh siswa berhasil dikirim dan sekarang terkunci permanen. Nilai tidak dapat diedit atau dikirim ulang.';
        } elseif ($jumlahTersimpan > 0) {
            $pesan = $jumlahTersimpan . ' data siswa berhasil disimpan sebagai Draft.';
        } else {
            $pesan = 'Tidak ada nilai yang diisi. Draft kosong tidak disimpan.';
        }

        return redirect()
            ->route(
                'guru.kelas-mapel.input-nilai',
                $pengampuMapel->id_pengampu_mapel
            )
            ->with('success', $pesan);
    }

    private function pastikanGuruBerhak(PengampuMapel $pengampuMapel): void
    {
        if ((int) $pengampuMapel->id_guru !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kelas mapel ini.');
        }
    }

    private function nilaiSudahTerkunci(PengampuMapel $pengampuMapel): bool
    {
        if ($pengampuMapel->status_pengiriman_nilai === 'Dikirim'
            || $pengampuMapel->nilai_dikunci_pada !== null) {
            return true;
        }

        // Data legacy: baris yang pernah Dikirim tetap dianggap final meskipun
        // status level pengampu belum sempat tersinkronisasi.
        if (NilaiMapel::where('id_pengampu_mapel', $pengampuMapel->id_pengampu_mapel)
            ->where('status_nilai', 'Dikirim')
            ->exists()) {
            return true;
        }

        $statusRekap = $pengampuMapel->kelasPeriode?->rekapKelas?->status_rekap;

        return in_array($statusRekap, self::STATUS_REKAP_MENGUNCI, true);
    }

    private function alasanNilaiTerkunci(PengampuMapel $pengampuMapel, bool $kelasTerkunci): string
    {
        if ($kelasTerkunci || $pengampuMapel->kelasPeriode?->sudahDiarsipkan()) {
            return 'Kelas periode ini sudah menjadi arsip. Nilai hanya dapat dilihat sebagai histori dan tidak dapat diubah.';
        }

        $statusRekap = $pengampuMapel->kelasPeriode?->rekapKelas?->status_rekap;

        if (in_array($statusRekap, [
            'Diverifikasi Kurikulum',
            'Divalidasi Kepala Sekolah',
            'Siap Upload Blockchain',
            'Tercatat di Blockchain',
        ], true)) {
            return 'Nilai sudah masuk proses verifikasi/validasi akademik dan terkunci permanen. Guru tidak dapat mengedit atau mengirim ulang nilai.';
        }

        if ($pengampuMapel->nilai_dikunci_pada) {
            return 'Nilai sudah dikirim pada '
                . $pengampuMapel->nilai_dikunci_pada->format('d-m-Y H:i')
                . ' dan terkunci permanen. Guru tidak dapat mengedit atau mengirim ulang nilai.';
        }

        return 'Nilai sudah dikirim dan terkunci permanen. Guru tidak dapat mengedit atau mengirim ulang nilai.';
    }

    private function normalisasiNilai(mixed $nilai): ?float
    {
        if ($nilai === null || $nilai === '') {
            return null;
        }

        return (float) $nilai;
    }

    private function nilaiBenarBenarKosong(NilaiMapel $nilai): bool
    {
        return $nilai->status_nilai === 'Draft'
            && $nilai->nilai_tugas === null
            && $nilai->nilai_uts === null
            && $nilai->nilai_uas === null
            && $nilai->nilai_akhir === null
            && blank($nilai->deskripsi);
    }

    private function hitungPredikat(float $nilai): string
    {
        if ($nilai >= 85) {
            return 'A';
        }

        if ($nilai >= 80) {
            return 'B';
        }

        if ($nilai >= 70) {
            return 'C';
        }

        return 'D';
    }
}
