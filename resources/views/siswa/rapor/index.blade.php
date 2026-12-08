@extends('layouts.dashboard')

@section('title', 'Rapor Saya')
@section('page_title', 'Rapor Saya')

@section('content')
    <div class="card">
        <div style="margin-bottom: 15px;">
            <h2 style="margin: 0;">Daftar Rapor</h2>
            <p style="margin: 5px 0 0; color: #6b7280;">
                Berikut adalah daftar rapor atau nilai final yang tersedia untuk Anda.
            </p>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Jumlah Mapel</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Rata-rata</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Rapor</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Blockchain</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($raporSiswa as $item)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->kelas->nama_kelas ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->semester ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $item->jumlah_mata_pelajaran }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center; font-weight: bold;">
                                {{ $item->rata_rata }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->status_rapor }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->rekapKelas?->arsipBlockchainKelas?->status_blockchain ?? 'Belum Diupload' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <a href="{{ route('siswa.rapor.show', $item->id_rapor_siswa) }}"
                                   style="display:inline-block;background:#2563eb;color:white;padding:7px 10px;border-radius:6px;text-decoration:none;margin:2px;">
                                    Detail Rapor
                                </a>
                                @if($item->rekapKelas?->arsipBlockchainKelas?->status_blockchain === 'Berhasil')
                                    <a href="{{ route('verifikasi-arsip.show', $item->rekapKelas->kode_rekap) }}"
                                       target="_blank"
                                       rel="noopener"
                                       style="display:inline-block;background:#7c3aed;color:white;padding:7px 10px;border-radius:6px;text-decoration:none;margin:2px;">
                                        Bukti Digital
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada rapor yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection