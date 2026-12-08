<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class IpfsService
{
    public function isConfigured(): bool
    {
        return trim((string) config('ipfs.pinata.jwt')) !== '';
    }

    public function providerName(): string
    {
        return 'Pinata';
    }

    public function gatewayBase(): string
    {
        return rtrim(
            (string) config(
                'ipfs.pinata.gateway',
                'https://gateway.pinata.cloud/ipfs'
            ),
            '/'
        );
    }

    public function gatewayUrl(string $cid): string
    {
        return $this->gatewayBase() . '/' . ltrim($cid, '/');
    }

    public function uploadFile(
        string $pathAbsolut,
        string $namaFileRemote,
        string $mimeType = 'application/octet-stream',
        array $metadata = []
    ): array {
        $this->pastikanTerconfigured();

        if (!is_file($pathAbsolut)) {
            throw new RuntimeException(
                'File yang akan diunggah ke IPFS tidak ditemukan.'
            );
        }

        $stream = fopen($pathAbsolut, 'rb');

        if ($stream === false) {
            throw new RuntimeException(
                'File tidak dapat dibuka untuk proses upload IPFS.'
            );
        }

        try {
            $response = $this->requestDasar()
                ->attach(
                    'file',
                    $stream,
                    $namaFileRemote,
                    ['Content-Type' => $mimeType]
                )
                ->post(
                    (string) config('ipfs.pinata.file_endpoint'),
                    $this->fieldTambahan($namaFileRemote, $metadata)
                );
        } finally {
            fclose($stream);
        }

        return $this->normalisasiResponse($response);
    }

    public function uploadContent(
        string $content,
        string $namaFileRemote,
        string $mimeType = 'application/octet-stream',
        array $metadata = []
    ): array {
        $this->pastikanTerconfigured();

        if ($content === '') {
            throw new RuntimeException(
                'Konten yang akan diunggah ke IPFS kosong.'
            );
        }

        $response = $this->requestDasar()
            ->attach(
                'file',
                $content,
                $namaFileRemote,
                ['Content-Type' => $mimeType]
            )
            ->post(
                (string) config('ipfs.pinata.file_endpoint'),
                $this->fieldTambahan($namaFileRemote, $metadata)
            );

        return $this->normalisasiResponse($response);
    }

    private function requestDasar()
    {
        return Http::withToken(
                (string) config('ipfs.pinata.jwt')
            )
            ->acceptJson()
            ->connectTimeout(
                (int) config('ipfs.connect_timeout', 15)
            )
            ->timeout(
                (int) config('ipfs.timeout', 120)
            );
    }

    private function fieldTambahan(
        string $namaFileRemote,
        array $metadata
    ): array {
        $keyvalues = [];

        foreach ($metadata as $key => $value) {
            if ($value === null) {
                continue;
            }

            $keyvalues[(string) $key] = (string) $value;
        }

        return [
            'pinataMetadata' => json_encode([
                'name' => $namaFileRemote,
                'keyvalues' => $keyvalues,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),

            'pinataOptions' => json_encode([
                'cidVersion' => 1,
            ]),
        ];
    }

    private function normalisasiResponse(Response $response): array
    {
        if (!$response->successful()) {
            $pesan = $response->json('error.details')
                ?? $response->json('error')
                ?? $response->json('message')
                ?? $response->body();

            throw new RuntimeException(
                'Pinata menolak upload IPFS. HTTP '
                . $response->status()
                . ': '
                . Str::limit((string) $pesan, 1000)
            );
        }

        $cid = trim((string) $response->json('IpfsHash'));

        if ($cid === '') {
            throw new RuntimeException(
                'Upload berhasil, tetapi Pinata tidak mengembalikan CID.'
            );
        }

        return [
            'cid' => $cid,
            'size' => (int) ($response->json('PinSize') ?? 0),
            'timestamp' => $response->json('Timestamp'),
            'is_duplicate' => (bool) (
                $response->json('isDuplicate') ?? false
            ),
            'ipfs_uri' => 'ipfs://' . $cid,
            'gateway_url' => $this->gatewayUrl($cid),
        ];
    }

    private function pastikanTerconfigured(): void
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException(
                'PINATA_JWT belum diisi pada file .env.'
            );
        }
    }
}
