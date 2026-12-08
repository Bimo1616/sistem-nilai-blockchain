<?php

namespace App\Services;

use App\Models\ArsipRaporSiswa;
use App\Models\NilaiMapel;
use App\Models\PengampuMapel;
use App\Models\RaporSiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class RaporPdfService
{
    public function generate(
        RaporSiswa $raporSiswa,
        int $idGenerator
    ): ArsipRaporSiswa {
        $raporSiswa->load([
            'siswa',
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'arsipRaporSiswa',
        ]);

        $arsipLama = $raporSiswa->arsipRaporSiswa;

        if ($arsipLama?->status_ipfs === 'Berhasil') {
            throw new RuntimeException(
                'PDF sudah diunggah ke IPFS sehingga tidak boleh dibuat ulang.'
            );
        }

        $pengampuMapel = PengampuMapel::with([
                'mataPelajaran',
            ])
            ->where(
                'id_kelas_periode',
                $raporSiswa->id_kelas_periode
            )
            ->where('status_aktif', true)
            ->get()
            ->sortBy(function (PengampuMapel $pengampu) {
                // Ikuti urutan rapor formal: nama mata pelajaran secara alfabetis.
                return mb_strtolower(
                    (string) ($pengampu->mataPelajaran->nama_mata_pelajaran ?? '')
                );
            })
            ->values();

        if ($pengampuMapel->isEmpty()) {
            throw new RuntimeException(
                'Belum ada mata pelajaran aktif pada kelas ini.'
            );
        }

        $nilaiMapel = NilaiMapel::where(
                'id_siswa',
                $raporSiswa->id_siswa
            )
            ->whereIn(
                'id_pengampu_mapel',
                $pengampuMapel->pluck('id_pengampu_mapel')
            )
            ->get()
            ->keyBy('id_pengampu_mapel');

        $barisNilai = collect();
        $dataBelumLengkap = [];

        foreach ($pengampuMapel as $pengampu) {
            $nilai = $nilaiMapel->get(
                $pengampu->id_pengampu_mapel
            );

            $namaMapel = $pengampu
                ->mataPelajaran
                ->nama_mata_pelajaran ?? 'Mata pelajaran';

            if (
                !$nilai
                || $nilai->status_nilai !== 'Dikirim'
                || $nilai->nilai_akhir === null
                || blank($nilai->deskripsi)
            ) {
                $dataBelumLengkap[] = $namaMapel;
                continue;
            }

            $barisNilai->push([
                'pengampu' => $pengampu,
                'nilai' => $nilai,
            ]);
        }

        if (!empty($dataBelumLengkap)) {
            throw new RuntimeException(
                'Nilai atau Capaian Kompetensi belum lengkap pada: '
                . implode(', ', $dataBelumLengkap)
                . '.'
            );
        }

        $totalNilai = round(
            (float) $barisNilai->sum(function (array $baris) {
                return (float) $baris['nilai']->nilai_akhir;
            }),
            2
        );

        $jumlahMataPelajaran = $barisNilai->count();

        $rataRata = $jumlahMataPelajaran > 0
            ? round($totalNilai / $jumlahMataPelajaran, 2)
            : 0;

        $raporSiswa->update([
            'total_nilai' => $totalNilai,
            'rata_rata' => $rataRata,
            'jumlah_mata_pelajaran' => $jumlahMataPelajaran,
        ]);

        $tahunAjaran = $raporSiswa
            ->kelasPeriode
            ->periodeSemester
            ->tahun_ajaran;

        $semester = $raporSiswa
            ->kelasPeriode
            ->periodeSemester
            ->semester;

        $namaKelas = $raporSiswa
            ->kelasPeriode
            ->kelas
            ->nama_kelas;

        $nis = $raporSiswa->siswa->nis
            ?: 'siswa-' . $raporSiswa->id_siswa;

        $namaSiswaSlug = Str::slug(
            $raporSiswa->siswa->nama ?: 'siswa'
        );

        $namaFile = 'rapor_'
            . Str::slug((string) $nis)
            . '_'
            . $namaSiswaSlug
            . '.pdf';

        $direktoriRelatif = implode('/', [
            'rapor',
            Str::slug((string) $tahunAjaran),
            Str::slug((string) $semester),
            Str::slug((string) $namaKelas),
        ]);

        $pathRelatif = $direktoriRelatif . '/' . $namaFile;
        $direktoriAbsolut = storage_path(
            'app/private/' . $direktoriRelatif
        );
        $pathAbsolut = storage_path(
            'app/private/' . $pathRelatif
        );

        if (
            !is_dir($direktoriAbsolut)
            && !mkdir($direktoriAbsolut, 0775, true)
            && !is_dir($direktoriAbsolut)
        ) {
            throw new RuntimeException(
                'Folder penyimpanan PDF tidak dapat dibuat.'
            );
        }

        $nomorSemester = strtolower((string) $semester) === 'ganjil'
            ? '1'
            : '2';

        $raporTerbaru = $raporSiswa->fresh([
            'siswa',
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
        ]);

        $dataPdf = [
            'raporSiswa' => $raporTerbaru,
            'barisNilai' => $barisNilai,
            'sekolah' => config('sekolah'),
            'fase' => config('sekolah.fase_smp', 'D'),
            'nomorSemester' => $nomorSemester,
            'logoDataUri' => $this->schoolLogoDataUri(),
        ];

        try {
            $pdf = Pdf::loadView(
                    'pdf.rapor-siswa',
                    $dataPdf
                )
                ->setPaper('a4', 'portrait');

            $pdf->render();

            $dompdf = $pdf->getDomPDF();
            $canvas = $dompdf->getCanvas();
            $font = $dompdf
                ->getFontMetrics()
                ->getFont('Helvetica', 'normal');

            $canvas->page_text(
                463,
                817,
                'Halaman {PAGE_NUM} / {PAGE_COUNT}',
                $font,
                8
            );

            $outputPdf = $dompdf->output();

            if ($outputPdf === '') {
                throw new RuntimeException(
                    'Dompdf menghasilkan dokumen PDF kosong.'
                );
            }

            $hasilSimpan = file_put_contents(
                $pathAbsolut,
                $outputPdf,
                LOCK_EX
            );

            if ($hasilSimpan === false) {
                throw new RuntimeException(
                    'File PDF tidak dapat disimpan ke storage.'
                );
            }

            $hashSha256 = hash('sha256', $outputPdf);
            $ukuranFile = strlen($outputPdf);
            $versiPdf = ($arsipLama?->versi_pdf ?? 0) + 1;

            return DB::transaction(function () use (
                $raporSiswa,
                $namaFile,
                $pathRelatif,
                $ukuranFile,
                $hashSha256,
                $versiPdf,
                $idGenerator
            ) {
                return ArsipRaporSiswa::updateOrCreate(
                    [
                        'id_rapor_siswa' =>
                            $raporSiswa->id_rapor_siswa,
                    ],
                    [
                        'nama_file' => $namaFile,
                        'path_pdf' => $pathRelatif,
                        'mime_type' => 'application/pdf',
                        'ukuran_file' => $ukuranFile,
                        'hash_sha256' => $hashSha256,
                        'versi_pdf' => $versiPdf,
                        'status_pdf' => 'Tersedia',
                        'pesan_error' => null,
                        'digenerate_oleh' => $idGenerator,
                        'digenerate_pada' => now(),
                        'cid_ipfs' => null,
                        'ipfs_uri' => null,
                        'status_ipfs' => 'Belum Diunggah',
                        'provider_ipfs' => null,
                        'ukuran_ipfs' => null,
                        'ipfs_duplicate' => false,
                        'pesan_error_ipfs' => null,
                        'diupload_ipfs_oleh' => null,
                        'diupload_ipfs_pada' => null,
                    ]
                );
            });
        } catch (Throwable $exception) {
            throw new RuntimeException(
                'Gagal membuat PDF: ' . $exception->getMessage(),
                previous: $exception
            );
        }
    }

    /**
     * Dompdf lebih stabil membaca logo melalui data URI dibanding URL publik.
     */
    private function schoolLogoDataUri(): ?string
    {
        $path = public_path('assets/landing/logo-smp-asjap.png');

        if (!is_file($path) || !is_readable($path)) {
            return null;
        }

        $contents = file_get_contents($path);

        if ($contents === false || $contents === '') {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($contents);
    }
}
