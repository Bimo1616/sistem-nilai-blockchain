<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>Verifikasi Arsip Digital - {{ $bukti['kode_rekap'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f3f4f6;
        }
        .wrap { max-width: 1080px; margin: 0 auto; padding: 26px 18px 50px; }
        .paper {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(17, 24, 39, .08);
            overflow: hidden;
        }
        .head {
            padding: 24px;
            border-bottom: 3px solid #111827;
            display: flex;
            gap: 18px;
            align-items: center;
        }
        .head img { width: 72px; height: 72px; object-fit: contain; }
        .head h1 { margin: 0 0 5px; font-size: 22px; letter-spacing: .3px; }
        .head p { margin: 2px 0; color: #4b5563; }
        .body { padding: 24px; }
        .title { text-align: center; margin: 0 0 22px; }
        .title h2 { margin: 0 0 6px; font-size: 22px; }
        .title p { margin: 0; color: #6b7280; }
        .status-main {
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .ok { background: #ecfdf5; border: 1px solid #86efac; color: #166534; }
        .warn { background: #fffbeb; border: 1px solid #fcd34d; color: #92400e; }
        .bad { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        .info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .box { border: 1px solid #e5e7eb; border-radius: 10px; padding: 15px; background: #fff; }
        .box h3 { margin: 0 0 12px; font-size: 16px; }
        .row { padding: 8px 0; border-top: 1px solid #f3f4f6; }
        .row:first-of-type { border-top: none; }
        .label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: .35px; margin-bottom: 4px; }
        .value { line-height: 1.45; }
        .mono { font-family: Consolas, Monaco, monospace; font-size: 12px; word-break: break-all; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fef3c7; color: #92400e; }
        .checks { margin-top: 18px; }
        .check-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 0; border-top: 1px solid #e5e7eb; }
        .check-row:first-child { border-top: none; }
        .actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 18px; }
        .btn { display: inline-block; border: none; border-radius: 8px; padding: 9px 12px; text-decoration: none; cursor: pointer; font-weight: 700; font-size: 14px; }
        .btn-primary { background: #1d4ed8; color: #fff; }
        .btn-dark { background: #374151; color: #fff; }
        .btn-green { background: #047857; color: #fff; }
        .btn-light { background: #e5e7eb; color: #111827; }
        .onchain { margin-top: 20px; border: 1px solid #c4b5fd; background: #f5f3ff; padding: 16px; border-radius: 10px; }
        .onchain h3 { margin: 0 0 8px; color: #5b21b6; }
        .onchain-result { margin-top: 12px; }
        .footer { border-top: 1px solid #e5e7eb; padding: 16px 24px; color: #6b7280; font-size: 12px; display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; }
        @media (max-width: 760px) {
            .grid { grid-template-columns: 1fr; }
            .head { align-items: flex-start; }
            .head img { width: 58px; height: 58px; }
            .body { padding: 18px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="paper">
        <div class="head">
            <img src="{{ asset('assets/landing/logo-smp-asjap.png') }}" alt="Logo Sekolah">
            <div>
                <h1>{{ config('sekolah.nama', 'SMP NEGERI 1 ASTANAJAPURA') }}</h1>
                <p>Verifikasi Arsip Akademik Berbasis IPFS dan Blockchain</p>
                <p>{{ config('sekolah.alamat', 'Astana Japura') }}</p>
            </div>
        </div>

        <div class="body">
            <div class="title">
                <h2>BUKTI DIGITAL ARSIP NILAI</h2>
                <p>{{ $bukti['kode_rekap'] }}</p>
            </div>

            <div class="status-main {{ $bukti['pemeriksaan_lokal']['status'] === 'Cocok' ? 'ok' : 'warn' }}">
                Pemeriksaan data lokal: {{ $bukti['pemeriksaan_lokal']['status'] }}.
                Halaman ini tidak menampilkan nama atau data pribadi siswa.
            </div>

            <div class="grid">
                <div class="box">
                    <h3>Identitas Arsip</h3>
                    <div class="row"><div class="label">Kode Rekap</div><div class="value mono">{{ $bukti['kode_rekap'] }}</div></div>
                    <div class="row"><div class="label">Kelas</div><div class="value">{{ $bukti['kelas'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Tahun Ajaran</div><div class="value">{{ $bukti['tahun_ajaran'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Semester</div><div class="value">{{ $bukti['semester'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Status Rekap</div><div class="value">{{ $bukti['status_rekap'] ?? '-' }}</div></div>
                </div>

                <div class="box">
                    <h3>Bukti IPFS / Pinata</h3>
                    <div class="row"><div class="label">Status IPFS</div><div class="value"><span class="badge {{ $bukti['ipfs']['status'] === 'Berhasil' ? 'badge-ok' : 'badge-warn' }}">{{ $bukti['ipfs']['status'] ?? '-' }}</span></div></div>
                    <div class="row"><div class="label">Provider</div><div class="value">{{ $bukti['ipfs']['provider'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Jumlah Dokumen</div><div class="value">{{ $bukti['ipfs']['jumlah_dokumen'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">CID Manifest</div><div class="value mono">{{ $bukti['ipfs']['cid_manifest'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">IPFS URI</div><div class="value mono">{{ $bukti['ipfs']['ipfs_uri_manifest'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Full Gateway URL</div><div class="value mono">{{ $bukti['ipfs']['gateway_url_manifest'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">SHA-256 Manifest</div><div class="value mono">{{ $bukti['ipfs']['sha256_manifest'] ?? '-' }}</div></div>
                </div>

                <div class="box">
                    <h3>Bukti Blockchain</h3>
                    <div class="row"><div class="label">Status Blockchain</div><div class="value"><span class="badge {{ $bukti['blockchain']['status'] === 'Berhasil' ? 'badge-ok' : 'badge-warn' }}">{{ $bukti['blockchain']['status'] ?? '-' }}</span></div></div>
                    <div class="row"><div class="label">Jaringan</div><div class="value">{{ $bukti['blockchain']['network'] ?? '-' }} @if($bukti['blockchain']['chain_id']) (Chain ID {{ $bukti['blockchain']['chain_id'] }}) @endif</div></div>
                    <div class="row"><div class="label">Smart Contract</div><div class="value mono">{{ $bukti['blockchain']['contract_address'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Wallet Uploader</div><div class="value mono">{{ $bukti['blockchain']['wallet_uploader'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Transaction Hash</div><div class="value mono">{{ $bukti['blockchain']['transaction_hash'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Block Number</div><div class="value mono">{{ $bukti['blockchain']['block_number'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Gas Used</div><div class="value mono">{{ $bukti['blockchain']['gas_used'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Waktu Pencatatan Database</div><div class="value">{{ $rekapKelas->arsipBlockchainKelas?->diupload_pada?->format('d-m-Y H:i:s') ?? '-' }}</div></div>
                </div>

                <div class="box">
                    <h3>Data Manifest yang Dicatat</h3>
                    <div class="row"><div class="label">CID Manifest di Blockchain</div><div class="value mono">{{ $bukti['blockchain']['cid_manifest'] ?? '-' }}</div></div>
                    <div class="row"><div class="label">Full Gateway URL di Blockchain</div><div class="value mono">{{ $bukti['blockchain']['gateway_url_manifest'] ?? 'Arsip lama: URL penuh belum disimpan pada contract lama.' }}</div></div>
                    <div class="row"><div class="label">SHA-256 Manifest di Blockchain</div><div class="value mono">{{ $bukti['blockchain']['sha256_manifest'] ?? '-' }}</div></div>

                    <div class="checks">
                        <div class="check-row"><span>CID IPFS = CID bukti blockchain DB</span><span class="badge {{ $bukti['pemeriksaan_lokal']['cid_ipfs_cocok_dengan_database_blockchain'] ? 'badge-ok' : 'badge-warn' }}">{{ $bukti['pemeriksaan_lokal']['cid_ipfs_cocok_dengan_database_blockchain'] ? 'COCOK' : 'PERIKSA' }}</span></div>
                        <div class="check-row"><span>SHA-256 IPFS = SHA-256 bukti blockchain DB</span><span class="badge {{ $bukti['pemeriksaan_lokal']['sha256_ipfs_cocok_dengan_database_blockchain'] ? 'badge-ok' : 'badge-warn' }}">{{ $bukti['pemeriksaan_lokal']['sha256_ipfs_cocok_dengan_database_blockchain'] ? 'COCOK' : 'PERIKSA' }}</span></div>
                        @if(!is_null($bukti['pemeriksaan_lokal']['gateway_url_valid_dan_memuat_cid']))
                            <div class="check-row"><span>Gateway URL valid dan memuat CID</span><span class="badge {{ $bukti['pemeriksaan_lokal']['gateway_url_valid_dan_memuat_cid'] ? 'badge-ok' : 'badge-warn' }}">{{ $bukti['pemeriksaan_lokal']['gateway_url_valid_dan_memuat_cid'] ? 'VALID' : 'PERIKSA' }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="actions">
                @if($bukti['ipfs']['gateway_url_manifest'])
                    <a class="btn btn-green" href="{{ $bukti['ipfs']['gateway_url_manifest'] }}" target="_blank" rel="noopener noreferrer">Buka Manifest IPFS</a>
                @endif
                @if($bukti['blockchain']['explorer_transaction_url'])
                    <a class="btn btn-primary" href="{{ $bukti['blockchain']['explorer_transaction_url'] }}" target="_blank" rel="noopener noreferrer">Buka Transaksi di Arbiscan</a>
                @endif
                @if($bukti['blockchain']['explorer_contract_url'])
                    <a class="btn btn-dark" href="{{ $bukti['blockchain']['explorer_contract_url'] }}" target="_blank" rel="noopener noreferrer">Buka Smart Contract</a>
                @endif
                <a class="btn btn-light" href="{{ route('verifikasi-arsip.json', $bukti['kode_rekap']) }}" target="_blank" rel="noopener">Lihat Bukti JSON</a>
            </div>

            <div class="onchain">
                <h3>Verifikasi Langsung ke Smart Contract</h3>
                @if($bukti['verifikasi_onchain']['didukung_otomatis'])
                    <p style="margin:0;color:#6d28d9;">Pemeriksaan ini bersifat read-only melalui RPC Arbitrum Sepolia. MetaMask tidak diperlukan dan tidak ada transaksi/gas.</p>
                    <div id="onchain-status" class="status-main info" style="margin:12px 0 0;">Menunggu pemeriksaan on-chain...</div>
                    <div id="onchain-details" class="onchain-result" style="display:none;"></div>
                    <button type="button" id="btn-verify-onchain" class="btn btn-primary" style="margin-top:10px;">Verifikasi Ulang On-Chain</button>
                @else
                    <div class="status-main warn" style="margin:10px 0 0;">
                        Arsip ini berasal dari contract versi lama yang belum menyimpan Full Gateway URL. Bukti transaksi tetap dapat diperiksa melalui Arbiscan dan CID melalui IPFS.
                    </div>
                @endif
            </div>
        </div>

        <div class="footer">
            <span>Dokumen verifikasi publik tidak memuat nama/NIS siswa.</span>
            <span>{{ $bukti['kode_rekap'] }}</span>
        </div>
    </div>
</div>

@if($bukti['verifikasi_onchain']['didukung_otomatis'])
@php
    $onchainConfig = [
        'kodeRekap' => $bukti['kode_rekap'],
        'cidManifest' => $bukti['ipfs']['cid_manifest'],
        'gatewayUrlManifest' => $bukti['blockchain']['gateway_url_manifest'],
        'hashManifest' => $bukti['ipfs']['sha256_manifest'],
        'jumlahDokumen' => (int) ($bukti['ipfs']['jumlah_dokumen'] ?? 0),
        'walletUploader' => $bukti['blockchain']['wallet_uploader'],
        'contractAddress' => $bukti['blockchain']['contract_address'],
        'rpcUrl' => $bukti['verifikasi_onchain']['rpc_url'],
        'abiUrl' => $bukti['verifikasi_onchain']['abi_url'] . '?v=2',
    ];
@endphp
<script src="https://cdn.jsdelivr.net/npm/ethers@6.13.4/dist/ethers.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cfg = @json($onchainConfig);

    const statusBox = document.getElementById('onchain-status');
    const detailBox = document.getElementById('onchain-details');
    const btn = document.getElementById('btn-verify-onchain');

    function hashNorm(value) {
        return String(value || '').trim().replace(/^0x/i, '').toLowerCase();
    }

    function addrNorm(value) {
        return String(value || '').trim().toLowerCase();
    }

    function setStatus(message, type) {
        statusBox.className = 'status-main ' + type;
        statusBox.textContent = message;
    }

    function badge(ok) {
        return '<span class="badge ' + (ok ? 'badge-ok' : 'badge-warn') + '">' + (ok ? 'COCOK' : 'BERBEDA') + '</span>';
    }

    async function verifikasi() {
        try {
            btn.disabled = true;
            setStatus('Membaca data langsung dari smart contract...', 'info');
            detailBox.style.display = 'none';

            const abiResponse = await fetch(cfg.abiUrl);
            if (!abiResponse.ok) {
                throw new Error('ABI smart contract tidak dapat dibaca.');
            }

            const abi = await abiResponse.json();
            const provider = new ethers.JsonRpcProvider(cfg.rpcUrl);
            const contract = new ethers.Contract(cfg.contractAddress, abi, provider);
            const ada = await contract.cekArsipAda(cfg.kodeRekap);

            if (!ada) {
                setStatus('TIDAK TERVERIFIKASI: kode rekap tidak ditemukan pada smart contract.', 'bad');
                return;
            }

            const data = await contract.getArsip(cfg.kodeRekap);
            const kodeChain = String(data[0]);
            const cidChain = String(data[1]);
            const gatewayChain = String(data[2]);
            const hashChain = String(data[3]);
            const jumlahChain = String(data[4]);
            const uploaderChain = String(data[5]);
            const waktuChain = Number(data[6]);

            const checks = {
                kode: kodeChain === String(cfg.kodeRekap),
                cid: cidChain === String(cfg.cidManifest),
                gateway: gatewayChain === String(cfg.gatewayUrlManifest),
                hash: hashNorm(hashChain) === hashNorm(cfg.hashManifest),
                jumlah: jumlahChain === String(cfg.jumlahDokumen),
                uploader: addrNorm(uploaderChain) === addrNorm(cfg.walletUploader),
            };

            const semuaCocok = Object.values(checks).every(Boolean);

            setStatus(
                semuaCocok
                    ? 'TERVERIFIKASI ON-CHAIN: data IPFS/database cocok dengan data yang tersimpan di smart contract.'
                    : 'PERBEDAAN DATA DITEMUKAN: periksa rincian di bawah.',
                semuaCocok ? 'ok' : 'bad'
            );

            detailBox.innerHTML = `
                <div class="box" style="margin-top:12px;background:white;">
                    <div class="check-row"><span>Kode Rekap</span>${badge(checks.kode)}</div>
                    <div class="check-row"><span>CID Manifest</span>${badge(checks.cid)}</div>
                    <div class="check-row"><span>Full Gateway URL</span>${badge(checks.gateway)}</div>
                    <div class="check-row"><span>SHA-256 Manifest</span>${badge(checks.hash)}</div>
                    <div class="check-row"><span>Jumlah Dokumen</span>${badge(checks.jumlah)}</div>
                    <div class="check-row"><span>Wallet Uploader</span>${badge(checks.uploader)}</div>
                    <div class="row"><div class="label">Waktu Catat On-Chain</div><div class="value">${waktuChain ? new Date(waktuChain * 1000).toLocaleString('id-ID') : '-'}</div></div>
                    <div class="row"><div class="label">CID On-Chain</div><div class="value mono">${cidChain}</div></div>
                    <div class="row"><div class="label">Gateway URL On-Chain</div><div class="value mono">${gatewayChain}</div></div>
                    <div class="row"><div class="label">SHA-256 On-Chain</div><div class="value mono">${hashChain}</div></div>
                </div>
            `;
            detailBox.style.display = 'block';
        } catch (error) {
            console.error(error);
            const message = error?.shortMessage || error?.reason || error?.message || 'Verifikasi on-chain gagal.';
            setStatus('Verifikasi otomatis gagal: ' + message, 'warn');
        } finally {
            btn.disabled = false;
        }
    }

    btn.addEventListener('click', verifikasi);
    verifikasi();
});
</script>
@endif
</body>
</html>
