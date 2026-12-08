@extends('layouts.dashboard')

@section('title', 'Data Kelas Periode')
@section('page_title', 'Data Kelas Periode')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div>
                <h2 style="margin: 0;">Data Kelas Periode</h2>
                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola kelas berdasarkan tahun ajaran, semester, dan wali kelas.
                </p>
            </div>

            <a href="{{ route('admin.kelas-periode.create') }}"
               style="background: #2563eb; color: white; padding: 10px 14px; border-radius: 8px; text-decoration: none;">
                + Tambah Kelas Periode
            </a>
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Wali Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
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
                                {{ $item->kode_kelas_periode }}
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
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if(($item->status_siklus ?? 'Aktif') === 'Arsip')
                                    <span style="background:#e2e8f0;color:#334155;padding:4px 8px;border-radius:999px;font-size:12px;font-weight:700;">
                                        Arsip{{ $item->jenis_arsip ? ' · '.$item->jenis_arsip : '' }}
                                    </span>
                                @elseif($item->status_aktif)
                                    <span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 999px; font-size: 12px;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 8px; border-radius: 999px; font-size: 12px;">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                @if(($item->status_siklus ?? 'Aktif') === 'Arsip')
                                    <span style="color:#64748b;font-size:12px;font-weight:700;">Terkunci · Histori</span>
                                @else
                                    <a href="{{ route('admin.kelas-periode.edit', $item->id_kelas_periode) }}"
                                       style="background: #f59e0b; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.kelas-periode.destroy', $item->id_kelas_periode) }}"
                                          method="POST"
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Yakin ingin menghapus data kelas periode ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="background: #dc2626; color: white; padding: 7px 10px; border: none; border-radius: 6px; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada data kelas periode.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection