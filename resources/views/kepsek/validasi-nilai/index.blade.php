@extends('layouts.dashboard')

@section('title', 'Validasi Nilai Kelas')
@section('page_title', 'Validasi Nilai Kelas')

@section('content')
    <div class="card">
        <div style="margin-bottom: 15px;">
            <h2 style="margin: 0;">Daftar Nilai Kelas</h2>
            <p style="margin: 5px 0 0; color: #6b7280;">
                Data nilai yang tampil adalah kelas yang sudah diverifikasi oleh Kurikulum.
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kode Rekap</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Periode</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Wali Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Diverifikasi Oleh</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapKelas as $item)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kode_rekap }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->kelas->nama_kelas ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                                -
                                {{ $item->kelasPeriode->periodeSemester->semester ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->waliKelas->nama ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kurikulum->nama ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->status_rekap }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <a href="{{ route('kepsek.validasi-nilai.show', $item->id_rekap_kelas) }}"
                                   style="background: #2563eb; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    Detail / Validasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada nilai kelas yang diverifikasi oleh Kurikulum.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection