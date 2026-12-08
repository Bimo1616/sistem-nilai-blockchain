<?php

namespace App\Http\Controllers\Wali;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelas;
use App\Models\ArsipBlockchainKelas;
use App\Models\ArsipIpfsKelas;
use App\Models\ArsipRaporSiswa;
use App\Models\KelasPeriode;
use App\Models\NilaiMapel;
use App\Models\PengampuMapel;
use App\Models\RekapKelas;
use App\Models\RaporSiswa;
use App\Services\IpfsService;
use App\Services\RaporPdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class BlockchainController extends Controller
{
    public function __construct(
        protected RaporPdfService $raporPdfService,
        protected IpfsService $ipfsService
    ) {
    }

    public function index()
    {
        $kelasPeriode = KelasPeriode::with([
                'kelas',
                'periodeSemester',
                'rekapKelas.arsipBlockchainKelas',
                'rekapKelas.arsipIpfsKelas',
            ])
            ->where('id_wali_kelas', Auth::id())
            ->orderByDesc('id_periode_semester')
            ->get();

        return view('wali.blockchain.index', compact('kelasPeriode'));
    }

    public function show(RekapKelas $rekapKelas)
    {
        $rekapKelas->load([
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'kelasPeriode.waliKelas',
            'arsipBlockchainKelas',
            'arsipIpfsKelas.uploader',
        ]);

        $this->pastikanWaliKelasBerhak($rekapKelas);

        $kelasPeriode = $rekapKelas->kelasPeriode;

        $anggotaKelas = AnggotaKelas::with('siswa')
            ->where(
                'id_kelas_periode',
                $kelasPeriode->id_kelas_periode
            )
            ->where('status_anggota', 'Aktif')
            ->get()
            ->sortBy(function (AnggotaKelas $anggota) {
                return strtolower($anggota->siswa->nama ?? '');
            })
            ->values();

        $pengampuMapel = PengampuMapel::with([
                'mataPelajaran',
                'guru',
            ])
            ->where(
                'id_kelas_periode',
                $kelasPeriode->id_kelas_periode
            )
            ->where('status_aktif', true)
            ->get()
            ->sortBy(function (PengampuMapel $pengampu) {
                return strtolower(
                    $pengampu->mataPelajaran->nama_mata_pelajaran ?? ''
                );
            })
            ->values();

        $nilaiMapel = NilaiMapel::with([
                'pengampuMapel.mataPelajaran',
                'siswa',
            ])
            ->whereHas(
                'pengampuMapel',
                function ($query) use ($kelasPeriode) {
                    $query->where(
                        'id_kelas_periode',
                        $kelasPeriode->id_kelas_periode
                    );
                }
            )
            ->get()
            ->keyBy(function (NilaiMapel $nilai) {
                return $nilai->id_siswa
                    . '-'
                    . $nilai->pengampuMapel->id_mata_pelajaran;
            });

        $daftarRaporSiswa = RaporSiswa::with([
                'siswa',
                'arsipRaporSiswa.generator',
                'arsipRaporSiswa.uploaderIpfs',
            ])
            ->where(
                'id_rekap_kelas',
                $rekapKelas->id_rekap_kelas
            )
            ->get()
            ->sortBy(function (RaporSiswa $rapor) {
                return strtolower($rapor->siswa->nama ?? '');
            })
            ->values();

        $raporSiswaPerSiswa = $daftarRaporSiswa
            ->keyBy('id_siswa');

        $jumlahPdfTersedia = $daftarRaporSiswa
            ->filter(function (RaporSiswa $rapor) {
                return $rapor->arsipRaporSiswa?->status_pdf
                    === 'Tersedia';
            })
            ->count();

        $semuaPdfTersedia = $daftarRaporSiswa->isNotEmpty()
            && $jumlahPdfTersedia === $daftarRaporSiswa->count();

        $jumlahIpfsBerhasil = $daftarRaporSiswa
            ->filter(function (RaporSiswa $rapor) {
                $arsip = $rapor->arsipRaporSiswa;

                return $arsip?->status_ipfs === 'Berhasil'
                    && filled($arsip->cid_ipfs);
            })
            ->count();

        $semuaIpfsBerhasil = $daftarRaporSiswa->isNotEmpty()
            && $jumlahIpfsBerhasil === $daftarRaporSiswa->count();

        $ipfsConfigured = $this->ipfsService->isConfigured();
        $ipfsGatewayBase = $this->ipfsService->gatewayBase();
        $arsipIpfsKelas = $rekapKelas->arsipIpfsKelas;

        return view('wali.blockchain.show', compact(
            'rekapKelas',
            'kelasPeriode',
            'anggotaKelas',
            'pengampuMapel',
            'nilaiMapel',
            'daftarRaporSiswa',
            'raporSiswaPerSiswa',
            'jumlahPdfTersedia',
            'semuaPdfTersedia',
            'jumlahIpfsBerhasil',
            'semuaIpfsBerhasil',
            'ipfsConfigured',
            'ipfsGatewayBase',
            'arsipIpfsKelas'
        ));
    }

    public function generatePdf(
        RekapKelas $rekapKelas
    ): RedirectResponse {
        $rekapKelas->load('kelasPeriode');
        $this->pastikanWaliKelasBerhak($rekapKelas);

        if ($rekapKelas->status_rekap !== 'Siap Upload Blockchain') {
            return back()->withErrors([
                'pdf' => 'PDF hanya dapat dibuat setelah nilai divalidasi '
                    . 'Kepala Sekolah dan berstatus Siap Upload Blockchain.',
            ]);
        }

        $daftarRaporSiswa = RaporSiswa::with([
                'siswa',
                'arsipRaporSiswa',
            ])
            ->where(
                'id_rekap_kelas',
                $rekapKelas->id_rekap_kelas
            )
            ->get();

        if ($daftarRaporSiswa->isEmpty()) {
            return back()->withErrors([
                'pdf' => 'Data rapor siswa belum tersedia. '
                    . 'Lakukan validasi nilai melalui Kepala Sekolah.',
            ]);
        }

        $jumlahBerhasil = 0;
        $jumlahDilewati = 0;
        $siswaGagal = [];

        foreach ($daftarRaporSiswa as $raporSiswa) {
            if (
                $raporSiswa->arsipRaporSiswa?->status_ipfs
                === 'Berhasil'
            ) {
                $jumlahDilewati++;
                continue;
            }

            try {
                $this->raporPdfService->generate(
                    $raporSiswa,
                    (int) Auth::id()
                );

                $jumlahBerhasil++;
            } catch (Throwable $exception) {
                $namaSiswa = $raporSiswa->siswa->nama
                    ?? 'ID siswa ' . $raporSiswa->id_siswa;

                $siswaGagal[] = $namaSiswa;

                $arsipLama = $raporSiswa->arsipRaporSiswa;

                $dataGagal = [
                    'pesan_error' => Str::limit(
                        $exception->getMessage(),
                        2000
                    ),
                    'digenerate_oleh' => Auth::id(),
                    'digenerate_pada' => now(),
                ];

                if (
                    !$arsipLama
                    || $arsipLama->status_pdf !== 'Tersedia'
                ) {
                    $dataGagal['status_pdf'] = 'Gagal';
                }

                ArsipRaporSiswa::updateOrCreate(
                    [
                        'id_rapor_siswa' =>
                            $raporSiswa->id_rapor_siswa,
                    ],
                    $dataGagal
                );

                Log::error('Generate PDF rapor gagal.', [
                    'id_rapor_siswa' =>
                        $raporSiswa->id_rapor_siswa,
                    'nama_siswa' => $namaSiswa,
                    'pesan' => $exception->getMessage(),
                    'exception' => $exception,
                ]);
            }
        }

        if (!empty($siswaGagal)) {
            return back()->with(
                'warning',
                "$jumlahBerhasil PDF berhasil dibuat. "
                . ($jumlahDilewati > 0
                    ? "$jumlahDilewati PDF dilewati karena sudah di IPFS. "
                    : '')
                . 'PDF gagal dibuat untuk: '
                . implode(', ', $siswaGagal)
                . '. Lihat kolom Pesan Error untuk detailnya.'
            );
        }

        return back()->with(
            'success',
            "$jumlahBerhasil PDF rapor berhasil dibuat. "
            . ($jumlahDilewati > 0
                ? "$jumlahDilewati PDF tidak dibuat ulang karena sudah di IPFS."
                : '')
        );
    }

    public function previewPdf(
        RekapKelas $rekapKelas,
        RaporSiswa $raporSiswa
    ): BinaryFileResponse {
        $this->pastikanRaporDapatDiakses(
            $rekapKelas,
            $raporSiswa
        );

        $arsip = $raporSiswa
            ->load('arsipRaporSiswa')
            ->arsipRaporSiswa;

        $pathAbsolut = $this->ambilPathPdf($arsip);

        return response()->file($pathAbsolut, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'
                . $arsip->nama_file
                . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadPdf(
        RekapKelas $rekapKelas,
        RaporSiswa $raporSiswa
    ): BinaryFileResponse {
        $this->pastikanRaporDapatDiakses(
            $rekapKelas,
            $raporSiswa
        );

        $arsip = $raporSiswa
            ->load('arsipRaporSiswa')
            ->arsipRaporSiswa;

        $pathAbsolut = $this->ambilPathPdf($arsip);

        return response()->download(
            $pathAbsolut,
            $arsip->nama_file,
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function uploadRaporIpfs(
        RekapKelas $rekapKelas,
        RaporSiswa $raporSiswa
    ): RedirectResponse {
        $this->pastikanRaporDapatDiakses(
            $rekapKelas,
            $raporSiswa
        );

        if (!$this->ipfsService->isConfigured()) {
            return back()->withErrors([
                'ipfs' => 'PINATA_JWT belum diisi pada file .env.',
            ]);
        }

        try {
            $arsip = $this->uploadSatuRaporKeIpfs(
                $rekapKelas,
                $raporSiswa
            );
        } catch (Throwable $exception) {
            $this->catatKegagalanUploadRapor(
                $raporSiswa,
                $exception
            );

            return back()->withErrors([
                'ipfs' => $exception->getMessage(),
            ]);
        }

        $pesan = 'PDF berhasil diunggah ke IPFS dengan CID '
            . $arsip->cid_ipfs
            . '.';

        try {
            $manifest = $this->buatManifestJikaLengkap(
                $rekapKelas
            );

            if ($manifest) {
                $pesan .= ' Seluruh PDF sudah lengkap dan manifest kelas '
                    . 'berhasil dibuat.';
            }
        } catch (Throwable $exception) {
            Log::error('Pembuatan manifest IPFS gagal.', [
                'id_rekap_kelas' => $rekapKelas->id_rekap_kelas,
                'pesan' => $exception->getMessage(),
                'exception' => $exception,
            ]);

            return back()->with(
                'warning',
                $pesan
                . ' Namun manifest kelas gagal dibuat: '
                . $exception->getMessage()
            );
        }

        return back()->with('success', $pesan);
    }

    public function uploadSemuaIpfs(
        RekapKelas $rekapKelas
    ): RedirectResponse {
        $rekapKelas->load('kelasPeriode');
        $this->pastikanWaliKelasBerhak($rekapKelas);

        if (!$this->ipfsService->isConfigured()) {
            return back()->withErrors([
                'ipfs' => 'PINATA_JWT belum diisi pada file .env.',
            ]);
        }

        if (function_exists('set_time_limit')) {
            set_time_limit(0);
        }

        $daftarRapor = RaporSiswa::with([
                'siswa',
                'arsipRaporSiswa',
            ])
            ->where(
                'id_rekap_kelas',
                $rekapKelas->id_rekap_kelas
            )
            ->get();

        if ($daftarRapor->isEmpty()) {
            return back()->withErrors([
                'ipfs' => 'Data rapor siswa belum tersedia.',
            ]);
        }

        $jumlahBerhasil = 0;
        $jumlahDilewati = 0;
        $siswaGagal = [];

        foreach ($daftarRapor as $raporSiswa) {
            $arsip = $raporSiswa->arsipRaporSiswa;

            if (
                $arsip?->status_ipfs === 'Berhasil'
                && filled($arsip->cid_ipfs)
            ) {
                $jumlahDilewati++;
                continue;
            }

            try {
                $this->uploadSatuRaporKeIpfs(
                    $rekapKelas,
                    $raporSiswa
                );

                $jumlahBerhasil++;
            } catch (Throwable $exception) {
                $namaSiswa = $raporSiswa->siswa->nama
                    ?? 'ID siswa ' . $raporSiswa->id_siswa;

                $siswaGagal[] = $namaSiswa;

                $this->catatKegagalanUploadRapor(
                    $raporSiswa,
                    $exception
                );
            }
        }

        if (!empty($siswaGagal)) {
            return back()->with(
                'warning',
                "$jumlahBerhasil PDF berhasil diunggah ke IPFS. "
                . ($jumlahDilewati > 0
                    ? "$jumlahDilewati PDF sudah pernah diunggah. "
                    : '')
                . 'Upload gagal untuk: '
                . implode(', ', $siswaGagal)
                . '. Periksa kolom Pesan Error IPFS.'
            );
        }

        try {
            $manifest = $this->buatManifestJikaLengkap(
                $rekapKelas
            );
        } catch (Throwable $exception) {
            Log::error('Pembuatan manifest IPFS gagal.', [
                'id_rekap_kelas' => $rekapKelas->id_rekap_kelas,
                'pesan' => $exception->getMessage(),
                'exception' => $exception,
            ]);

            return back()->withErrors([
                'manifest' => 'Seluruh PDF berhasil diunggah, tetapi '
                    . 'manifest kelas gagal dibuat: '
                    . $exception->getMessage(),
            ]);
        }

        return back()->with(
            'success',
            "$jumlahBerhasil PDF berhasil diunggah ke IPFS. "
            . ($jumlahDilewati > 0
                ? "$jumlahDilewati PDF sudah pernah diunggah. "
                : '')
            . 'Manifest kelas berhasil dibuat dengan CID '
            . $manifest->cid_manifest
            . '.'
        );
    }

    public function manifestIpfs(
        RekapKelas $rekapKelas
    ): Response {
        $rekapKelas->load([
            'kelasPeriode',
            'arsipIpfsKelas',
        ]);

        $this->pastikanWaliKelasBerhak($rekapKelas);

        $arsipManifest = $rekapKelas->arsipIpfsKelas;

        if (
            !$arsipManifest
            || $arsipManifest->status_ipfs !== 'Berhasil'
            || blank($arsipManifest->manifest_json)
        ) {
            abort(404, 'Manifest IPFS kelas belum tersedia.');
        }

        return response(
            $arsipManifest->manifest_json,
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Content-Disposition' => 'inline; filename="'
                    . $arsipManifest->nama_manifest
                    . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function upload(RekapKelas $rekapKelas): RedirectResponse
    {
        $rekapKelas->load('kelasPeriode');
        $this->pastikanWaliKelasBerhak($rekapKelas);

        return redirect()->route(
            'wali.blockchain.show',
            $rekapKelas->id_rekap_kelas
        );
    }

    public function simpanTransaksiBlockchain(
        Request $request,
        RekapKelas $rekapKelas
    ): JsonResponse {
        $rekapKelas->load([
            'kelasPeriode',
            'arsipIpfsKelas',
        ]);

        $this->pastikanWaliKelasBerhak($rekapKelas);

        $data = $request->validate([
            'transaction_hash' => [
                'required',
                'string',
                'max:255',
                'regex:/^0x[a-fA-F0-9]{64}$/',
            ],
            'block_number' => [
                'required',
                'integer',
                'min:1',
            ],
            'wallet_address' => [
                'required',
                'string',
                'max:255',
                'regex:/^0x[a-fA-F0-9]{40}$/',
            ],
            'contract_address' => [
                'required',
                'string',
                'max:255',
                'regex:/^0x[a-fA-F0-9]{40}$/',
            ],
            'chain_id' => [
                'required',
                'integer',
                'in:' . config('blockchain.chain_id'),
            ],
            'network_name' => [
                'required',
                'string',
                'max:100',
            ],
            'cid_manifest' => [
                'required',
                'string',
                'max:255',
            ],
            'gateway_url_manifest' => [
                'required',
                'string',
                'max:2048',
                'regex:/^https?:\/\//i',
            ],
            'hash_manifest' => [
                'required',
                'string',
                'max:255',
            ],
            'jumlah_dokumen' => [
                'required',
                'integer',
                'min:1',
            ],
            'gas_used' => [
                'nullable',
                'string',
                'max:100',
            ],
        ], [
            'transaction_hash.regex' => 'Format transaction hash tidak valid.',
            'wallet_address.regex' => 'Format alamat wallet tidak valid.',
            'contract_address.regex' => 'Format alamat smart contract tidak valid.',
            'chain_id.in' => 'Jaringan wallet bukan Arbitrum Sepolia.',
            'gateway_url_manifest.regex' => 'Full gateway URL manifest tidak valid.',
        ]);

        $arsipIpfsKelas = $rekapKelas->arsipIpfsKelas;

        if (
            !$arsipIpfsKelas
            || $arsipIpfsKelas->status_ipfs !== 'Berhasil'
            || blank($arsipIpfsKelas->cid_manifest)
            || blank($arsipIpfsKelas->hash_sha256_manifest)
        ) {
            return response()->json([
                'message' => 'Manifest IPFS kelas belum tersedia atau belum berhasil diunggah.',
            ], 422);
        }

        if ($rekapKelas->status_rekap === 'Tercatat di Blockchain') {
            return response()->json([
                'message' => 'Rekap kelas ini sudah tercatat di blockchain.',
            ], 422);
        }

        if ($rekapKelas->status_rekap !== 'Siap Upload Blockchain') {
            return response()->json([
                'message' => 'Status rekap belum Siap Upload Blockchain.',
            ], 422);
        }

        if (!hash_equals(
            (string) $arsipIpfsKelas->cid_manifest,
            (string) $data['cid_manifest']
        )) {
            return response()->json([
                'message' => 'CID manifest dari browser tidak sama dengan database.',
            ], 422);
        }

        $gatewayUrlManifest = rtrim(
            (string) config('ipfs.pinata.gateway'),
            '/'
        ) . '/' . ltrim((string) $arsipIpfsKelas->cid_manifest, '/');

        if (!hash_equals(
            $gatewayUrlManifest,
            (string) $data['gateway_url_manifest']
        )) {
            return response()->json([
                'message' => 'Full gateway URL manifest dari browser tidak sama dengan konfigurasi IPFS aplikasi.',
            ], 422);
        }

        $hashManifest = strtolower(
            preg_replace('/^0x/i', '', (string) $data['hash_manifest'])
        );

        if (!hash_equals(
            strtolower((string) $arsipIpfsKelas->hash_sha256_manifest),
            $hashManifest
        )) {
            return response()->json([
                'message' => 'Hash manifest dari browser tidak sama dengan database.',
            ], 422);
        }

        $contractAddress = (string) config('blockchain.contract_address');

        if (
            filled($contractAddress)
            && strtolower($contractAddress)
                !== strtolower((string) $data['contract_address'])
        ) {
            return response()->json([
                'message' => 'Alamat smart contract tidak sama dengan konfigurasi aplikasi.',
            ], 422);
        }

        $explorerUrl = rtrim(
            (string) config('blockchain.explorer_url'),
            '/'
        ) . '/tx/' . $data['transaction_hash'];

        $arsipBlockchain = DB::transaction(function () use (
            $rekapKelas,
            $arsipIpfsKelas,
            $data,
            $hashManifest,
            $gatewayUrlManifest,
            $explorerUrl
        ) {
            $arsipBlockchain = ArsipBlockchainKelas::updateOrCreate(
                [
                    'id_rekap_kelas' => $rekapKelas->id_rekap_kelas,
                ],
                [
                    'id_wali_kelas' => Auth::id(),
                    'hash_arsip_nilai' => $arsipIpfsKelas->hash_sha256_manifest,
                    'cid_manifest' => $arsipIpfsKelas->cid_manifest,
                    'ipfs_uri_manifest' => $arsipIpfsKelas->ipfs_uri_manifest,
                    'gateway_url_manifest' => $gatewayUrlManifest,
                    'hash_manifest' => $hashManifest,
                    'transaction_hash' => $data['transaction_hash'],
                    'block_number' => $data['block_number'],
                    'alamat_smart_contract' => $data['contract_address'],
                    'wallet_address' => $data['wallet_address'],
                    'jaringan_blockchain' => $data['network_name'],
                    'chain_id' => $data['chain_id'],
                    'explorer_url' => $explorerUrl,
                    'gas_used' => $data['gas_used'] ?? null,
                    'status_blockchain' => 'Berhasil',
                    'pesan_error' => null,
                    'diupload_pada' => now(),
                ]
            );

            $rekapKelas->update([
                'status_rekap' => 'Tercatat di Blockchain',
            ]);

            /*
             * Setelah bukti blockchain berhasil disimpan, kelas periode lama
             * tidak lagi diperlakukan sebagai data operasional yang boleh
             * diubah. Record wali, anggota, rapor, IPFS, dan blockchain tetap
             * dipertahankan sebagai histori.
             */
            $rekapKelas->kelasPeriode()->update([
                'status_siklus' => 'Arsip',
                'jenis_arsip' => 'Blockchain',
                'diarsipkan_pada' => now(),
            ]);

            return $arsipBlockchain;
        });

        return response()->json([
            'message' => 'Transaksi blockchain berhasil disimpan ke database.',
            'transaction_hash' => $arsipBlockchain->transaction_hash,
            'block_number' => $arsipBlockchain->block_number,
            'explorer_url' => $arsipBlockchain->explorer_url,
            'redirect_url' => route(
                'wali.blockchain.show',
                $rekapKelas->id_rekap_kelas
            ),
        ]);
    }

    private function uploadSatuRaporKeIpfs(
        RekapKelas $rekapKelas,
        RaporSiswa $raporSiswa
    ): ArsipRaporSiswa {
        if ($rekapKelas->status_rekap !== 'Siap Upload Blockchain') {
            throw new RuntimeException(
                'Upload IPFS hanya dapat dilakukan ketika status rekap '
                . 'Siap Upload Blockchain.'
            );
        }

        $raporSiswa->loadMissing([
            'siswa',
            'arsipRaporSiswa',
        ]);

        $arsip = $raporSiswa->arsipRaporSiswa;
        $pathAbsolut = $this->ambilPathPdf($arsip);

        if (
            $arsip->status_ipfs === 'Berhasil'
            && filled($arsip->cid_ipfs)
        ) {
            return $arsip;
        }

        $hashAktual = hash_file('sha256', $pathAbsolut);

        if (
            !$hashAktual
            || !hash_equals(
                (string) $arsip->hash_sha256,
                $hashAktual
            )
        ) {
            throw new RuntimeException(
                'Hash file PDF tidak sama dengan hash yang tersimpan. '
                . 'Generate ulang PDF sebelum upload ke IPFS.'
            );
        }

        $namaFileRemote = 'rapor-'
            . $raporSiswa->id_rapor_siswa
            . '-v'
            . $arsip->versi_pdf
            . '.pdf';

        $hasil = $this->ipfsService->uploadFile(
            $pathAbsolut,
            $namaFileRemote,
            'application/pdf',
            [
                'kode_rekap' => $rekapKelas->kode_rekap,
                'id_rapor_siswa' => $raporSiswa->id_rapor_siswa,
                'versi_pdf' => $arsip->versi_pdf,
                'sha256' => $arsip->hash_sha256,
            ]
        );

        $arsip->update([
            'cid_ipfs' => $hasil['cid'],
            'ipfs_uri' => $hasil['ipfs_uri'],
            'status_ipfs' => 'Berhasil',
            'provider_ipfs' => $this->ipfsService->providerName(),
            'ukuran_ipfs' => $hasil['size'] ?: $arsip->ukuran_file,
            'ipfs_duplicate' => $hasil['is_duplicate'],
            'pesan_error_ipfs' => null,
            'diupload_ipfs_oleh' => Auth::id(),
            'diupload_ipfs_pada' => now(),
        ]);

        return $arsip->fresh([
            'uploaderIpfs',
        ]);
    }

    private function buatManifestJikaLengkap(
        RekapKelas $rekapKelas
    ): ?ArsipIpfsKelas {
        $rekapKelas->loadMissing([
            'kelasPeriode.kelas',
            'kelasPeriode.periodeSemester',
            'arsipIpfsKelas',
        ]);

        $daftarRapor = RaporSiswa::with('arsipRaporSiswa')
            ->where(
                'id_rekap_kelas',
                $rekapKelas->id_rekap_kelas
            )
            ->orderBy('id_rapor_siswa')
            ->get();

        if ($daftarRapor->isEmpty()) {
            return null;
        }

        $semuaLengkap = $daftarRapor->every(
            function (RaporSiswa $rapor) {
                $arsip = $rapor->arsipRaporSiswa;

                return $arsip?->status_ipfs === 'Berhasil'
                    && filled($arsip->cid_ipfs)
                    && filled($arsip->hash_sha256);
            }
        );

        if (!$semuaLengkap) {
            return null;
        }

        $kelasPeriode = $rekapKelas->kelasPeriode;

        $manifest = [
            'schema' => 'nilai-akademik-ipfs-manifest-v1',
            'kode_rekap' => $rekapKelas->kode_rekap,
            'kode_kelas_periode' => $kelasPeriode->kode_kelas_periode,
            'kelas' => $kelasPeriode->kelas->nama_kelas,
            'tahun_ajaran' =>
                $kelasPeriode->periodeSemester->tahun_ajaran,
            'semester' =>
                $kelasPeriode->periodeSemester->semester,
            'jumlah_dokumen' => $daftarRapor->count(),
            'divalidasi_kepala_sekolah_pada' =>
                $rekapKelas->divalidasi_kepala_sekolah_pada
                    ?->toIso8601String(),
            'dokumen' => $daftarRapor
                ->map(function (RaporSiswa $rapor) {
                    $arsip = $rapor->arsipRaporSiswa;

                    return [
                        'id_rapor_siswa' =>
                            $rapor->id_rapor_siswa,
                        'versi_pdf' => $arsip->versi_pdf,
                        'sha256_pdf' => $arsip->hash_sha256,
                        'cid_pdf' => $arsip->cid_ipfs,
                        'ipfs_uri' => $arsip->ipfs_uri,
                        'ukuran_byte' => $arsip->ukuran_file,
                    ];
                })
                ->values()
                ->all(),
        ];

        $json = json_encode(
            $manifest,
            JSON_PRETTY_PRINT
                | JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_THROW_ON_ERROR
        );

        $hashManifest = hash('sha256', $json);
        $arsipLama = $rekapKelas->arsipIpfsKelas;

        if (
            $arsipLama?->status_ipfs === 'Berhasil'
            && hash_equals(
                (string) $arsipLama->hash_sha256_manifest,
                $hashManifest
            )
        ) {
            return $arsipLama;
        }

        $namaManifest = 'manifest-'
            . Str::slug($rekapKelas->kode_rekap)
            . '.json';

        try {
            $hasil = $this->ipfsService->uploadContent(
                $json,
                $namaManifest,
                'application/json',
                [
                    'kode_rekap' => $rekapKelas->kode_rekap,
                    'jumlah_dokumen' => $daftarRapor->count(),
                    'sha256_manifest' => $hashManifest,
                ]
            );

            return ArsipIpfsKelas::updateOrCreate(
                [
                    'id_rekap_kelas' =>
                        $rekapKelas->id_rekap_kelas,
                ],
                [
                    'id_wali_kelas' => Auth::id(),
                    'nama_manifest' => $namaManifest,
                    'manifest_json' => $json,
                    'cid_manifest' => $hasil['cid'],
                    'ipfs_uri_manifest' => $hasil['ipfs_uri'],
                    'hash_sha256_manifest' => $hashManifest,
                    'ukuran_manifest' => strlen($json),
                    'jumlah_dokumen' => $daftarRapor->count(),
                    'provider_ipfs' =>
                        $this->ipfsService->providerName(),
                    'status_ipfs' => 'Berhasil',
                    'pesan_error' => null,
                    'diupload_pada' => now(),
                ]
            );
        } catch (Throwable $exception) {
            ArsipIpfsKelas::updateOrCreate(
                [
                    'id_rekap_kelas' =>
                        $rekapKelas->id_rekap_kelas,
                ],
                [
                    'id_wali_kelas' => Auth::id(),
                    'nama_manifest' => $namaManifest,
                    'manifest_json' => $json,
                    'hash_sha256_manifest' => $hashManifest,
                    'ukuran_manifest' => strlen($json),
                    'jumlah_dokumen' => $daftarRapor->count(),
                    'provider_ipfs' =>
                        $this->ipfsService->providerName(),
                    'status_ipfs' => 'Gagal',
                    'pesan_error' => Str::limit(
                        $exception->getMessage(),
                        2000
                    ),
                    'diupload_pada' => now(),
                ]
            );

            throw $exception;
        }
    }

    private function catatKegagalanUploadRapor(
        RaporSiswa $raporSiswa,
        Throwable $exception
    ): void {
        $arsip = $raporSiswa
            ->loadMissing('arsipRaporSiswa')
            ->arsipRaporSiswa;

        if ($arsip) {
            $arsip->update([
                'status_ipfs' => 'Gagal',
                'provider_ipfs' =>
                    $this->ipfsService->providerName(),
                'pesan_error_ipfs' => Str::limit(
                    $exception->getMessage(),
                    2000
                ),
                'diupload_ipfs_oleh' => Auth::id(),
                'diupload_ipfs_pada' => now(),
            ]);
        }

        Log::error('Upload PDF rapor ke IPFS gagal.', [
            'id_rapor_siswa' => $raporSiswa->id_rapor_siswa,
            'pesan' => $exception->getMessage(),
            'exception' => $exception,
        ]);
    }

    private function pastikanWaliKelasBerhak(
        RekapKelas $rekapKelas
    ): void {
        $rekapKelas->loadMissing('kelasPeriode');

        if (
            $rekapKelas->kelasPeriode->id_wali_kelas
            !== Auth::id()
        ) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
    }

    private function pastikanRaporDapatDiakses(
        RekapKelas $rekapKelas,
        RaporSiswa $raporSiswa
    ): void {
        $rekapKelas->load('kelasPeriode');
        $this->pastikanWaliKelasBerhak($rekapKelas);

        if (
            $raporSiswa->id_rekap_kelas
            !== $rekapKelas->id_rekap_kelas
        ) {
            abort(404);
        }
    }

    private function ambilPathPdf(
        ?ArsipRaporSiswa $arsip
    ): string {
        if (
            !$arsip
            || $arsip->status_pdf !== 'Tersedia'
            || blank($arsip->path_pdf)
        ) {
            abort(404, 'File PDF rapor belum tersedia.');
        }

        $pathAbsolut = storage_path(
            'app/private/' . ltrim($arsip->path_pdf, '/\\')
        );

        if (!is_file($pathAbsolut)) {
            abort(404, 'File PDF rapor tidak ditemukan di storage.');
        }

        return $pathAbsolut;
    }
}
