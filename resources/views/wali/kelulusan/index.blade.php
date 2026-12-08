@extends('layouts.dashboard')

@section('title', 'Kelulusan Kelas 9')
@section('page_title', 'Kelulusan Kelas 9')

@section('content')
    <div class="card">
        <div style="margin-bottom:18px;">
            <h2 style="margin:0 0 6px;">Kelulusan Kelas 9</h2>
            <p style="margin:0;color:#64748b;line-height:1.6;">
                Kelulusan hanya tersedia untuk kelas 9 semester Genap setelah rapor berhasil tercatat di blockchain.
                Status disimpan sebagai draft sampai seluruh siswa diproses.
            </p>
        </div>

        @if(session('success'))
            <div style="background:#dcfce7;color:#166534;padding:12px;border-radius:9px;margin-bottom:15px;">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:9px;margin-bottom:15px;">{{ $errors->first() }}</div>
        @endif

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:900px;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="border:1px solid #e2e8f0;padding:10px;">No</th>
                        <th style="border:1px solid #e2e8f0;padding:10px;">Kelas</th>
                        <th style="border:1px solid #e2e8f0;padding:10px;">Periode</th>
                        <th style="border:1px solid #e2e8f0;padding:10px;">Blockchain</th>
                        <th style="border:1px solid #e2e8f0;padding:10px;">Status Kelulusan</th>
                        <th style="border:1px solid #e2e8f0;padding:10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarKelas as $item)
                        @php
                            $rekap = $item->rekapKelas;
                            $blockchain = $rekap?->arsipBlockchainKelas;
                            $siap = ($item->periodeSemester->semester ?? null) === 'Genap'
                                && (int) ($item->kelas->tingkat ?? 0) === 9
                                && $rekap?->status_rekap === 'Tercatat di Blockchain'
                                && $blockchain?->status_blockchain === 'Berhasil'
                                && filled($blockchain?->transaction_hash);
                            $jumlahDraft = (int) ($statusDraft[$item->id_kelas_periode] ?? 0);
                            $jumlahFinal = (int) ($statusFinal[$item->id_kelas_periode] ?? 0);
                        @endphp
                        <tr>
                            <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">{{ $loop->iteration }}</td>
                            <td style="border:1px solid #e2e8f0;padding:10px;">
                                <strong>{{ $item->kelas->nama_kelas ?? '-' }}</strong>
                                <div style="font-size:12px;color:#64748b;">Tingkat {{ $item->kelas->tingkat ?? '-' }}</div>
                                @if(($item->status_siklus ?? 'Aktif') === 'Arsip')
                                    <div style="margin-top:5px;">
                                        <span style="background:#e2e8f0;color:#334155;padding:4px 7px;border-radius:999px;font-size:11px;font-weight:700;">
                                            Arsip{{ $item->jenis_arsip ? ' · '.$item->jenis_arsip : '' }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                            <td style="border:1px solid #e2e8f0;padding:10px;">{{ $item->periodeSemester->tahun_ajaran ?? '-' }} - {{ $item->periodeSemester->semester ?? '-' }}</td>
                            <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">
                                @if($blockchain?->status_blockchain === 'Berhasil' && $rekap?->status_rekap === 'Tercatat di Blockchain')
                                    <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:999px;font-weight:700;">Berhasil</span>
                                @else
                                    <span style="background:#f1f5f9;color:#64748b;padding:5px 9px;border-radius:999px;">Belum Selesai</span>
                                @endif
                            </td>
                            <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">
                                @if($jumlahFinal > 0)
                                    <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:999px;font-weight:700;">Sudah Final</span>
                                @elseif($jumlahDraft > 0)
                                    <span style="background:#fef3c7;color:#92400e;padding:5px 9px;border-radius:999px;font-weight:700;">Draft ({{ $jumlahDraft }})</span>
                                @elseif($siap)
                                    <span style="background:#ede9fe;color:#6d28d9;padding:5px 9px;border-radius:999px;font-weight:700;">Siap Diproses</span>
                                @else
                                    <span style="color:#94a3b8;">Belum Tersedia</span>
                                @endif
                            </td>
                            <td style="border:1px solid #e2e8f0;padding:10px;text-align:center;">
                                @if($siap || $jumlahDraft > 0 || $jumlahFinal > 0)
                                    <a href="{{ route('wali.kelulusan.show', $item->id_kelas_periode) }}"
                                       style="display:inline-block;background:#7c3aed;color:white;padding:8px 11px;border-radius:7px;text-decoration:none;font-weight:700;">
                                        {{ $jumlahFinal > 0 ? 'Lihat Hasil' : ($jumlahDraft > 0 ? 'Lanjutkan Draft' : 'Atur Kelulusan') }}
                                    </a>
                                @else
                                    <span style="color:#94a3b8;font-size:12px;">{{ (int) ($item->kelas->tingkat ?? 0) === 9 ? 'Selesaikan blockchain kelas 9 Genap' : 'Khusus tingkat 9' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="border:1px solid #e2e8f0;padding:16px;text-align:center;">Belum ada kelas yang diwalikan kepada Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
