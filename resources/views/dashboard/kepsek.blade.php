@extends('layouts.dashboard')

@section('title', 'Dashboard Kepala Sekolah')
@section('page_title', 'Dashboard Kepala Sekolah')

@push('styles')
    <style>
        .kepsek-welcome {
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

        .kepsek-welcome-title {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.3;
        }

        .kepsek-welcome-description {
            max-width: 720px;
            margin: 7px 0 0;

            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .kepsek-period {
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

        .kepsek-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .kepsek-stat-card {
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

        .kepsek-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .kepsek-stat-card::after {
            content: "";

            position: absolute;
            top: -34px;
            right: -34px;

            width: 105px;
            height: 105px;

            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .kepsek-stat-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .kepsek-stat-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 20px;
        }

        .kepsek-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .kepsek-icon-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .kepsek-icon-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .kepsek-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .kepsek-stat-label {
            position: relative;
            z-index: 2;

            margin-top: 17px;

            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .kepsek-stat-value {
            position: relative;
            z-index: 2;

            margin-top: 3px;

            color: #0f172a;
            font-size: 29px;
            font-weight: 850;
            line-height: 1.2;
        }

        .kepsek-stat-description {
            position: relative;
            z-index: 2;

            margin-top: 7px;

            color: #94a3b8;
            font-size: 11.5px;
        }

        /* Chart */

        .kepsek-chart-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.3fr)
                minmax(340px, 0.7fr);

            gap: 18px;
            margin-bottom: 20px;
        }

        .kepsek-chart-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .kepsek-chart-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kepsek-chart-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .kepsek-chart-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .kepsek-chart-badge {
            flex-shrink: 0;

            padding: 5px 9px;

            background: #dbeafe;
            color: #1e40af;
            border-radius: 999px;

            font-size: 10.5px;
            font-weight: 750;
        }

        .kepsek-chart-body {
            padding: 20px;
        }

        .kepsek-average-container {
            position: relative;
            width: 100%;
            min-height: 320px;
        }

        .kepsek-status-container {
            position: relative;
            width: 100%;
            height: 320px;
        }

        .kepsek-empty-chart {
            min-height: 300px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 25px;
            text-align: center;
        }

        .kepsek-empty-chart-icon {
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

        .kepsek-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .kepsek-empty-chart p {
            max-width: 380px;
            margin: 6px 0 0;

            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Tabel */

        .kepsek-table-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .kepsek-table-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .kepsek-table-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .kepsek-table-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
        }

        .kepsek-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .kepsek-table {
            width: 100%;
            min-width: 950px;

            border-collapse: separate;
            border-spacing: 0;
        }

        .kepsek-table th {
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

        .kepsek-table td {
            padding: 12px 14px;

            border-bottom: 1px solid #edf2f7;

            color: #334155;
            font-size: 12px;
            vertical-align: middle;
        }

        .kepsek-table tbody tr:last-child td {
            border-bottom: none;
        }

        .kepsek-table tbody tr:hover {
            background: #f8fbff;
        }

        .kepsek-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 4px 9px;

            background: #fef3c7;
            color: #92400e;
            border-radius: 999px;

            font-size: 10.5px;
            font-weight: 750;
            white-space: nowrap;
        }

        .kepsek-status::before {
            content: "";

            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .kepsek-validation-button {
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

        .kepsek-validation-button:hover {
            background: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .kepsek-empty-table {
            padding: 32px !important;
            text-align: center;
            color: #64748b !important;
        }

        /* Responsive */

        @media (max-width: 1250px) {
            .kepsek-stat-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .kepsek-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .kepsek-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .kepsek-welcome-title {
                font-size: 19px;
            }

            .kepsek-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .kepsek-stat-card {
                min-height: auto;
            }

            .kepsek-chart-header,
            .kepsek-table-header {
                flex-direction: column;
            }

            .kepsek-chart-body {
                padding: 15px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan --}}
    <section class="kepsek-welcome">
        <div>
            <h2 class="kepsek-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="kepsek-welcome-description">
                Pantau penugasan guru, periksa hasil akademik,
                dan validasi nilai kelas yang telah diverifikasi Kurikulum.
            </p>
        </div>

        <div class="kepsek-period">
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
    <section class="kepsek-stat-grid">

        <article class="kepsek-stat-card">
            <div class="kepsek-stat-top">
                <div class="kepsek-stat-icon kepsek-icon-blue">
                    👨‍🏫
                </div>

                <span class="badge">
                    Penugasan aktif
                </span>
            </div>

            <div class="kepsek-stat-label">
                Penugasan Guru
            </div>

            <div class="kepsek-stat-value">
                {{ number_format($totalPenugasanGuru, 0, ',', '.') }}
            </div>

            <div class="kepsek-stat-description">
                Penugasan guru pengampu pada periode aktif
            </div>
        </article>

        <article class="kepsek-stat-card">
            <div class="kepsek-stat-top">
                <div class="kepsek-stat-icon kepsek-icon-purple">
                    🏫
                </div>

                <span class="badge badge-purple">
                    Periode aktif
                </span>
            </div>

            <div class="kepsek-stat-label">
                Kelas Aktif
            </div>

            <div class="kepsek-stat-value">
                {{ number_format($totalKelasAktif, 0, ',', '.') }}
            </div>

            <div class="kepsek-stat-description">
                Kelas yang berjalan pada semester saat ini
            </div>
        </article>

        <article class="kepsek-stat-card">
            <div class="kepsek-stat-top">
                <div class="kepsek-stat-icon kepsek-icon-orange">
                    ⌛
                </div>

                <span class="badge badge-warning">
                    Perlu diperiksa
                </span>
            </div>

            <div class="kepsek-stat-label">
                Menunggu Validasi
            </div>

            <div class="kepsek-stat-value">
                {{ number_format($totalMenungguValidasi, 0, ',', '.') }}
            </div>

            <div class="kepsek-stat-description">
                Nilai kelas yang telah diverifikasi Kurikulum
            </div>
        </article>

        <article class="kepsek-stat-card">
            <div class="kepsek-stat-top">
                <div class="kepsek-stat-icon kepsek-icon-green">
                    ✓
                </div>

                <span class="badge badge-success">
                    Selesai
                </span>
            </div>

            <div class="kepsek-stat-label">
                Sudah Divalidasi
            </div>

            <div class="kepsek-stat-value">
                {{ number_format($totalSudahDivalidasi, 0, ',', '.') }}
            </div>

            <div class="kepsek-stat-description">
                Nilai kelas yang sudah mendapatkan persetujuan
            </div>
        </article>
    </section>

    {{-- Chart --}}
    <section class="kepsek-chart-grid">

        {{-- Chart rata-rata kelas --}}
        <article class="kepsek-chart-card">
            <header class="kepsek-chart-header">
                <div>
                    <h3 class="kepsek-chart-title">
                        Rata-rata Nilai Setiap Kelas
                    </h3>

                    <p class="kepsek-chart-description">
                        Menampilkan rata-rata hasil akademik dari kelas
                        yang telah divalidasi Kepala Sekolah.
                    </p>
                </div>

                <span class="kepsek-chart-badge">
                    {{ count($chartKelasLabels) }} kelas
                </span>
            </header>

            <div class="kepsek-chart-body">
                @if(count($chartKelasLabels) > 0)
                    <div
                        class="kepsek-average-container"
                        data-chart-height="{{
                            max(
                                320,
                                count($chartKelasLabels) * 58
                            )
                        }}"
                    >
                        <canvas
                            id="rataRataKelasChart"
                            aria-label="Chart rata-rata nilai kelas"
                        ></canvas>
                    </div>
                @else
                    <div class="kepsek-empty-chart">
                        <div class="kepsek-empty-chart-icon">
                            📊
                        </div>

                        <strong>
                            Belum ada rata-rata kelas
                        </strong>

                        <p>
                            Rata-rata nilai akan ditampilkan setelah
                            Kepala Sekolah melakukan validasi nilai kelas.
                        </p>
                    </div>
                @endif
            </div>
        </article>

        {{-- Chart status validasi --}}
        <article class="kepsek-chart-card">
            <header class="kepsek-chart-header">
                <div>
                    <h3 class="kepsek-chart-title">
                        Status Validasi Nilai
                    </h3>

                    <p class="kepsek-chart-description">
                        Ringkasan nilai kelas yang menunggu
                        dan telah selesai divalidasi.
                    </p>
                </div>
            </header>

            <div class="kepsek-chart-body">
                @if(
                    $totalMenungguValidasi > 0 ||
                    $totalSudahDivalidasi > 0
                )
                    <div class="kepsek-status-container">
                        <canvas
                            id="statusValidasiChart"
                            aria-label="Chart status validasi nilai"
                        ></canvas>
                    </div>
                @else
                    <div class="kepsek-empty-chart">
                        <div class="kepsek-empty-chart-icon">
                            ✓
                        </div>

                        <strong>
                            Belum ada data validasi
                        </strong>

                        <p>
                            Data akan muncul setelah Kurikulum
                            memverifikasi nilai kelas.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </section>

    {{-- Tabel Menunggu Validasi --}}
    <section class="kepsek-table-card">
        <header class="kepsek-table-header">
            <div>
                <h3 class="kepsek-table-title">
                    Nilai Kelas Menunggu Validasi
                </h3>

                <p class="kepsek-table-description">
                    Daftar nilai kelas yang telah diverifikasi
                    Kurikulum dan perlu diperiksa Kepala Sekolah.
                </p>
            </div>

            <a
                href="{{ route('kepsek.validasi-nilai.index') }}"
                class="btn btn-outline"
            >
                Lihat Semua Validasi
            </a>
        </header>

        <div class="kepsek-table-wrapper">
            <table class="kepsek-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Periode</th>
                        <th>Jumlah Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th>Nilai Masuk</th>
                        <th>Diverifikasi Kurikulum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kelasMenungguValidasi as $rekap)
                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>
                                    {{
                                        $rekap
                                            ->kelasPeriode
                                            ?->kelas
                                            ?->nama_kelas
                                        ?? '-'
                                    }}
                                </strong>
                            </td>

                            <td>
                                {{
                                    $rekap
                                        ->kelasPeriode
                                        ?->waliKelas
                                        ?->nama
                                    ?? '-'
                                }}
                            </td>

                            <td>
                                {{
                                    $rekap
                                        ->kelasPeriode
                                        ?->periodeSemester
                                        ?->tahun_ajaran
                                    ?? '-'
                                }}
                                ·
                                {{
                                    $rekap
                                        ->kelasPeriode
                                        ?->periodeSemester
                                        ?->semester
                                    ?? '-'
                                }}
                            </td>

                            <td>
                                {{ $rekap->jumlah_siswa }}
                            </td>

                            <td>
                                {{ $rekap->jumlah_mata_pelajaran }}
                            </td>

                            <td>
                                {{ $rekap->jumlah_nilai_masuk }}
                                dari
                                {{ $rekap->jumlah_nilai_seharusnya }}
                            </td>

                            <td>
                                @if($rekap->diverifikasi_kurikulum_pada)
                                    {{
                                        $rekap
                                            ->diverifikasi_kurikulum_pada
                                            ->format('d-m-Y H:i')
                                    }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="kepsek-status">
                                    Menunggu Validasi
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{
                                        route(
                                            'kepsek.validasi-nilai.show',
                                            $rekap->id_rekap_kelas
                                        )
                                    }}"
                                    class="kepsek-validation-button"
                                >
                                    🔍 Periksa & Validasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="10"
                                class="kepsek-empty-table"
                            >
                                Tidak ada nilai kelas yang sedang
                                menunggu validasi Kepala Sekolah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data chart --}}
    <div
        id="kepsekChartData"
        hidden
        data-kelas-labels="{{
            base64_encode(
                json_encode($chartKelasLabels)
            )
        }}"
        data-rata-rata="{{
            base64_encode(
                json_encode($chartRataRataKelas)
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
            | Tinggi chart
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
                document.getElementById('kepsekChartData');

            if (!dataElement) {
                console.error(
                    'Data chart Kepala Sekolah tidak ditemukan.'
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

            const rataRataKelas = decodeData(
                dataElement.dataset.rataRata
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
            | Chart rata-rata kelas
            |--------------------------------------------------------------------------
            */

            const rataRataCanvas =
                document.getElementById(
                    'rataRataKelasChart'
                );

            if (
                rataRataCanvas &&
                kelasLabels.length > 0
            ) {
                new Chart(rataRataCanvas, {
                    type: 'bar',

                    data: {
                        labels: kelasLabels,

                        datasets: [
                            {
                                label: 'Rata-rata nilai',
                                data: rataRataKelas,

                                backgroundColor:
                                    'rgba(37, 99, 235, 0.82)',

                                borderColor: '#2563eb',
                                borderWidth: 1,
                                borderRadius: 7,
                                borderSkipped: false,
                                barThickness: 22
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
                                            ' Rata-rata: ' +
                                            Number(
                                                context.raw
                                            ).toLocaleString(
                                                'id-ID',
                                                {
                                                    minimumFractionDigits: 0,
                                                    maximumFractionDigits: 2
                                                }
                                            )
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                beginAtZero: true,
                                suggestedMax: 100,

                                ticks: {
                                    color: '#64748b',
                                    stepSize: 10
                                },

                                grid: {
                                    color: '#e2e8f0'
                                },

                                border: {
                                    display: false
                                },

                                title: {
                                    display: true,
                                    text: 'Rata-rata nilai',
                                    color: '#64748b',

                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },

                            y: {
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
            | Chart status validasi
            |--------------------------------------------------------------------------
            */

            const statusCanvas =
                document.getElementById(
                    'statusValidasiChart'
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
                                    'rgba(245, 158, 11, 0.86)',
                                    'rgba(22, 163, 74, 0.86)'
                                ],

                                borderColor: [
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
                                    padding: 15,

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