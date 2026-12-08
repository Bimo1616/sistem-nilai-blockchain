@extends('layouts.dashboard')

@section('title', 'Dashboard Kurikulum')
@section('page_title', 'Dashboard Kurikulum')

@push('styles')
    <style>
        .kurikulum-welcome {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;

            margin-bottom: 20px;
            padding: 22px;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(37, 99, 235, 0.13),
                    transparent 34%
                ),
                linear-gradient(
                    135deg,
                    #ffffff,
                    #eff6ff
                );

            border: 1px solid #bfdbfe;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .kurikulum-welcome-title {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kurikulum-welcome-description {
            max-width: 720px;
            margin: 7px 0 0;

            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .kurikulum-period {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;

            padding: 9px 12px;

            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 11px;

            color: #1e3a8a;
            font-size: 12px;
            font-weight: 700;
        }

        /* Card statistik */

        .kurikulum-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .kurikulum-stat-card {
            position: relative;
            min-height: 145px;
            overflow: hidden;

            padding: 19px;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .kurikulum-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .kurikulum-stat-card::after {
            content: "";

            position: absolute;
            top: -34px;
            right: -34px;

            width: 105px;
            height: 105px;

            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .kurikulum-stat-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .kurikulum-stat-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 20px;
        }

        .kurikulum-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .kurikulum-icon-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .kurikulum-icon-cyan {
            background: #cffafe;
            color: #155e75;
        }

        .kurikulum-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .kurikulum-stat-label {
            position: relative;
            z-index: 2;

            margin-top: 17px;

            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .kurikulum-stat-value {
            position: relative;
            z-index: 2;

            margin-top: 3px;

            color: #0f172a;
            font-size: 29px;
            font-weight: 850;
            line-height: 1.2;
        }

        .kurikulum-stat-description {
            position: relative;
            z-index: 2;

            margin-top: 7px;

            color: #94a3b8;
            font-size: 11.5px;
        }

        /* Chart */

        .kurikulum-chart-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.3fr)
                minmax(340px, 0.7fr);

            gap: 18px;
            margin-bottom: 20px;
        }

        .kurikulum-chart-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .kurikulum-chart-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kurikulum-chart-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .kurikulum-chart-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .kurikulum-chart-legend {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;

            color: #64748b;
            font-size: 10.5px;
            font-weight: 650;
        }

        .kurikulum-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .kurikulum-legend-color {
            width: 9px;
            height: 9px;
            border-radius: 3px;
        }

        .legend-green {
            background: #16a34a;
        }

        .legend-orange {
            background: #f59e0b;
        }

        .kurikulum-chart-body {
            padding: 20px;
        }

        .kurikulum-chart-container {
            position: relative;
            width: 100%;
            min-height: 320px;
        }

        .kurikulum-doughnut-container {
            position: relative;
            width: 100%;
            height: 320px;
        }

        .kurikulum-empty-chart {
            min-height: 300px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 25px;
            text-align: center;
        }

        .kurikulum-empty-chart-icon {
            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 13px;
            border-radius: 17px;

            background: #f1f5f9;
            color: #64748b;
            font-size: 26px;
        }

        .kurikulum-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .kurikulum-empty-chart p {
            max-width: 380px;
            margin: 6px 0 0;

            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Tabel */

        .kurikulum-table-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .kurikulum-table-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kurikulum-table-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .kurikulum-table-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
        }

        .kurikulum-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .kurikulum-table {
            width: 100%;
            min-width: 1000px;

            border-collapse: separate;
            border-spacing: 0;
        }

        .kurikulum-table th {
            padding: 12px 14px;

            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;

            color: #475569;
            font-size: 10.5px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            white-space: nowrap;
        }

        .kurikulum-table td {
            padding: 12px 14px;

            border-bottom: 1px solid #edf2f7;

            color: #334155;
            font-size: 12px;
            vertical-align: middle;
        }

        .kurikulum-table tbody tr:last-child td {
            border-bottom: none;
        }

        .kurikulum-table tbody tr:hover {
            background: #f8fbff;
        }

        .kurikulum-progress {
            width: 145px;
        }

        .kurikulum-progress-information {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;

            margin-bottom: 5px;

            color: #64748b;
            font-size: 10px;
        }

        .kurikulum-progress-track {
            width: 100%;
            height: 7px;

            overflow: hidden;

            background: #e2e8f0;
            border-radius: 999px;
        }

        .kurikulum-progress-fill {
            width: 0;
            height: 100%;

            background: linear-gradient(
                90deg,
                #22c55e,
                #16a34a
            );

            border-radius: 999px;
            transition: width 0.4s ease;
        }

        .kurikulum-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 4px 9px;

            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kurikulum-status::before {
            content: "";

            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .kurikulum-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .kurikulum-status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .kurikulum-status-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .kurikulum-check-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;

            min-height: 35px;
            padding: 7px 11px;

            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;

            font-size: 11.5px;
            font-weight: 700;

            transition:
                background 0.18s ease,
                transform 0.18s ease;
        }

        .kurikulum-check-button:hover {
            background: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .kurikulum-empty-table {
            padding: 32px !important;
            text-align: center;
            color: #64748b !important;
        }

        /* Responsive */

        @media (max-width: 1250px) {
            .kurikulum-stat-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kurikulum-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .kurikulum-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .kurikulum-welcome-title {
                font-size: 19px;
            }

            .kurikulum-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .kurikulum-stat-card {
                min-height: auto;
            }

            .kurikulum-chart-header,
            .kurikulum-table-header {
                flex-direction: column;
            }

            .kurikulum-chart-legend {
                justify-content: flex-start;
            }

            .kurikulum-chart-body {
                padding: 15px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan Kurikulum --}}
    <section class="kurikulum-welcome">
        <div>
            <h2 class="kurikulum-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="kurikulum-welcome-description">
                Pantau kelengkapan nilai seluruh kelas dan lakukan
                verifikasi sebelum nilai diteruskan kepada Kepala Sekolah.
            </p>
        </div>

        <div class="kurikulum-period">
            <span>📅</span>

            @if($periodeAktif)
                <span>
                    {{ $periodeAktif->tahun_ajaran }}
                    ·
                    {{ $periodeAktif->semester }}
                </span>
            @else
                <span>Belum ada periode aktif</span>
            @endif
        </div>
    </section>

    {{-- Card statistik --}}
    <section class="kurikulum-stat-grid">

        <article class="kurikulum-stat-card">
            <div class="kurikulum-stat-top">
                <div class="kurikulum-stat-icon kurikulum-icon-blue">
                    🏫
                </div>

                <span class="badge">
                    Periode aktif
                </span>
            </div>

            <div class="kurikulum-stat-label">
                Total Kelas Aktif
            </div>

            <div class="kurikulum-stat-value">
                {{ number_format($totalKelasAktif, 0, ',', '.') }}
            </div>

            <div class="kurikulum-stat-description">
                Kelas yang berjalan pada periode semester
            </div>
        </article>

        <article class="kurikulum-stat-card">
            <div class="kurikulum-stat-top">
                <div class="kurikulum-stat-icon kurikulum-icon-orange">
                    !
                </div>

                <span class="badge badge-warning">
                    Perlu dilengkapi
                </span>
            </div>

            <div class="kurikulum-stat-label">
                Nilai Belum Lengkap
            </div>

            <div class="kurikulum-stat-value">
                {{ number_format($totalBelumLengkap, 0, ',', '.') }}
            </div>

            <div class="kurikulum-stat-description">
                Kelas yang nilai siswanya belum lengkap
            </div>
        </article>

        <article class="kurikulum-stat-card">
            <div class="kurikulum-stat-top">
                <div class="kurikulum-stat-icon kurikulum-icon-cyan">
                    ⌛
                </div>

                <span class="badge badge-info">
                    Siap diperiksa
                </span>
            </div>

            <div class="kurikulum-stat-label">
                Menunggu Verifikasi
            </div>

            <div class="kurikulum-stat-value">
                {{ number_format($totalMenungguVerifikasi, 0, ',', '.') }}
            </div>

            <div class="kurikulum-stat-description">
                Kelas dengan nilai lengkap dan siap diverifikasi
            </div>
        </article>

        <article class="kurikulum-stat-card">
            <div class="kurikulum-stat-top">
                <div class="kurikulum-stat-icon kurikulum-icon-green">
                    ✓
                </div>

                <span class="badge badge-success">
                    Selesai
                </span>
            </div>

            <div class="kurikulum-stat-label">
                Sudah Diverifikasi
            </div>

            <div class="kurikulum-stat-value">
                {{ number_format($totalSudahDiverifikasi, 0, ',', '.') }}
            </div>

            <div class="kurikulum-stat-description">
                Nilai kelas yang telah diverifikasi Kurikulum
            </div>
        </article>
    </section>

    {{-- Chart --}}
    <section class="kurikulum-chart-grid">

        {{-- Chart kelengkapan nilai --}}
        <article class="kurikulum-chart-card">
            <header class="kurikulum-chart-header">
                <div>
                    <h3 class="kurikulum-chart-title">
                        Kelengkapan Nilai Setiap Kelas
                    </h3>

                    <p class="kurikulum-chart-description">
                        Perbandingan nilai yang sudah masuk dan nilai
                        yang belum dikirim oleh Guru Mata Pelajaran.
                    </p>
                </div>

                <div class="kurikulum-chart-legend">
                    <span class="kurikulum-legend-item">
                        <span
                            class="kurikulum-legend-color legend-green"
                        ></span>

                        Nilai masuk
                    </span>

                    <span class="kurikulum-legend-item">
                        <span
                            class="kurikulum-legend-color legend-orange"
                        ></span>

                        Belum masuk
                    </span>
                </div>
            </header>

            <div class="kurikulum-chart-body">
                @if(count($chartKelasLabels) > 0)
                    <div
                        class="kurikulum-chart-container"
                        data-chart-height="{{
                            max(
                                320,
                                count($chartKelasLabels) * 58
                            )
                        }}"
                    >
                        <canvas
                            id="kelengkapanNilaiChart"
                            aria-label="Chart kelengkapan nilai kelas"
                        ></canvas>
                    </div>
                @else
                    <div class="kurikulum-empty-chart">
                        <div class="kurikulum-empty-chart-icon">
                            🏫
                        </div>

                        <strong>
                            Belum ada kelas aktif
                        </strong>

                        <p>
                            Aktifkan kelas periode terlebih dahulu
                            agar data kelengkapan dapat ditampilkan.
                        </p>
                    </div>
                @endif
            </div>
        </article>

        {{-- Chart status verifikasi --}}
        <article class="kurikulum-chart-card">
            <header class="kurikulum-chart-header">
                <div>
                    <h3 class="kurikulum-chart-title">
                        Status Verifikasi Kelas
                    </h3>

                    <p class="kurikulum-chart-description">
                        Ringkasan status seluruh kelas pada periode aktif.
                    </p>
                </div>
            </header>

            <div class="kurikulum-chart-body">
                @if($totalKelasAktif > 0)
                    <div class="kurikulum-doughnut-container">
                        <canvas
                            id="statusVerifikasiChart"
                            aria-label="Chart status verifikasi kelas"
                        ></canvas>
                    </div>
                @else
                    <div class="kurikulum-empty-chart">
                        <div class="kurikulum-empty-chart-icon">
                            📊
                        </div>

                        <strong>
                            Belum ada data status
                        </strong>

                        <p>
                            Status verifikasi akan muncul setelah
                            tersedia kelas periode aktif.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </section>

    {{-- Tabel kelas yang perlu diperiksa --}}
    <section class="kurikulum-table-card">
        <header class="kurikulum-table-header">
            <div>
                <h3 class="kurikulum-table-title">
                    Kelas yang Perlu Diperiksa
                </h3>

                <p class="kurikulum-table-description">
                    Kelas yang nilainya belum lengkap atau sedang
                    menunggu proses verifikasi Kurikulum.
                </p>
            </div>

            <a
                href="{{ route('kurikulum.verifikasi-nilai.index') }}"
                class="btn btn-outline"
            >
                Lihat Semua Kelas
            </a>
        </header>

        <div class="kurikulum-table-wrapper">
            <table class="kurikulum-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Periode</th>
                        <th>Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th>Nilai Masuk</th>
                        <th>Kelengkapan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kelasPerluDiperiksa as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item['nama_kelas'] }}
                                </strong>
                            </td>

                            <td>
                                {{ $item['wali_kelas'] }}
                            </td>

                            <td>
                                {{ $item['tahun_ajaran'] }}
                                ·
                                {{ $item['semester'] }}
                            </td>

                            <td>
                                {{ $item['jumlah_siswa'] }}
                            </td>

                            <td>
                                {{ $item['jumlah_mata_pelajaran'] }}
                            </td>

                            <td>
                                {{ $item['jumlah_nilai_masuk'] }}
                                dari
                                {{ $item['jumlah_nilai_seharusnya'] }}
                            </td>

                            <td>
                                <div class="kurikulum-progress">
                                    <div
                                        class="kurikulum-progress-information"
                                    >
                                        <span>Lengkap</span>

                                        <strong>
                                            {{
                                                $item[
                                                    'persentase_kelengkapan'
                                                ]
                                            }}%
                                        </strong>
                                    </div>

                                    <div
                                        class="kurikulum-progress-track"
                                    >
                                        <div
                                            class="kurikulum-progress-fill"
                                            data-progress="{{
                                                $item[
                                                    'persentase_kelengkapan'
                                                ]
                                            }}"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span
                                    class="
                                        kurikulum-status
                                        kurikulum-status-{{
                                            $item['status_class']
                                        }}
                                    "
                                >
                                    {{ $item['status'] }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{
                                        route(
                                            'kurikulum.verifikasi-nilai.show',
                                            $item['id_kelas_periode']
                                        )
                                    }}"
                                    class="kurikulum-check-button"
                                >
                                    🔍 Periksa Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="10"
                                class="kurikulum-empty-table"
                            >
                                Tidak ada kelas yang perlu diperiksa.
                                Seluruh kelas sudah diverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data chart --}}
    <div
        id="kurikulumChartData"
        hidden
        data-kelas-labels="{{
            base64_encode(
                json_encode($chartKelasLabels)
            )
        }}"
        data-nilai-masuk="{{
            base64_encode(
                json_encode($chartNilaiMasuk)
            )
        }}"
        data-nilai-belum-masuk="{{
            base64_encode(
                json_encode($chartNilaiBelumMasuk)
            )
        }}"
        data-status-labels="{{
            base64_encode(
                json_encode($chartStatusLabels)
            )
        }}"
        data-status-values="{{
            base64_encode(
                json_encode($chartStatusValues)
            )
        }}"
    ></div>
@endsection

@push('scripts')
    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"
    ></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            /*
            |--------------------------------------------------------------------------
            | Tinggi chart dan progress bar
            |--------------------------------------------------------------------------
            */

            document
                .querySelectorAll('[data-chart-height]')
                .forEach(function (element) {
                    const height = Number(
                        element.dataset.chartHeight
                    );

                    if (
                        Number.isFinite(height) &&
                        height >= 320
                    ) {
                        element.style.height =
                            height + 'px';
                    }
                });

            document
                .querySelectorAll('[data-progress]')
                .forEach(function (element) {
                    let progress = Number(
                        element.dataset.progress
                    );

                    if (!Number.isFinite(progress)) {
                        progress = 0;
                    }

                    progress = Math.max(
                        0,
                        Math.min(100, progress)
                    );

                    element.style.width =
                        progress + '%';
                });

            /*
            |--------------------------------------------------------------------------
            | Pemeriksaan Chart.js
            |--------------------------------------------------------------------------
            */

            if (typeof Chart === 'undefined') {
                console.error(
                    'Chart.js gagal dimuat. Periksa koneksi internet.'
                );

                return;
            }

            const dataElement =
                document.getElementById('kurikulumChartData');

            if (!dataElement) {
                console.error(
                    'Data chart Kurikulum tidak ditemukan.'
                );

                return;
            }

            function decodeData(encodedData) {
                if (!encodedData) {
                    return [];
                }

                try {
                    return JSON.parse(
                        atob(encodedData)
                    );
                } catch (error) {
                    console.error(
                        'Data chart tidak dapat dibaca:',
                        error
                    );

                    return [];
                }
            }

            const kelasLabels = decodeData(
                dataElement.dataset.kelasLabels
            );

            const nilaiMasuk = decodeData(
                dataElement.dataset.nilaiMasuk
            );

            const nilaiBelumMasuk = decodeData(
                dataElement.dataset.nilaiBelumMasuk
            );

            const statusLabels = decodeData(
                dataElement.dataset.statusLabels
            );

            const statusValues = decodeData(
                dataElement.dataset.statusValues
            );

            Chart.defaults.font.family =
                'Inter, "Segoe UI", Arial, sans-serif';

            Chart.defaults.color = '#64748b';

            /*
            |--------------------------------------------------------------------------
            | Chart Kelengkapan Nilai
            |--------------------------------------------------------------------------
            */

            const kelengkapanCanvas =
                document.getElementById(
                    'kelengkapanNilaiChart'
                );

            if (
                kelengkapanCanvas &&
                kelasLabels.length > 0
            ) {
                new Chart(kelengkapanCanvas, {
                    type: 'bar',

                    data: {
                        labels: kelasLabels,

                        datasets: [
                            {
                                label: 'Nilai masuk',
                                data: nilaiMasuk,

                                backgroundColor:
                                    'rgba(22, 163, 74, 0.85)',

                                borderColor: '#16a34a',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false,
                                barThickness: 20
                            },
                            {
                                label: 'Belum masuk',
                                data: nilaiBelumMasuk,

                                backgroundColor:
                                    'rgba(245, 158, 11, 0.85)',

                                borderColor: '#f59e0b',
                                borderWidth: 1,
                                borderRadius: 6,
                                borderSkipped: false,
                                barThickness: 20
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 11,
                                cornerRadius: 9,

                                callbacks: {
                                    label: function (context) {
                                        return (
                                            ' ' +
                                            context.dataset.label +
                                            ': ' +
                                            context.raw +
                                            ' nilai'
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                beginAtZero: true,
                                stacked: true,

                                ticks: {
                                    precision: 0,
                                    stepSize: 1,
                                    color: '#64748b'
                                },

                                grid: {
                                    color: '#e2e8f0'
                                },

                                border: {
                                    display: false
                                },

                                title: {
                                    display: true,
                                    text: 'Jumlah nilai',
                                    color: '#64748b',

                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },

                            y: {
                                stacked: true,

                                ticks: {
                                    color: '#334155',

                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                },

                                grid: {
                                    display: false
                                },

                                border: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Chart Status Verifikasi
            |--------------------------------------------------------------------------
            */

            const statusCanvas =
                document.getElementById(
                    'statusVerifikasiChart'
                );

            if (
                statusCanvas &&
                statusValues.length > 0
            ) {
                new Chart(statusCanvas, {
                    type: 'doughnut',

                    data: {
                        labels: statusLabels,

                        datasets: [
                            {
                                data: statusValues,

                                backgroundColor: [
                                    'rgba(220, 38, 38, 0.85)',
                                    'rgba(245, 158, 11, 0.85)',
                                    'rgba(22, 163, 74, 0.85)'
                                ],

                                borderColor: [
                                    '#dc2626',
                                    '#f59e0b',
                                    '#16a34a'
                                ],

                                borderWidth: 2,
                                hoverOffset: 6
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '67%',

                        plugins: {
                            legend: {
                                position: 'bottom',

                                labels: {
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    boxWidth: 8,
                                    boxHeight: 8,
                                    padding: 14,

                                    font: {
                                        size: 10,
                                        weight: '600'
                                    }
                                }
                            },

                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 11,
                                cornerRadius: 9,

                                callbacks: {
                                    label: function (context) {
                                        return (
                                            ' ' +
                                            context.label +
                                            ': ' +
                                            context.raw +
                                            ' kelas'
                                        );
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush