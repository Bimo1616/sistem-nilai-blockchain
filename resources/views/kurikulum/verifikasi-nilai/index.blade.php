@extends('layouts.dashboard')

@section('title', 'Verifikasi Nilai Kelas')
@section('page_title', 'Verifikasi Nilai Kelas')

@section('content')
    <div class="card">
        <div style="margin-bottom: 15px;">
            <h2 style="margin: 0;">Daftar Kelas</h2>
            <p style="margin: 5px 0 0; color: #6b7280;">
                Pilih kelas untuk melihat detail nilai dan melakukan verifikasi tahap pertama.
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Wali Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Rekap</th>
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
                                {{ $item->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->periodeSemester->tahun_ajaran ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->periodeSemester->semester ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->waliKelas->nama ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->rekapKelas->status_rekap ?? 'Belum Dicek' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <a href="{{ route('kurikulum.verifikasi-nilai.show', $item->id_kelas_periode) }}"
                                   style="background: #2563eb; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    Detail Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada data kelas periode.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection