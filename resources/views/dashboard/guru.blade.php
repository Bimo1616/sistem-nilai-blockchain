@extends('layouts.dashboard')

@section('title', 'Dashboard Guru')
@section('page_title', 'Dashboard Guru Mata Pelajaran')

@push('styles')
    <style>
        .guru-welcome {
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

        .guru-welcome-title {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.3;
        }

        .guru-welcome-description {
            max-width: 720px;
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .guru-period {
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

        .guru-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .guru-stat-card {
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

        .guru-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .guru-stat-card::after {
            content: "";
            position: absolute;
            top: -34px;
            right: -34px;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .guru-stat-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .guru-stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 20px;
        }

        .guru-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .guru-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .guru-icon-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .guru-icon-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .guru-stat-label {
            position: relative;
            z-index: 2;
            margin-top: 17px;
            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .guru-stat-value {
            position: relative;
            z-index: 2;
            margin-top: 3px;
            color: #0f172a;
            font-size: 29px;
            font-weight: 850;
            line-height: 1.2;
        }

        .guru-stat-description {
            position: relative;
            z-index: 2;
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11.5px;
        }

        /* Chart */

        .guru-chart-card {
            overflow: hidden;
            margin-bottom: 20px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .guru-chart-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .guru-chart-title {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .guru-chart-description {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .guru-chart-legend {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            color: #64748b;
            font-size: 10.5px;
            font-weight: 650;
        }

        .guru-chart-legend-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .guru-chart-legend-color {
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

        .legend-gray {
            background: #cbd5e1;
        }

        .guru-chart-body {
            padding: 20px;
        }

        .guru-chart-container {
            position: relative;
            width: 100%;
            min-height: 320px;
        }

        .guru-empty-chart {
            min-height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 25px;
            text-align: center;
        }

        .guru-empty-chart-icon {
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

        .guru-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .guru-empty-chart p {
            max-width: 380px;
            margin: 6px 0 0;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Tabel ringkasan */

        .guru-table-card {
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .guru-table-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .guru-table-title {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .guru-table-description {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 11.5px;
        }

        .guru-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .guru-table {
            width: 100%;
            min-width: 950px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .guru-table th {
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

        .guru-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #edf2f7;
            color: #334155;
            font-size: 12px;
            vertical-align: middle;
        }

        .guru-table tbody tr:last-child td {
            border-bottom: none;
        }

        .guru-table tbody tr:hover {
            background: #f8fbff;
        }

        .guru-progress {
            width: 130px;
        }

        .guru-progress-information {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 5px;
            color: #64748b;
            font-size: 10px;
        }

        .guru-progress-track {
            width: 100%;
            height: 7px;
            overflow: hidden;
            background: #e2e8f0;
            border-radius: 999px;
        }

        .guru-progress-fill {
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

        .guru-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 750;
            white-space: nowrap;
        }

        .guru-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .guru-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .guru-status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .guru-status-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .guru-status-gray {
            background: #e2e8f0;
            color: #475569;
        }

        .guru-input-button {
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

        .guru-input-button:hover {
            background: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .guru-empty-table {
            padding: 30px !important;
            text-align: center;
            color: #64748b !important;
        }

        /* Responsive */

        @media (max-width: 1250px) {
            .guru-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .guru-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .guru-welcome-title {
                font-size: 19px;
            }

            .guru-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .guru-stat-card {
                min-height: auto;
            }

            .guru-chart-header,
            .guru-table-header {
                flex-direction: column;
            }

            .guru-chart-legend {
                justify-content: flex-start;
            }

            .guru-chart-body {
                padding: 15px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan Guru --}}
    <section class="guru-welcome">
        <div>
            <h2 class="guru-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="guru-welcome-description">
                Pantau progres penginputan nilai siswa berdasarkan kelas
                dan mata pelajaran yang ditugaskan kepada Anda.
            </p>
        </div>

        <div class="guru-period">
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

    {{-- Card Statistik --}}
    <section class="guru-stat-grid">

        <article class="guru-stat-card">
            <div class="guru-stat-top">
                <div class="guru-stat-icon guru-icon-blue">
                    🏫
                </div>

                <span class="badge">
                    Penugasan aktif
                </span>
            </div>

            <div class="guru-stat-label">
                Kelas Diampu
            </div>

            <div class="guru-stat-value">
                {{ number_format($totalKelasDiampu, 0, ',', '.') }}
            </div>

            <div class="guru-stat-description">
                Jumlah kelas yang ditugaskan kepada Anda
            </div>
        </article>

        <article class="guru-stat-card">
            <div class="guru-stat-top">
                <div class="guru-stat-icon guru-icon-green">
                    👥
                </div>

                <span class="badge badge-success">
                    Siswa aktif
                </span>
            </div>

            <div class="guru-stat-label">
                Jumlah Siswa
            </div>

            <div class="guru-stat-value">
                {{ number_format($totalSiswa, 0, ',', '.') }}
            </div>

            <div class="guru-stat-description">
                Siswa aktif dari seluruh kelas yang diampu
            </div>
        </article>

        <article class="guru-stat-card">
            <div class="guru-stat-top">
                <div class="guru-stat-icon guru-icon-orange">
                    ✎
                </div>

                <span class="badge badge-warning">
                    Belum final
                </span>
            </div>

            <div class="guru-stat-label">
                Nilai Draft
            </div>

            <div class="guru-stat-value">
                {{ number_format($totalNilaiDraft, 0, ',', '.') }}
            </div>

            <div class="guru-stat-description">
                Nilai yang masih dapat diperbaiki
            </div>
        </article>

        <article class="guru-stat-card">
            <div class="guru-stat-top">
                <div class="guru-stat-icon guru-icon-purple">
                    ✓
                </div>

                <span class="badge badge-purple">
                    Sudah diajukan
                </span>
            </div>

            <div class="guru-stat-label">
                Nilai Dikirim
            </div>

            <div class="guru-stat-value">
                {{ number_format($totalNilaiDikirim, 0, ',', '.') }}
            </div>

            <div class="guru-stat-description">
                Nilai yang sudah dikirim untuk diverifikasi
            </div>
        </article>
    </section>

    {{-- Chart Progres Nilai --}}
    <section class="guru-chart-card">
        <header class="guru-chart-header">
            <div>
                <h3 class="guru-chart-title">
                    Progres Pengisian Nilai per Kelas Mapel
                </h3>

                <p class="guru-chart-description">
                    Perbandingan nilai yang sudah dikirim, masih draft,
                    dan belum diisi pada setiap kelas mata pelajaran.
                </p>
            </div>

            <div class="guru-chart-legend">
                <span class="guru-chart-legend-item">
                    <span class="guru-chart-legend-color legend-green"></span>
                    Dikirim
                </span>

                <span class="guru-chart-legend-item">
                    <span class="guru-chart-legend-color legend-orange"></span>
                    Draft
                </span>

                <span class="guru-chart-legend-item">
                    <span class="guru-chart-legend-color legend-gray"></span>
                    Belum diisi
                </span>
            </div>
        </header>

        <div class="guru-chart-body">
            @if(count($chartLabels) > 0)
                <div
                    class="guru-chart-container"
                    data-chart-height="{{ max(320, count($chartLabels) * 58) }}"
                >
                    <canvas
                        id="progresNilaiGuruChart"
                        aria-label="Chart progres pengisian nilai"
                    ></canvas>
                </div>
            @else
                <div class="guru-empty-chart">
                    <div class="guru-empty-chart-icon">
                        🏫
                    </div>

                    <strong>
                        Belum ada kelas mata pelajaran
                    </strong>

                    <p>
                        Kepala Sekolah perlu memberikan penugasan guru
                        pengampu terlebih dahulu agar chart dapat ditampilkan.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- Tabel Ringkasan --}}
    <section class="guru-table-card">
        <header class="guru-table-header">
            <div>
                <h3 class="guru-table-title">
                    Ringkasan Kelas Mata Pelajaran
                </h3>

                <p class="guru-table-description">
                    Informasi progres penginputan nilai pada setiap
                    kelas yang Anda ampu.
                </p>
            </div>

            <a
                href="{{ route('guru.kelas-mapel.index') }}"
                class="btn btn-outline"
            >
                Lihat Semua Kelas
            </a>
        </header>

        <div class="guru-table-wrapper">
            <table class="guru-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Periode</th>
                        <th>Siswa</th>
                        <th>Draft</th>
                        <th>Dikirim</th>
                        <th>Progres</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ringkasanKelasMapel as $item)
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
                                {{ $item['mata_pelajaran'] }}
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
                                {{ $item['jumlah_draft'] }}
                            </td>

                            <td>
                                {{ $item['jumlah_dikirim'] }}
                            </td>

                            <td>
                                <div class="guru-progress">
                                    <div class="guru-progress-information">
                                        <span>Dikirim</span>

                                        <strong>
                                            {{ $item['persentase_dikirim'] }}%
                                        </strong>
                                    </div>

                                    <div class="guru-progress-track">
                                        <div
                                            class="guru-progress-fill"
                                            data-progress="{{ $item['persentase_dikirim'] }}"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span
                                    class="guru-status guru-status-{{ $item['status_class'] }}"
                                >
                                    {{ $item['status'] }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('guru.kelas-mapel.input-nilai', $item['id_pengampu_mapel']) }}"
                                    class="guru-input-button"
                                >
                                    ✎ Input Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="10"
                                class="guru-empty-table"
                            >
                                Belum ada kelas atau mata pelajaran yang
                                ditugaskan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data chart dari controller --}}
    <div
        id="guruChartData"
        hidden
        data-labels="{{ base64_encode(json_encode($chartLabels)) }}"
        data-dikirim="{{ base64_encode(json_encode($chartNilaiDikirim)) }}"
        data-draft="{{ base64_encode(json_encode($chartNilaiDraft)) }}"
        data-belum-diisi="{{ base64_encode(json_encode($chartBelumDiisi)) }}"
    ></div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            /*
            |--------------------------------------------------------------------------
            | Mengatur tinggi chart
            |--------------------------------------------------------------------------
            */
            document
                .querySelectorAll('[data-chart-height]')
                .forEach(function (element) {
                    const chartHeight = Number(
                        element.dataset.chartHeight
                    );

                    if (
                        Number.isFinite(chartHeight) &&
                        chartHeight >= 320
                    ) {
                        element.style.height =
                            chartHeight + 'px';
                    }
                });

            /*
            |--------------------------------------------------------------------------
            | Mengatur lebar progress bar
            |--------------------------------------------------------------------------
            */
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

            const chartDataElement =
                document.getElementById('guruChartData');

            if (!chartDataElement) {
                console.error(
                    'Data chart Guru Mata Pelajaran tidak ditemukan.'
                );

                return;
            }

            function decodeChartData(encodedData) {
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

            const chartLabels = decodeChartData(
                chartDataElement.dataset.labels
            );

            const chartNilaiDikirim = decodeChartData(
                chartDataElement.dataset.dikirim
            );

            const chartNilaiDraft = decodeChartData(
                chartDataElement.dataset.draft
            );

            const chartBelumDiisi = decodeChartData(
                chartDataElement.dataset.belumDiisi
            );

            const chartCanvas =
                document.getElementById(
                    'progresNilaiGuruChart'
                );

            if (!chartCanvas || chartLabels.length === 0) {
                return;
            }

            Chart.defaults.font.family =
                'Inter, "Segoe UI", Arial, sans-serif';

            Chart.defaults.color = '#64748b';

            new Chart(chartCanvas, {
                type: 'bar',

                data: {
                    labels: chartLabels,

                    datasets: [
                        {
                            label: 'Dikirim',
                            data: chartNilaiDikirim,
                            backgroundColor:
                                'rgba(22, 163, 74, 0.85)',
                            borderColor: '#16a34a',
                            borderWidth: 1,
                            borderRadius: 6,
                            borderSkipped: false,
                            barThickness: 20
                        },
                        {
                            label: 'Draft',
                            data: chartNilaiDraft,
                            backgroundColor:
                                'rgba(245, 158, 11, 0.85)',
                            borderColor: '#f59e0b',
                            borderWidth: 1,
                            borderRadius: 6,
                            borderSkipped: false,
                            barThickness: 20
                        },
                        {
                            label: 'Belum diisi',
                            data: chartBelumDiisi,
                            backgroundColor:
                                'rgba(203, 213, 225, 0.95)',
                            borderColor: '#94a3b8',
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
                                        ' siswa'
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
                                text: 'Jumlah siswa',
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
        });
    </script>
@endpush