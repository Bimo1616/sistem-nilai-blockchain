@extends('layouts.dashboard')

@section('title', 'Kelas Saya')
@section('page_title', 'Kelas Saya')

@section('content')
    <div class="card">
        <div style="margin-bottom: 15px;">
            <h2 style="margin: 0;">Kelas yang Diwalikan</h2>
            <p style="margin: 5px 0 0; color: #6b7280;">
                Berikut adalah daftar kelas yang menjadi tanggung jawab Anda sebagai Wali Kelas.
            </p>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tahun Ajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Semester</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Rekap</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Blockchain</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kelasPeriode as $item)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <strong>{{ $item->kelas->nama_kelas ?? '-' }}</strong>
                                @if(($item->status_siklus ?? 'Aktif') === 'Arsip')
                                    <div style="margin-top:5px;">
                                        <span style="background:#e2e8f0;color:#334155;padding:4px 7px;border-radius:999px;font-size:11px;font-weight:700;">
                                            Arsip{{ $item->jenis_arsip ? ' · '.$item->jenis_arsip : '' }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->periodeSemester->tahun_ajaran ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->periodeSemester->semester ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->rekapKelas->status_rekap ?? 'Belum Ada Rekap' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->rekapKelas?->arsipBlockchainKelas?->status_blockchain ?? 'Belum Diupload' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                @if($item->rekapKelas)
                                    <a href="{{ route('wali.blockchain.show', $item->rekapKelas->id_rekap_kelas) }}"
                                       style="display:inline-block;background:#2563eb;color:white;padding:7px 10px;border-radius:6px;text-decoration:none;margin:2px;">
                                        Detail
                                    </a>
                                    @if($item->rekapKelas?->arsipBlockchainKelas?->status_blockchain === 'Berhasil')
                                        <a href="{{ route('verifikasi-arsip.show', $item->rekapKelas->kode_rekap) }}"
                                           target="_blank"
                                           rel="noopener"
                                           style="display:inline-block;background:#7c3aed;color:white;padding:7px 10px;border-radius:6px;text-decoration:none;margin:2px;">
                                            Bukti Digital
                                        </a>
                                    @endif
                                @else
                                    <span style="color: #6b7280;">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada kelas yang diwalikan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection