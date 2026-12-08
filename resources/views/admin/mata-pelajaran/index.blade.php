@extends('layouts.dashboard')

@section('title', 'Data Mata Pelajaran')
@section('page_title', 'Data Mata Pelajaran')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <div>
                <h2 style="margin: 0;">Data Mata Pelajaran</h2>
                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola master mata pelajaran.
                </p>
            </div>

            <a href="{{ route('admin.mata-pelajaran.create') }}"
               style="background: #2563eb; color: white; padding: 10px 14px; border-radius: 8px; text-decoration: none;">
                + Tambah Mata Pelajaran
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
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kode</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Mata Pelajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kelompok</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">KKM</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mataPelajaran as $item)
                        <tr>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kode_mapel }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->nama_mata_pelajaran }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelompok_mapel ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $item->kkm }}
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
                                <a href="{{ route('admin.mata-pelajaran.edit', $item->id_mata_pelajaran) }}"
                                   style="background: #f59e0b; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.mata-pelajaran.destroy', $item->id_mata_pelajaran) }}"
                                      method="POST"
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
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
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection