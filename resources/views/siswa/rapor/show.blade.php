@extends('layouts.dashboard')

@section('title', 'Detail Rapor')
@section('page_title', 'Detail Rapor')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Detail Rapor Siswa</h2>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Nama Siswa:</strong> {{ $raporSiswa->siswa->nama ?? '-' }}</p>
            <p><strong>NIS:</strong> {{ $raporSiswa->siswa->nis ?? '-' }}</p>
            <p><strong>Kelas:</strong> {{ $raporSiswa->kelasPeriode->kelas->nama_kelas ?? '-' }}</p>
            <p><strong>Periode:</strong> {{ $raporSiswa->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} - {{ $raporSiswa->kelasPeriode->periodeSemester->semester ?? '-' }}</p>
            <p><strong>Status Rapor:</strong> {{ $raporSiswa->status_rapor }}</p>
            <p><strong>Dibuat Pada:</strong> {{ $raporSiswa->dibuat_pada?->format('d-m-Y H:i') ?? '-' }}</p>
        </div>

        <div style="overflow-x: auto; margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kode Mapel</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Mata Pelajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Guru</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tugas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">UTS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">UAS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nilai Akhir</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Predikat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($nilaiMapel as $nilai)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $nilai->pengampuMapel->mataPelajaran->kode_mapel ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $nilai->pengampuMapel->mataPelajaran->nama_mata_pelajaran ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $nilai->pengampuMapel->guru->nama ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $nilai->nilai_tugas }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $nilai->nilai_uts }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $nilai->nilai_uas }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center; font-weight: bold;">
                                {{ $nilai->nilai_akhir }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $nilai->predikat }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada detail nilai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <h3 style="margin-top: 0;">Ringkasan Rapor</h3>
            <p><strong>Total Nilai:</strong> {{ $raporSiswa->total_nilai }}</p>
            <p><strong>Jumlah Mata Pelajaran:</strong> {{ $raporSiswa->jumlah_mata_pelajaran }}</p>
            <p><strong>Rata-rata:</strong> {{ $raporSiswa->rata_rata }}</p>
            <p><strong>Status:</strong> {{ $raporSiswa->status_rapor }}</p>
        </div>

        @if($arsipBlockchain)
            <div style="background:#f8fafc;border:1px solid #cbd5e1;padding:18px;border-radius:12px;margin-bottom:20px;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
                    <div>
                        <h3 style="margin:0 0 5px;">Bukti Digital Rapor</h3>
                        <p style="margin:0;color:#64748b;">
                            Bukti PDF siswa, manifest IPFS, dan transaksi blockchain untuk periode rapor ini.
                        </p>
                    </div>
                    <span style="background:{{ $arsipBlockchain->status_blockchain === 'Berhasil' ? '#dcfce7' : '#fef3c7' }};color:{{ $arsipBlockchain->status_blockchain === 'Berhasil' ? '#166534' : '#92400e' }};padding:6px 10px;border-radius:999px;font-weight:700;font-size:12px;">
                        {{ $arsipBlockchain->status_blockchain }}
                    </span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                    <div style="background:white;border:1px solid #e2e8f0;padding:14px;border-radius:10px;">
                        <h4 style="margin:0 0 10px;">PDF Rapor Siswa</h4>
                        <p style="margin:8px 0;"><strong>Status PDF:</strong> {{ $arsipRapor?->status_pdf ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Status IPFS:</strong> {{ $arsipRapor?->status_ipfs ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>SHA-256 PDF:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipRapor?->hash_sha256 ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>CID PDF:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipRapor?->cid_ipfs ?? '-' }}</p>
                        @if($pdfGatewayUrl)
                            <p style="margin:8px 0;"><strong>Full IPFS URL PDF:</strong></p>
                            <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $pdfGatewayUrl }}</p>
                        @endif
                    </div>

                    <div style="background:white;border:1px solid #e2e8f0;padding:14px;border-radius:10px;">
                        <h4 style="margin:0 0 10px;">Manifest Kelas</h4>
                        <p style="margin:8px 0;"><strong>CID Manifest:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipBlockchain->cid_manifest ?? $arsipIpfsKelas?->cid_manifest ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Full IPFS URL Manifest:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $manifestGatewayUrl ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>SHA-256 Manifest:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipBlockchain->hash_manifest ?? $arsipIpfsKelas?->hash_sha256_manifest ?? $arsipBlockchain->hash_arsip_nilai ?? '-' }}</p>
                    </div>

                    <div style="background:white;border:1px solid #e2e8f0;padding:14px;border-radius:10px;grid-column:1 / -1;">
                        <h4 style="margin:0 0 10px;">Bukti Blockchain</h4>
                        <p style="margin:8px 0;"><strong>Jaringan:</strong> {{ $arsipBlockchain->jaringan_blockchain ?? '-' }} @if($arsipBlockchain->chain_id) (Chain ID {{ $arsipBlockchain->chain_id }}) @endif</p>
                        <p style="margin:8px 0;"><strong>Smart Contract:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipBlockchain->alamat_smart_contract ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Wallet Pengunggah:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipBlockchain->wallet_address ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Transaction Hash:</strong></p>
                        <p style="margin:5px 0;word-break:break-all;font-family:monospace;font-size:12px;">{{ $arsipBlockchain->transaction_hash ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Block Number:</strong> {{ $arsipBlockchain->block_number ?? '-' }}</p>
                        <p style="margin:8px 0;"><strong>Waktu Pencatatan:</strong> {{ $arsipBlockchain->diupload_pada?->format('d-m-Y H:i:s') ?? '-' }}</p>
                    </div>
                </div>

                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;">
                    @if($pdfGatewayUrl)
                        <a href="{{ $pdfGatewayUrl }}" target="_blank" rel="noopener noreferrer" style="background:#047857;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka PDF di IPFS</a>
                    @endif
                    @if($manifestGatewayUrl)
                        <a href="{{ $manifestGatewayUrl }}" target="_blank" rel="noopener noreferrer" style="background:#0f766e;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka Manifest IPFS</a>
                    @endif
                    @if(filled($arsipBlockchain->explorer_url))
                        <a href="{{ $arsipBlockchain->explorer_url }}" target="_blank" rel="noopener noreferrer" style="background:#2563eb;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Buka Transaksi di Arbiscan</a>
                    @endif
                    <a href="{{ route('verifikasi-arsip.show', $raporSiswa->rekapKelas->kode_rekap) }}" target="_blank" rel="noopener" style="background:#7c3aed;color:white;text-decoration:none;padding:8px 11px;border-radius:7px;font-weight:700;">Verifikasi On-Chain</a>
                </div>
            </div>
        @else
            <div style="background: #fef3c7; color: #92400e; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                Rapor ini belum memiliki bukti blockchain.
            </div>
        @endif

        <a href="{{ route('siswa.rapor.index') }}"
           style="color: #374151;">
            Kembali
        </a>
    </div>
@endsection