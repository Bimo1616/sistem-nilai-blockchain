<?php

namespace App\Http\Controllers;

use App\Models\RekapKelas;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class VerifikasiArsipController extends Controller
{
    public function show(string $kodeRekap): View
    {
        $rekapKelas = $this->ambilRekapTerverifikasi($kodeRekap);
        $bukti = $this->susunBukti($rekapKelas);

        return view('verifikasi.arsip', compact('rekapKelas', 'bukti'));
    }

    public function json(string $kodeRekap): JsonResponse
    {
        $rekapKelas = $this->ambilRekapTerverifikasi($kodeRekap);
        $bukti = $this->susunBukti($rekapKelas);

        return response()->json($bukti, 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function ambilRekapTerverifikasi(string $kodeRekap): RekapKelas
    {
        return RekapKelas::with([
                'kelasPeriode.kelas',
                'kelasPeriode.periodeSemester',
                'arsipIpfsKelas',
                'arsipBlockchainKelas',
            ])
            ->where('kode_rekap', $kodeRekap)
            ->whereHas('arsipBlockchainKelas', function ($query) {
                $query->where('status_blockchain', 'Berhasil');
            })
            ->firstOrFail();
    }

    private function susunBukti(RekapKelas $rekapKelas): array
    {
        $ipfs = $rekapKelas->arsipIpfsKelas;
        $blockchain = $rekapKelas->arsipBlockchainKelas;
        $cidManifest = trim((string) ($blockchain?->cid_manifest ?? ''));
        $gatewayUrl = trim((string) ($blockchain?->gateway_url_manifest ?? ''));
        $hashBlockchain = $this->normalisasiHash($blockchain?->hash_manifest ?: $blockchain?->hash_arsip_nilai);
        $hashIpfs = $this->normalisasiHash($ipfs?->hash_sha256_manifest);

        $cidCocok = filled($cidManifest)
            && filled($ipfs?->cid_manifest)
            && hash_equals((string) $ipfs->cid_manifest, $cidManifest);

        $hashCocok = filled($hashBlockchain)
            && filled($hashIpfs)
            && hash_equals($hashIpfs, $hashBlockchain);

        $gatewayValid = filled($gatewayUrl)
            && filled($cidManifest)
            && filter_var($gatewayUrl, FILTER_VALIDATE_URL)
            && str_contains($gatewayUrl, $cidManifest);

        $ipfsBerhasil = $ipfs?->status_ipfs === 'Berhasil';
        $blockchainBerhasil = $blockchain?->status_blockchain === 'Berhasil';

        $localVerified = $ipfsBerhasil
            && $blockchainBerhasil
            && $cidCocok
            && $hashCocok
            && ($gatewayValid || blank($gatewayUrl));

        $explorerBase = rtrim((string) config('blockchain.explorer_url'), '/');
        $contractAddress = trim((string) ($blockchain?->alamat_smart_contract ?? ''));

        return [
            'schema' => 'bukti-arsip-akademik-v1',
            'kode_rekap' => $rekapKelas->kode_rekap,
            'kelas' => $rekapKelas->kelasPeriode?->kelas?->nama_kelas,
            'tahun_ajaran' => $rekapKelas->kelasPeriode?->periodeSemester?->tahun_ajaran,
            'semester' => $rekapKelas->kelasPeriode?->periodeSemester?->semester,
            'status_rekap' => $rekapKelas->status_rekap,
            'ipfs' => [
                'status' => $ipfs?->status_ipfs,
                'provider' => $ipfs?->provider_ipfs,
                'cid_manifest' => $ipfs?->cid_manifest,
                'ipfs_uri_manifest' => $ipfs?->ipfs_uri_manifest,
                'gateway_url_manifest' => $gatewayUrl !== ''
                    ? $gatewayUrl
                    : ($ipfs?->cid_manifest
                        ? rtrim((string) config('ipfs.pinata.gateway'), '/') . '/' . $ipfs->cid_manifest
                        : null),
                'sha256_manifest' => $ipfs?->hash_sha256_manifest,
                'jumlah_dokumen' => $ipfs?->jumlah_dokumen,
                'ukuran_manifest' => $ipfs?->ukuran_manifest,
                'diupload_pada' => $ipfs?->diupload_pada?->toIso8601String(),
            ],
            'blockchain' => [
                'status' => $blockchain?->status_blockchain,
                'network' => $blockchain?->jaringan_blockchain,
                'chain_id' => $blockchain?->chain_id,
                'contract_address' => $contractAddress !== '' ? $contractAddress : null,
                'wallet_uploader' => $blockchain?->wallet_address,
                'transaction_hash' => $blockchain?->transaction_hash,
                'block_number' => $blockchain?->block_number,
                'gas_used' => $blockchain?->gas_used,
                'cid_manifest' => $blockchain?->cid_manifest,
                'gateway_url_manifest' => $gatewayUrl !== '' ? $gatewayUrl : null,
                'sha256_manifest' => $blockchain?->hash_manifest ?: $blockchain?->hash_arsip_nilai,
                'explorer_transaction_url' => $blockchain?->explorer_url,
                'explorer_contract_url' => $contractAddress !== '' && $explorerBase !== ''
                    ? $explorerBase . '/address/' . $contractAddress
                    : null,
                'diupload_pada' => $blockchain?->diupload_pada?->toIso8601String(),
            ],
            'pemeriksaan_lokal' => [
                'ipfs_berhasil' => $ipfsBerhasil,
                'blockchain_berhasil' => $blockchainBerhasil,
                'cid_ipfs_cocok_dengan_database_blockchain' => $cidCocok,
                'sha256_ipfs_cocok_dengan_database_blockchain' => $hashCocok,
                'gateway_url_valid_dan_memuat_cid' => $gatewayUrl === '' ? null : (bool) $gatewayValid,
                'status' => $localVerified ? 'Cocok' : 'Perlu Pemeriksaan',
            ],
            'verifikasi_onchain' => [
                'didukung_otomatis' => filled($gatewayUrl),
                'rpc_url' => config('blockchain.rpc_url'),
                'abi_url' => asset('blockchain/ArsipNilaiAkademikABI.json'),
            ],
            'verification_url' => route('verifikasi-arsip.show', $rekapKelas->kode_rekap),
            'verification_json_url' => route('verifikasi-arsip.json', $rekapKelas->kode_rekap),
        ];
    }

    private function normalisasiHash(?string $hash): string
    {
        return strtolower(preg_replace('/^0x/i', '', trim((string) $hash)) ?? '');
    }
}
