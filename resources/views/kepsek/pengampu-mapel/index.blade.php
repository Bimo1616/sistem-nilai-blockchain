@extends('layouts.dashboard')

@section('title', 'Penugasan Guru Pengampu')
@section('page_title', 'Penugasan Guru Pengampu')

@section('content')
    <div class="card">
        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        ">
            <div>
                <h2 style="margin: 0;">Penugasan Guru Pengampu</h2>

                <p style="margin: 5px 0 0; color: #6b7280;">
                    Kelola penugasan guru untuk mata pelajaran dan kelas tertentu.
                </p>
            </div>

            <a href="{{ route('kepsek.pengampu-mapel.create') }}"
               style="
                   background: #2563eb;
                   color: white;
                   padding: 10px 14px;
                   border-radius: 8px;
                   text-decoration: none;
                   white-space: nowrap;
               ">
                + Tambah Penugasan
            </a>
        </div>

        @if(session('success'))
            <div style="
                background: #dcfce7;
                color: #166534;
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 15px;
            ">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="
                background: #fee2e2;
                color: #991b1b;
                padding: 10px;
                border-radius: 8px;
                margin-bottom: 15px;
            ">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Search Realtime --}}
        <div style="margin-bottom: 15px;">
            <label for="searchPengampu"
                   style="
                       display: block;
                       margin-bottom: 7px;
                       font-weight: 600;
                       color: #374151;
                   ">
                Cari Penugasan Guru Pengampu
            </label>

            <div style="
                position: relative;
                width: 100%;
                max-width: 520px;
            ">
                <input
                    type="text"
                    id="searchPengampu"
                    placeholder="Cari kode, kelas, periode, mata pelajaran, guru, atau status..."
                    autocomplete="off"
                    style="
                        width: 100%;
                        box-sizing: border-box;
                        padding: 11px 42px 11px 14px;
                        border: 1px solid #d1d5db;
                        border-radius: 8px;
                        font-size: 14px;
                        outline: none;
                    "
                >

                <button
                    type="button"
                    id="clearSearchPengampu"
                    title="Hapus pencarian"
                    style="
                        display: none;
                        position: absolute;
                        top: 50%;
                        right: 10px;
                        transform: translateY(-50%);
                        width: 27px;
                        height: 27px;
                        border: none;
                        border-radius: 50%;
                        background: #e5e7eb;
                        color: #374151;
                        font-size: 18px;
                        line-height: 1;
                        cursor: pointer;
                    "
                >
                    &times;
                </button>
            </div>

            <div id="searchInfoPengampu"
                 style="
                     margin-top: 7px;
                     color: #6b7280;
                     font-size: 13px;
                 ">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table
                id="tablePengampu"
                style="width: 100%; border-collapse: collapse;"
            >
                <thead>
                    <tr style="background: #f9fafb;">
                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            No
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Kode
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Kelas
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Periode
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Mata Pelajaran
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Guru
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Ditetapkan Oleh
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Status
                        </th>

                        <th style="border: 1px solid #e5e7eb; padding: 10px;">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody id="pengampuTableBody">
                    @forelse($pengampuMapel as $item)
                        @php
                            $kode = $item->kode_kelas_mapel ?? '';
                            $kelas = $item->kelasPeriode->kelas->nama_kelas ?? '-';
                            $tahunAjaran = $item->kelasPeriode->periodeSemester->tahun_ajaran ?? '-';
                            $semester = $item->kelasPeriode->periodeSemester->semester ?? '-';
                            $mataPelajaran = $item->mataPelajaran->nama_mata_pelajaran ?? '-';
                            $guru = $item->guru->nama ?? '-';
                            $ditetapkanOleh = $item->ditetapkanOleh->nama ?? '-';
                            $arsipKelas = ($item->kelasPeriode->status_siklus ?? 'Aktif') === 'Arsip';
                            $statusRekap = $item->kelasPeriode->rekapKelas->status_rekap ?? null;
                            $nilaiSudahDikirim = ($item->status_pengiriman_nilai ?? null) === 'Dikirim'
                                || $item->nilai_dikunci_pada;
                            $prosesAkademikTerkunci = in_array($statusRekap, [
                                'Menunggu Verifikasi Kurikulum',
                                'Diverifikasi Kurikulum',
                                'Divalidasi Kepala Sekolah',
                                'Siap Upload Blockchain',
                                'Tercatat di Blockchain',
                            ], true);
                            $penugasanTerkunci = $arsipKelas || $nilaiSudahDikirim || $prosesAkademikTerkunci;
                            $status = $penugasanTerkunci
                                ? ($arsipKelas ? 'Arsip Terkunci' : 'Nilai Dikirim Terkunci')
                                : ($item->status_aktif ? 'Aktif' : 'Tidak Aktif');

                            $searchData = strtolower(
                                $kode . ' ' .
                                $kelas . ' ' .
                                $tahunAjaran . ' ' .
                                $semester . ' ' .
                                $mataPelajaran . ' ' .
                                $guru . ' ' .
                                $ditetapkanOleh . ' ' .
                                $status
                            );
                        @endphp

                        <tr
                            class="pengampu-row"
                            data-search="{{ $searchData }}"
                        >
                            <td
                                class="nomor-pengampu"
                                style="
                                    border: 1px solid #e5e7eb;
                                    padding: 10px;
                                    text-align: center;
                                "
                            >
                                {{ $loop->iteration }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $kode }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $kelas }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $tahunAjaran }} - {{ $semester }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $mataPelajaran }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $guru }}
                            </td>

                            <td style="border: 1px solid #e5e7eb; padding: 10px;">
                                {{ $ditetapkanOleh }}
                            </td>

                            <td style="
                                border: 1px solid #e5e7eb;
                                padding: 10px;
                                text-align: center;
                            ">
                                @if($arsipKelas)
                                    <span style="background:#e2e8f0;color:#334155;padding:4px 8px;border-radius:999px;font-size:12px;white-space:nowrap;font-weight:700;">
                                        Arsip · Terkunci
                                    </span>
                                @elseif($nilaiSudahDikirim || $prosesAkademikTerkunci)
                                    <span style="background:#dcfce7;color:#166534;padding:4px 8px;border-radius:999px;font-size:12px;white-space:nowrap;font-weight:700;">
                                        Nilai Dikirim · Terkunci
                                    </span>
                                @elseif($item->status_aktif)
                                    <span style="
                                        background: #dcfce7;
                                        color: #166534;
                                        padding: 4px 8px;
                                        border-radius: 999px;
                                        font-size: 12px;
                                        white-space: nowrap;
                                    ">
                                        Aktif
                                    </span>
                                @else
                                    <span style="
                                        background: #fee2e2;
                                        color: #991b1b;
                                        padding: 4px 8px;
                                        border-radius: 999px;
                                        font-size: 12px;
                                        white-space: nowrap;
                                    ">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td style="
                                border: 1px solid #e5e7eb;
                                padding: 10px;
                                white-space: nowrap;
                            ">
                                @if($penugasanTerkunci)
                                    <span style="color:#64748b;font-size:12px;font-weight:700;">{{ $arsipKelas ? 'Histori' : 'Terkunci' }}</span>
                                @else
                                    <a
                                        href="{{ route('kepsek.pengampu-mapel.edit', $item->id_pengampu_mapel) }}"
                                        style="
                                            display: inline-block;
                                            background: #f59e0b;
                                            color: white;
                                            padding: 7px 10px;
                                            border-radius: 6px;
                                            text-decoration: none;
                                            margin-bottom: 3px;
                                        "
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('kepsek.pengampu-mapel.destroy', $item->id_pengampu_mapel) }}"
                                        method="POST"
                                        style="display: inline-block;"
                                        onsubmit="return confirm('Yakin ingin menghapus penugasan ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            style="
                                                background: #dc2626;
                                                color: white;
                                                padding: 7px 10px;
                                                border: none;
                                                border-radius: 6px;
                                                cursor: pointer;
                                            "
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyDataPengampu">
                            <td
                                colspan="9"
                                style="
                                    border: 1px solid #e5e7eb;
                                    padding: 15px;
                                    text-align: center;
                                "
                            >
                                Belum ada data penugasan guru pengampu.
                            </td>
                        </tr>
                    @endforelse

                    {{-- Pesan ketika hasil pencarian tidak ditemukan --}}
                    <tr id="noSearchResultPengampu" style="display: none;">
                        <td
                            colspan="9"
                            style="
                                border: 1px solid #e5e7eb;
                                padding: 15px;
                                text-align: center;
                                color: #6b7280;
                            "
                        >
                            Data penugasan guru pengampu tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('searchPengampu');
            const clearButton = document.getElementById('clearSearchPengampu');
            const searchInfo = document.getElementById('searchInfoPengampu');
            const noSearchResult = document.getElementById('noSearchResultPengampu');

            const rows = Array.from(
                document.querySelectorAll('.pengampu-row')
            );

            const normalizeText = function (text) {
                return String(text || '')
                    .toLowerCase()
                    .trim()
                    .replace(/\s+/g, ' ');
            };

            const updateSearch = function () {
                const keyword = normalizeText(searchInput.value);
                let totalVisible = 0;

                rows.forEach(function (row) {
                    const rowSearchData = normalizeText(
                        row.getAttribute('data-search')
                    );

                    const isMatch =
                        keyword === '' ||
                        rowSearchData.includes(keyword);

                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) {
                        totalVisible++;

                        const numberCell =
                            row.querySelector('.nomor-pengampu');

                        if (numberCell) {
                            numberCell.textContent = totalVisible;
                        }
                    }
                });

                clearButton.style.display =
                    keyword !== '' ? 'block' : 'none';

                if (rows.length === 0) {
                    searchInfo.textContent = '';
                    noSearchResult.style.display = 'none';
                    return;
                }

                if (keyword === '') {
                    searchInfo.textContent =
                        'Menampilkan ' + rows.length + ' data penugasan.';

                    noSearchResult.style.display = 'none';
                    return;
                }

                searchInfo.textContent =
                    'Ditemukan ' + totalVisible +
                    ' dari ' + rows.length + ' data penugasan.';

                noSearchResult.style.display =
                    totalVisible === 0 ? '' : 'none';
            };

            searchInput.addEventListener('input', updateSearch);

            clearButton.addEventListener('click', function () {
                searchInput.value = '';
                updateSearch();
                searchInput.focus();
            });

            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    searchInput.value = '';
                    updateSearch();
                    searchInput.focus();
                }
            });

            searchInput.addEventListener('focus', function () {
                searchInput.style.borderColor = '#2563eb';
                searchInput.style.boxShadow =
                    '0 0 0 3px rgba(37, 99, 235, 0.12)';
            });

            searchInput.addEventListener('blur', function () {
                searchInput.style.borderColor = '#d1d5db';
                searchInput.style.boxShadow = 'none';
            });

            updateSearch();
        });
    </script>
@endsection