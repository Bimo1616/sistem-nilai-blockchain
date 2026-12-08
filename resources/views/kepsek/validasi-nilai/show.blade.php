@extends('layouts.dashboard')

@section('title', 'Detail Validasi Nilai')
@section('page_title', 'Detail Validasi Nilai')

@section('content')
    <div class="card">
        <h2 style="margin-top: 0;">Detail Validasi Nilai Kelas</h2>

        <div style="background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Kode Rekap:</strong> {{ $rekapKelas->kode_rekap }}</p>
            <p><strong>Kelas:</strong> {{ $kelasPeriode->kelas->nama_kelas ?? '-' }}</p>
            <p><strong>Periode:</strong> {{ $kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }} - {{ $kelasPeriode->periodeSemester->semester ?? '-' }}</p>
            <p><strong>Wali Kelas:</strong> {{ $kelasPeriode->waliKelas->nama ?? '-' }}</p>
            <p><strong>Status Rekap:</strong> {{ $rekapKelas->status_rekap }}</p>
            <p><strong>Diverifikasi Kurikulum:</strong> {{ $rekapKelas->diverifikasi_kurikulum_pada?->format('d-m-Y H:i') ?? '-' }}</p>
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

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Rata-rata</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($anggotaKelas as $anggota)
                        @php
                            $total = 0;
                            $jumlah = 0;
                        @endphp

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

                                    if ($nilai && $nilai->status_nilai === 'Dikirim') {
                                        $total += $nilai->nilai_akhir;
                                        $jumlah++;
                                    }
                                @endphp

                                <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                    @if($nilai && $nilai->status_nilai === 'Dikirim')
                                        {{ $nilai->nilai_akhir }}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endforeach

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center; font-weight: bold;">
                                {{ $jumlah > 0 ? number_format($total / $jumlah, 2) : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 4 + $pengampuMapel->count() }}" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada siswa aktif pada kelas ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rekapKelas->status_rekap === 'Diverifikasi Kurikulum')
            <form action="{{ route('kepsek.validasi-nilai.validasi', $rekapKelas->id_rekap_kelas) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin memvalidasi nilai kelas ini? Setelah divalidasi, nilai akan siap diupload ke blockchain oleh Wali Kelas.')">
                @csrf

                <div style="margin-bottom: 12px;">
                    <label>Catatan Kepala Sekolah</label>
                    <textarea name="catatan_kepala_sekolah"
                              style="width: 100%; padding: 10px;"
                              placeholder="Opsional">Nilai telah divalidasi oleh Kepala Sekolah.</textarea>
                </div>

                <button type="submit"
                        style="background: #16a34a; color: white; border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer;">
                    Validasi Nilai Kelas
                </button>
            </form>
        @else
            <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 15px;">
                Nilai kelas ini sudah divalidasi oleh Kepala Sekolah atau sudah masuk tahap berikutnya.
            </div>
        @endif

        <a href="{{ route('kepsek.validasi-nilai.index') }}"
           style="display: inline-block; margin-top: 15px; color: #374151;">
            Kembali
        </a>
    </div>
@endsection