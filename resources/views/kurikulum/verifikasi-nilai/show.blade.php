@extends('layouts.dashboard')

@section('title', 'Detail Verifikasi Nilai')
@section('page_title', 'Detail Verifikasi Nilai')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Detail Nilai Kelas</h2>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Kelas:</strong> {{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</p>
            <p><strong>Periode:</strong> {{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} - {{ $kelasPeriode->periodeSemester->semester ?? '-' }}</p>
            <p><strong>Wali Kelas:</strong> {{ $kelasPeriode->waliKelas->nama ?? '-' }}</p>
            <p><strong>Status Rekap:</strong> {{ $kelasPeriode->rekapKelas->status_rekap ?? 'Belum Dicek' }}</p>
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

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px;">
            <div style="background: #eff6ff; padding: 15px; border-radius: 10px;">
                <strong>Jumlah Siswa</strong>
                <div style="font-size: 24px; margin-top: 8px;">{{ $kelengkapan['jumlah_siswa'] }}</div>
            </div>

            <div style="background: #f0fdf4; padding: 15px; border-radius: 10px;">
                <strong>Jumlah Mapel</strong>
                <div style="font-size: 24px; margin-top: 8px;">{{ $kelengkapan['jumlah_mata_pelajaran'] }}</div>
            </div>

            <div style="background: #fefce8; padding: 15px; border-radius: 10px;">
                <strong>Nilai Seharusnya</strong>
                <div style="font-size: 24px; margin-top: 8px;">{{ $kelengkapan['jumlah_nilai_seharusnya'] }}</div>
            </div>

            <div style="background: #fff7ed; padding: 15px; border-radius: 10px;">
                <strong>Nilai Masuk</strong>
                <div style="font-size: 24px; margin-top: 8px;">{{ $kelengkapan['jumlah_nilai_masuk'] }}</div>
            </div>
        </div>

        @if($kelengkapan['lengkap'])
            <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                Nilai sudah lengkap. Kurikulum dapat melakukan verifikasi tahap pertama.
            </div>
        @else
            <div style="background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                Nilai belum lengkap. Masih terdapat siswa yang belum memiliki nilai pada mata pelajaran tertentu.
            </div>
        @endif

        <div style="overflow-x: auto; margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nama Siswa</th>

                        @foreach($pengampuMapel as $mapel)
                            <th style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $mapel->mataPelajaran->kode_mapel ?? '-' }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggotaKelas as $anggota)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $anggota->siswa->nis ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $anggota->siswa->nama ?? '-' }}
                            </td>

                            @foreach($pengampuMapel as $mapel)
                                @php
                                    $key = $anggota->id_siswa . '-' . $mapel->id_mata_pelajaran;
                                    $nilai = $nilaiMapel[$key] ?? null;
                                @endphp

                                <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                    @if($nilai && $nilai->status_nilai === 'Dikirim')
                                        <span style="color: #166534; font-weight: bold;">
                                            {{ $nilai->nilai_akhir }}
                                        </span>
                                    @elseif($nilai && $nilai->status_nilai === 'Draft')
                                        <span style="color: #92400e;">
                                            Draft
                                        </span>
                                    @else
                                        <span style="color: #991b1b;">
                                            Belum Ada
                                        </span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 3 + $pengampuMapel->count() }}" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada siswa aktif pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kelasPeriode->rekapKelas && $kelasPeriode->rekapKelas->status_rekap === 'Diverifikasi Kurikulum')
            <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                Kelas ini sudah diverifikasi oleh Kurikulum pada
                {{ $kelasPeriode->rekapKelas->diverifikasi_kurikulum_pada?->format('d-m-Y H:i') }}.
            </div>
        @elseif($kelengkapan['lengkap'])
            <form action="{{ route('kurikulum.verifikasi-nilai.verifikasi', $kelasPeriode->id_kelas_periode) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin memverifikasi nilai kelas ini?')">
                @csrf

                <button type="submit"
                        style="background: #16a34a; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer;">
                    Verifikasi Nilai Kelas
                </button>
            </form>
        @else
            <button type="button"
                    disabled
                    style="background: #9ca3af; color: white; border: none; padding: 10px 14px; border-radius: 8px;">
                Verifikasi Tidak Tersedia
            </button>
        @endif

        <a href="{{ route('kurikulum.verifikasi-nilai.index') }}"
           style="margin-left: 8px; color: #374151;">
            Kembali
        </a>
    </div>
@endsection