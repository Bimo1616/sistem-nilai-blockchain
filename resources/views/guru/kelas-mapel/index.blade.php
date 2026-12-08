@extends('layouts.dashboard')

@section('title', 'Daftar Kelas Mapel')
@section('page_title', 'Daftar Kelas dan Mata Pelajaran yang Diampu')

@section('content')
    <div class="card">
        <div style="margin-bottom: 15px;">
            <h2 style="margin: 0;">Daftar Kelas Mapel</h2>
            <p style="margin: 5px 0 0; color: #6b7280;">
                Berikut adalah daftar kelas dan mata pelajaran yang ditugaskan kepada Anda oleh Kepala Sekolah.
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kode</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tahun Ajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Semester</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Mata Pelajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Nilai</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasMapel as $item)
                        @php
                            $kelasArsip = ($item->kelasPeriode->status_siklus ?? 'Aktif') === 'Arsip';
                            $nilaiSudahDikirim = ($item->status_pengiriman_nilai ?? null) === 'Dikirim'
                                || $item->nilai_dikunci_pada
                                || $item->nilaiMapel->contains(fn ($nilai) => $nilai->status_nilai === 'Dikirim');
                            $nilaiTerkunci = $kelasArsip || $nilaiSudahDikirim;
                        @endphp
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kode_kelas_mapel }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <strong>{{ $item->kelasPeriode->kelas->nama_kelas ?? '-' }}</strong>
                                @if(($item->kelasPeriode->status_siklus ?? 'Aktif') === 'Arsip')
                                    <div style="margin-top:5px;">
                                        <span style="background:#e2e8f0;color:#334155;padding:4px 7px;border-radius:999px;font-size:11px;font-weight:700;">Arsip</span>
                                    </div>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->semester ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->mataPelajaran->nama_mata_pelajaran ?? '-' }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                <div style="margin-bottom:6px;">{{ $item->nilaiMapel->count() }} data</div>
                                @if($nilaiSudahDikirim)
                                    <span style="display:inline-block;background:#dcfce7;color:#166534;padding:4px 8px;border-radius:999px;font-size:11px;font-weight:700;">Dikirim · Terkunci</span>
                                    @if($item->nilai_dikunci_pada)
                                        <div style="font-size:11px;color:#64748b;margin-top:5px;">{{ $item->nilai_dikunci_pada->format('d-m-Y H:i') }}</div>
                                    @endif
                                @elseif(($item->status_pengiriman_nilai ?? 'Belum Diinput') === 'Draft')
                                    <span style="display:inline-block;background:#fef3c7;color:#92400e;padding:4px 8px;border-radius:999px;font-size:11px;font-weight:700;">Draft</span>
                                @else
                                    <span style="display:inline-block;background:#f3f4f6;color:#6b7280;padding:4px 8px;border-radius:999px;font-size:11px;font-weight:700;">Belum Diinput</span>
                                @endif
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                <a href="{{ route('guru.kelas-mapel.input-nilai', $item->id_pengampu_mapel) }}"
                                style="background: {{ $nilaiTerkunci ? '#64748b' : '#2563eb' }}; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    {{ $nilaiTerkunci ? 'Lihat Nilai' : 'Input Nilai' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada kelas atau mata pelajaran yang ditugaskan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection