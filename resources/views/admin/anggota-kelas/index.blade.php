@extends('layouts.dashboard')

@section('title', 'Data Anggota Kelas')
@section('page_title', 'Data Anggota Kelas')

@section('content')
    <style>
        .anggota-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .anggota-search-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px;
            margin-bottom: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #f9fafb;
        }

        .anggota-search-box {
            position: relative;
            flex: 1 1 360px;
            max-width: 620px;
        }

        .anggota-search-box svg {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 19px;
            height: 19px;
            color: #6b7280;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .anggota-search-input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 42px 11px 42px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            color: #111827;
            font-size: 14px;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .anggota-search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .anggota-search-clear {
            position: absolute;
            top: 50%;
            right: 8px;
            display: none;
            width: 29px;
            height: 29px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #6b7280;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            transform: translateY(-50%);
        }

        .anggota-search-clear:hover {
            background: #e5e7eb;
            color: #111827;
        }

        .anggota-search-info {
            color: #4b5563;
            font-size: 14px;
            white-space: nowrap;
        }

        @media (max-width: 700px) {
            .anggota-header {
                align-items: stretch;
                flex-direction: column;
            }

            .anggota-header > a {
                width: 100%;
                box-sizing: border-box;
                text-align: center;
            }

            .anggota-search-box {
                flex-basis: 100%;
                max-width: none;
            }

            .anggota-search-info {
                width: 100%;
            }
        }
    </style>

    <div class="card">
        <div class="anggota-header">
            <div>
                <h2 style="margin: 0;">Data Anggota Kelas</h2>
                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola siswa yang tergabung dalam kelas pada periode semester tertentu.
                </p>
            </div>

            <a href="{{ route('admin.anggota-kelas.create') }}"
               style="background: #2563eb; color: white; padding: 10px 14px; border-radius: 8px; text-decoration: none;">
                + Tambah Anggota Kelas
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

        <div class="anggota-search-wrapper">
            <div class="anggota-search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.5-3.5"></path>
                </svg>

                <input
                    type="search"
                    id="anggotaSearchInput"
                    class="anggota-search-input"
                    placeholder="Cari siswa, NIS, kelas, tahun ajaran, semester, atau status..."
                    aria-label="Cari data anggota kelas"
                    autocomplete="off"
                >

                <button
                    type="button"
                    id="anggotaSearchClear"
                    class="anggota-search-clear"
                    title="Hapus pencarian"
                    aria-label="Hapus pencarian"
                >&times;</button>
            </div>

            <div id="anggotaSearchInfo" class="anggota-search-info" aria-live="polite">
                Menampilkan {{ $anggotaKelas->count() }} data
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table id="anggotaTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Siswa</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Kelas</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Tahun Ajaran</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Semester</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="anggotaTableBody">
                    @forelse($anggotaKelas as $item)
                        <tr
                            class="anggota-searchable-row"
                            data-search="{{ $item->siswa->nama ?? '' }} {{ $item->siswa->username ?? '' }} {{ $item->siswa->email ?? '' }} {{ $item->siswa->nis ?? '' }} {{ $item->kelasPeriode->kelas->nama_kelas ?? '' }} {{ $item->kelasPeriode->kelas->tingkat ?? '' }} {{ $item->kelasPeriode->kode_kelas_periode ?? '' }} {{ $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '' }} {{ $item->kelasPeriode->periodeSemester->semester ?? '' }} {{ $item->status_anggota }}"
                        >
                            <td class="anggota-row-number" style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->siswa->nama ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->siswa->nis ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->kelas->nama_kelas ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->kelasPeriode->periodeSemester->semester ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $item->status_anggota }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; white-space: nowrap;">
                                @if(($item->kelasPeriode->status_siklus ?? 'Aktif') === 'Arsip')
                                    <span style="background:#e2e8f0;color:#334155;padding:5px 8px;border-radius:999px;font-size:12px;font-weight:700;">
                                        Arsip · Terkunci
                                    </span>
                                @else
                                    <a href="{{ route('admin.anggota-kelas.edit', $item->id_anggota_kelas) }}"
                                       style="background: #f59e0b; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.anggota-kelas.destroy', $item->id_anggota_kelas) }}"
                                          method="POST"
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota kelas ini?')">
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
                        <tr id="anggotaEmptyDataRow">
                            <td colspan="8" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada data anggota kelas.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="anggotaNoResultRow" style="display: none;">
                        <td colspan="8" style="border: 1px solid #e5e7eb; padding: 18px; text-align: center; color: #6b7280;">
                            Data anggota kelas yang dicari tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('anggotaSearchInput');
            const clearButton = document.getElementById('anggotaSearchClear');
            const searchInfo = document.getElementById('anggotaSearchInfo');
            const noResultRow = document.getElementById('anggotaNoResultRow');
            const rows = Array.from(document.querySelectorAll('.anggota-searchable-row'));
            const totalRows = rows.length;

            const normalizeText = (value) => String(value || '')
                .toLocaleLowerCase('id-ID')
                .replace(/\s+/g, ' ')
                .trim();

            function filterAnggota() {
                const keyword = normalizeText(searchInput.value);
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const rowText = normalizeText(row.dataset.search);
                    const isMatch = keyword === '' || rowText.includes(keyword);

                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) {
                        visibleCount++;
                        const numberCell = row.querySelector('.anggota-row-number');
                        if (numberCell) {
                            numberCell.textContent = visibleCount;
                        }
                    }
                });

                clearButton.style.display = keyword ? 'block' : 'none';
                noResultRow.style.display = totalRows > 0 && visibleCount === 0 ? '' : 'none';

                if (keyword) {
                    searchInfo.textContent = 'Ditemukan ' + visibleCount + ' dari ' + totalRows + ' data';
                } else {
                    searchInfo.textContent = 'Menampilkan ' + totalRows + ' data';
                }
            }

            searchInput.addEventListener('input', filterAnggota);

            clearButton.addEventListener('click', function () {
                searchInput.value = '';
                filterAnggota();
                searchInput.focus();
            });

            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    searchInput.value = '';
                    filterAnggota();
                }
            });
        });
    </script>
@endsection
