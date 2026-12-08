@extends('layouts.dashboard')

@section('title', 'Data Kelas')
@section('page_title', 'Data Kelas')

@push('styles')
    <style>
        /*
        |--------------------------------------------------------------------------
        | Tabel Data Kelas
        |--------------------------------------------------------------------------
        */

        .kelas-table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #dbe3ec;
            border-radius: 13px;
            background: #ffffff;
        }

        .kelas-table {
            width: 100%;
            min-width: 780px;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
        }

        /*
        |--------------------------------------------------------------------------
        | Lebar kolom dibuat lebih press
        |--------------------------------------------------------------------------
        */

        .kelas-table col.kelas-col-number {
            width: 6%;
        }

        .kelas-table col.kelas-col-name {
            width: 18%;
        }

        .kelas-table col.kelas-col-level {
            width: 12%;
        }

        .kelas-table col.kelas-col-description {
            width: 30%;
        }

        .kelas-table col.kelas-col-status {
            width: 14%;
        }

        .kelas-table col.kelas-col-action {
            width: 14%;
        }

        /*
        |--------------------------------------------------------------------------
        | Header & Isi Tabel
        |--------------------------------------------------------------------------
        */

        .kelas-table th,
        .kelas-table td {
            padding: 10px 14px;
            vertical-align: middle;
            border-right: 1px solid #dbe3ec;
            border-bottom: 1px solid #e5eaf0;
        }

        .kelas-table th:last-child,
        .kelas-table td:last-child {
            border-right: none;
        }

        .kelas-table tbody tr:last-child td {
            border-bottom: none;
        }

        .kelas-table th {
            background: #f8fafc;
            color: #1e293b;
            font-size: 11px;
            font-weight: 800;
            line-height: 1.3;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: center;
            white-space: nowrap;
        }

        .kelas-table td {
            color: #334155;
            font-size: 12.5px;
            line-height: 1.45;
            background: #ffffff;
        }

        .kelas-table tbody tr:hover td {
            background: #f8fbff;
        }

        /*
        |--------------------------------------------------------------------------
        | Alignment
        |--------------------------------------------------------------------------
        */

        .kelas-text-center {
            text-align: center;
        }

        .kelas-text-left {
            text-align: left;
        }

        /*
        |--------------------------------------------------------------------------
        | Nama Kelas
        |--------------------------------------------------------------------------
        */

        .kelas-name-header {
            text-align: left !important;
        }

        .kelas-name-cell {
            text-align: left;
        }

        .kelas-name {
            display: block;
            font-size: 12.5px;
            font-weight: 750;
            color: #0f172a;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /*
        |--------------------------------------------------------------------------
        | Keterangan
        |--------------------------------------------------------------------------
        */

        .kelas-description-header {
            text-align: left !important;
        }

        .kelas-description-cell {
            text-align: left;
        }

        .kelas-description {
            display: block;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.4;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /*
        |--------------------------------------------------------------------------
        | Status & Aksi
        |--------------------------------------------------------------------------
        */

        .kelas-status-cell {
            text-align: center;
        }

        .kelas-action-cell {
            text-align: center;
        }

        .kelas-action-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .kelas-action-wrapper form {
            margin: 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Empty State
        |--------------------------------------------------------------------------
        */

        .kelas-empty {
            padding: 24px !important;
            text-align: center !important;
            color: #64748b !important;
        }

        /*
        |--------------------------------------------------------------------------
        | Responsive
        |--------------------------------------------------------------------------
        */

        @media (max-width: 768px) {
            .kelas-table {
                min-width: 760px;
            }

            .kelas-table th,
            .kelas-table td {
                padding: 9px 12px;
            }
        }
    </style>
@endpush

@section('content')
    <div class="card">
        @include('components.page-header', [
            'title' => 'Data Kelas',
            'subtitle' => 'Kelola master kelas SMPN 1 Astanajapura.',
            'route' => route('admin.kelas.create'),
            'buttonText' => 'Tambah Kelas'
        ])

        @include('components.alert')

        <div class="kelas-table-wrapper">
            <table class="table kelas-table">
                <colgroup>
                    <col class="kelas-col-number">
                    <col class="kelas-col-name">
                    <col class="kelas-col-level">
                    <col class="kelas-col-description">
                    <col class="kelas-col-status">
                    <col class="kelas-col-action">
                </colgroup>

                <thead>
                    <tr>
                        <th>No</th>
                        <th class="kelas-name-header">Nama Kelas</th>
                        <th>Tingkat</th>
                        <th class="kelas-description-header">Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kelas as $item)
                        <tr>
                            <td class="kelas-text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="kelas-name-cell">
                                <span class="kelas-name" title="{{ $item->nama_kelas }}">
                                    {{ $item->nama_kelas }}
                                </span>
                            </td>

                            <td class="kelas-text-center">
                                {{ $item->tingkat }}
                            </td>

                            <td class="kelas-description-cell">
                                <span class="kelas-description" title="{{ $item->keterangan ?: '-' }}">
                                    {{ $item->keterangan ?: '-' }}
                                </span>
                            </td>

                            <td class="kelas-status-cell">
                                @if($item->status_aktif)
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="kelas-action-cell">
                                <div class="kelas-action-wrapper">
                                    @include('components.action-buttons', [
                                        'editRoute' => route('admin.kelas.edit', $item->id_kelas),
                                        'deleteRoute' => route('admin.kelas.destroy', $item->id_kelas),
                                        'confirmMessage' => 'Yakin ingin menghapus kelas ini?'
                                    ])
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kelas-empty">
                                Belum ada data kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection