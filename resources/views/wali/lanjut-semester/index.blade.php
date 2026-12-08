@extends('layouts.dashboard')

@section('title', 'Lanjut Semester')
@section('page_title', 'Lanjut Semester')

@section('content')
    <div style="max-width:1200px;margin:0 auto;">
        <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;padding:20px;margin-bottom:18px;">
            <h2 style="margin:0 0 6px;">Lanjut Semester Wali Kelas</h2>
            <p style="margin:0;color:#6b7280;line-height:1.6;">
                Fitur ini memindahkan seluruh siswa dari semester Ganjil ke semester Genap pada kelas dan tahun ajaran yang sama.
                Proses hanya tersedia setelah rapor semester Ganjil berhasil tercatat di blockchain.
            </p>
        </div>

        @if(session('success'))
            <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:12px 14px;border-radius:10px;margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px 14px;border-radius:10px;margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        <div style="background:white;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;">
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;min-width:850px;">
                    <thead style="background:#f9fafb;">
                        <tr>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Kelas</th>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Tahun Ajaran</th>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Semester</th>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Blockchain</th>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Status</th>
                            <th style="padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarKelas as $item)
                            @php
                                $rekap = $item->rekapKelas;
                                $blockchain = $rekap?->arsipBlockchainKelas;
                                $blockchainBerhasil = $rekap?->status_rekap === 'Tercatat di Blockchain'
                                    && $blockchain?->status_blockchain === 'Berhasil'
                                    && filled($blockchain?->transaction_hash);
                                $ganjil = ($item->periodeSemester->semester ?? null) === 'Ganjil';
                                $transisi = $item->transisiSemesterAsal;
                            @endphp
                            <tr>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;font-weight:700;">
                                    {{ $item->kelas->nama_kelas ?? '-' }}
                                </td>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;">
                                    {{ $item->periodeSemester->tahun_ajaran ?? '-' }}
                                </td>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;">
                                    {{ $item->periodeSemester->semester ?? '-' }}
                                </td>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;">
                                    @if($blockchainBerhasil)
                                        <span style="background:#dcfce7;color:#166534;padding:5px 9px;border-radius:999px;font-size:12px;font-weight:700;">Berhasil</span>
                                    @else
                                        <span style="background:#f3f4f6;color:#6b7280;padding:5px 9px;border-radius:999px;font-size:12px;font-weight:700;">Belum</span>
                                    @endif
                                </td>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;">
                                    @if($transisi)
                                        <span style="background:#dbeafe;color:#1d4ed8;padding:5px 9px;border-radius:999px;font-size:12px;font-weight:700;">
                                            Selesai → {{ $transisi->kelasPeriodeTujuan?->kelas?->nama_kelas ?? '-' }} Genap
                                        </span>
                                    @elseif(!$ganjil)
                                        <span style="color:#6b7280;">Bukan semester Ganjil</span>
                                    @elseif(!$blockchainBerhasil)
                                        <span style="color:#92400e;">Menunggu blockchain</span>
                                    @else
                                        <span style="color:#166534;font-weight:700;">Siap diproses</span>
                                    @endif
                                </td>
                                <td style="padding:12px;border-bottom:1px solid #f3f4f6;">
                                    @if($ganjil && $blockchainBerhasil)
                                        <a href="{{ route('wali.lanjut-semester.show', $item->id_kelas_periode) }}"
                                           style="display:inline-block;background:{{ $transisi ? '#2563eb' : '#16a34a' }};color:white;text-decoration:none;padding:8px 11px;border-radius:8px;font-weight:700;">
                                            {{ $transisi ? 'Lihat Hasil' : 'Proses Lanjut Semester' }}
                                        </a>
                                    @else
                                        <span style="color:#9ca3af;">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:24px;text-align:center;color:#6b7280;">Belum ada kelas periode untuk akun Wali Kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
