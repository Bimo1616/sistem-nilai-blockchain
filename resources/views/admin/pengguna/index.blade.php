@extends('layouts.dashboard')

@section('title', 'Data Pengguna')
@section('page_title', 'Data Pengguna')

@section('content')
    <style>
        .pengguna-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .pengguna-search-wrapper {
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

        .pengguna-search-box {
            position: relative;
            flex: 1 1 360px;
            max-width: 560px;
        }

        .pengguna-search-box svg {
            position: absolute;
            top: 50%;
            left: 13px;
            width: 19px;
            height: 19px;
            color: #6b7280;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .pengguna-search-input {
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

        .pengguna-search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .pengguna-search-clear {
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

        .pengguna-search-clear:hover {
            background: #e5e7eb;
            color: #111827;
        }

        .pengguna-search-info {
            color: #4b5563;
            font-size: 14px;
            white-space: nowrap;
        }

        @media (max-width: 700px) {
            .pengguna-header {
                align-items: stretch;
                flex-direction: column;
            }

            .pengguna-header > a {
                width: 100%;
                box-sizing: border-box;
                text-align: center;
            }

            .pengguna-search-box {
                flex-basis: 100%;
                max-width: none;
            }

            .pengguna-search-info {
                width: 100%;
            }
        }
    </style>

    <div class="card">
        <div class="pengguna-header">
            <div>
                <h2 style="margin: 0;">Data Pengguna</h2>
                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola akun pengguna sistem.
                </p>
            </div>

            <a href="{{ route('admin.pengguna.create') }}"
               style="background: #2563eb; color: white; padding: 10px 14px; border-radius: 8px; text-decoration: none;">
                + Tambah Pengguna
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

        <div class="pengguna-search-wrapper">
            <div class="pengguna-search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-3.5-3.5"></path>
                </svg>

                <input
                    type="search"
                    id="penggunaSearchInput"
                    class="pengguna-search-input"
                    placeholder="Cari nama, username, role, NIS, NIP, status akun, atau status akademik..."
                    aria-label="Cari data pengguna"
                    autocomplete="off"
                >

                <button
                    type="button"
                    id="penggunaSearchClear"
                    class="pengguna-search-clear"
                    title="Hapus pencarian"
                    aria-label="Hapus pencarian"
                >&times;</button>
            </div>

            <div id="penggunaSearchInfo" class="pengguna-search-info" aria-live="polite">
                Menampilkan {{ $pengguna->count() }} data
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table id="penggunaTable" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">No</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Nama</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Username</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Role</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIS</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">NIP</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Akun</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Status Akademik</th>
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="penggunaTableBody">
                    @forelse($pengguna as $item)
                        <tr
                            class="pengguna-searchable-row"
                            data-search="{{ $item->nama }} {{ $item->username }} {{ $item->email }} {{ $item->role }} {{ $item->nis }} {{ $item->nip }} {{ $item->jenis_kelamin }} {{ $item->no_hp }} {{ $item->alamat }} {{ $item->status_pengguna }} {{ $item->status_akademik }}"
                        >
                            <td class="pengguna-row-number" style="border: 1px solid #e5e7eb; padding: 10px; text-align: center;">
                                {{ $loop->iteration }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->nama }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->username }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->role }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->nis ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->nip ?? '-' }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $item->status_pengguna }}
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                @if($item->role === 'Siswa')
                                    @php $statusAkademik = $item->status_akademik ?: 'Aktif'; @endphp
                                    <span style="font-weight:700;color:{{ $statusAkademik === 'Lulus' ? '#166534' : ($statusAkademik === 'Pindah' ? '#9a3412' : '#1d4ed8') }};">
                                        {{ $statusAkademik }}
                                    </span>
                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td style="border: 1px solid #e5e7eb; padding: 10px; white-space: nowrap;">
                                <a href="{{ route('admin.pengguna.edit', $item->id_pengguna) }}"
                                   style="background: #f59e0b; color: white; padding: 7px 10px; border-radius: 6px; text-decoration: none;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.pengguna.destroy', $item->id_pengguna) }}"
                                      method="POST"
                                      style="display: inline-block;"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        <tr id="penggunaEmptyDataRow">
                            <td colspan="9" style="border: 1px solid #e5e7eb; padding: 15px; text-align: center;">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="penggunaNoResultRow" style="display: none;">
                        <td colspan="9" style="border: 1px solid #e5e7eb; padding: 18px; text-align: center; color: #6b7280;">
                            Data pengguna yang dicari tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('penggunaSearchInput');
            const clearButton = document.getElementById('penggunaSearchClear');
            const searchInfo = document.getElementById('penggunaSearchInfo');
            const noResultRow = document.getElementById('penggunaNoResultRow');
            const rows = Array.from(document.querySelectorAll('.pengguna-searchable-row'));
            const totalRows = rows.length;

            const normalizeText = (value) => String(value || '')
                .toLocaleLowerCase('id-ID')
                .replace(/\s+/g, ' ')
                .trim();

            function filterPengguna() {
                const keyword = normalizeText(searchInput.value);
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const rowText = normalizeText(row.dataset.search);
                    const isMatch = keyword === '' || rowText.includes(keyword);

                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) {
                        visibleCount++;
                        const numberCell = row.querySelector('.pengguna-row-number');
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

            searchInput.addEventListener('input', filterPengguna);

            clearButton.addEventListener('click', function () {
                searchInput.value = '';
                filterPengguna();
                searchInput.focus();
            });

            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    searchInput.value = '';
                    filterPengguna();
                }
            });
        });
    </script>
@endsection
