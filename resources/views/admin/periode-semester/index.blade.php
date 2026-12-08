@extends('layouts.dashboard')

@section('title', 'Data Periode Semester')
@section('page_title', 'Data Periode Semester')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div>
                <h2 style="margin: 0;">Data Periode Semester</h2>
                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola tahun ajaran dan semester aktif.
                </p>
            </div>

            <a href="{{ route('admin.periode-semester.create') }}"
               style="background: #2563eb; color: white; padding: 10px 14px; border-radius: 8px; text-decoration: none;">
                + Tambah Periode
            </a>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                {{ session('error') }}
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tahun Ajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Semester</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tanggal Mulai</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tanggal Selesai</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodeSemester as $item)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->tahun_ajaran }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->semester }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->tanggal_mulai ? $item->tanggal_mulai->format('d-m-Y') : '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->tanggal_selesai ? $item->tanggal_selesai->format('d-m-Y') : '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                @if($item->status_aktif)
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
                                <a href="{{ route('admin.periode-semester.edit', $item->id_periode_semester) }}"
                                   style="background: #f59e0b; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.periode-semester.destroy', $item->id_periode_semester) }}"
                                      method="POST"
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus periode ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background: #dc2626; color: white; padding: 7px 10px; border: none; border-radius: 6px; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada data periode semester.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection