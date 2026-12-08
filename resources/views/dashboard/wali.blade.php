@extends('layouts.dashboard')

@section('title', 'Dashboard Wali Kelas')
@section('page_title', 'Dashboard Wali Kelas')

@push('styles')
    <style>
        .wali-welcome {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;

            margin-bottom: 20px;
            padding: 22px;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(124, 58, 237, 0.13),
                    transparent 34%
                ),
                linear-gradient(
                    135deg,
                    #ffffff,
                    #eff6ff
                );

            border: 1px solid #c4b5fd;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .wali-welcome-title {
            margin: 0;

            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.3;
        }

        .wali-welcome-description {
            max-width: 730px;
            margin: 7px 0 0;

            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .wali-period {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;

            padding: 9px 12px;

            background: #ffffff;
            border: 1px solid #ddd6fe;
            border-radius: 11px;

            color: #5b21b6;
            font-size: 12px;
            font-weight: 700;
        }

        /* Card statistik */

        .wali-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;

            margin-bottom: 20px;
        }

        .wali-stat-card {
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

        .wali-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .wali-stat-card::after {
            content: "";

            position: absolute;
            top: -34px;
            right: -34px;

            width: 105px;
            height: 105px;

            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .wali-stat-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .wali-stat-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 20px;
        }

        .wali-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .wali-icon-cyan {
            background: #cffafe;
            color: #155e75;
        }

        .wali-icon-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .wali-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .wali-stat-label {
            position: relative;
            z-index: 2;

            margin-top: 17px;

            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .wali-stat-value {
            position: relative;
            z-index: 2;

            margin-top: 3px;

            color: #0f172a;
            font-size: 29px;
            font-weight: 850;
            line-height: 1.2;
        }

        .wali-stat-description {
            position: relative;
            z-index: 2;

            margin-top: 7px;

            color: #94a3b8;
            font-size: 11.5px;
        }

        /* Chart */

        .wali-chart-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.2fr)
                minmax(340px, 0.8fr);

            gap: 18px;
            margin-bottom: 20px;
        }

        .wali-chart-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .wali-chart-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-chart-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .wali-chart-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .wali-chart-badge {
            flex-shrink: 0;

            padding: 5px 9px;

            background: #ede9fe;
            color: #5b21b6;
            border-radius: 999px;

            font-size: 10.5px;
            font-weight: 750;
        }

        .wali-chart-body {
            padding: 20px;
        }

        .wali-progress-chart-container {
            position: relative;
            width: 100%;
            height: 330px;
        }

        .wali-status-chart-container {
            position: relative;
            width: 100%;
            height: 330px;
        }

        .wali-empty-chart {
            min-height: 300px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 25px;
            text-align: center;
        }

        .wali-empty-chart-icon {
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

        .wali-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .wali-empty-chart p {
            max-width: 380px;
            margin: 6px 0 0;

            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Tabel */

        .wali-table-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .wali-table-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-table-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .wali-table-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
        }

        .wali-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .wali-table {
            width: 100%;
            min-width: 1100px;

            border-collapse: separate;
            border-spacing: 0;
        }

        .wali-table th {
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

        .wali-table td {
            padding: 12px 14px;

            border-bottom: 1px solid #edf2f7;

            color: #334155;
            font-size: 12px;
            vertical-align: middle;
        }

        .wali-table tbody tr:last-child td {
            border-bottom: none;
        }

        .wali-table tbody tr:hover {
            background: #f8fbff;
        }

        .wali-count {
            display: inline-flex;
            min-width: 38px;
            justify-content: center;

            padding: 4px 8px;

            background: #f1f5f9;
            color: #475569;
            border-radius: 8px;

            font-size: 11px;
            font-weight: 750;
        }

        .wali-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 4px 9px;

            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 750;
            white-space: nowrap;
        }

        .wali-status::before {
            content: "";

            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .wali-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .wali-status-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .wali-status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .wali-status-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .wali-status-gray {
            background: #e2e8f0;
            color: #475569;
        }

        .wali-detail-button {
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

        .wali-detail-button:hover {
            background: #1d4ed8;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .wali-disabled-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 35px;
            padding: 7px 11px;

            border-radius: 8px;
            background: #e2e8f0;
            color: #94a3b8;

            font-size: 11.5px;
            font-weight: 700;
            cursor: not-allowed;
        }

        .wali-hash {
            max-width: 160px;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;

            font-family:
                Consolas,
                Monaco,
                monospace;

            color: #5b21b6;
            font-size: 10.5px;
        }

        .wali-empty-table {
            padding: 32px !important;
            text-align: center;
            color: #64748b !important;
        }

        /* Responsive */

        @media (max-width: 1250px) {
            .wali-stat-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .wali-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .wali-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .wali-welcome-title {
                font-size: 19px;
            }

            .wali-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .wali-stat-card {
                min-height: auto;
            }

            .wali-chart-header,
            .wali-table-header {
                flex-direction: column;
            }

            .wali-chart-body {
                padding: 15px;
            }

            .wali-progress-chart-container,
            .wali-status-chart-container {
                height: 300px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan Wali Kelas --}}
    <section class="wali-welcome">
        <div>
            <h2 class="wali-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="wali-welcome-description">
                Pantau proses pembuatan PDF rapor, penyimpanan IPFS,
                manifest kelas, dan pencatatan blockchain untuk kelas
                yang menjadi tanggung jawab Anda.
            </p>
        </div>

        <div class="wali-period">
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
    <section class="wali-stat-grid">

        <article class="wali-stat-card">
            <div class="wali-stat-top">
                <div class="wali-stat-icon wali-icon-blue">
                    👥
                </div>

                <span class="badge">
                    Siswa aktif
                </span>
            </div>

            <div class="wali-stat-label">
                Total Siswa
            </div>

            <div class="wali-stat-value">
                {{ number_format($totalSiswa, 0, ',', '.') }}
            </div>

            <div class="wali-stat-description">
                Siswa aktif pada kelas yang Anda walikan
            </div>
        </article>

        <article class="wali-stat-card">
            <div class="wali-stat-top">
                <div class="wali-stat-icon wali-icon-cyan">
                    📄
                </div>

                <span class="badge badge-info">
                    Rapor digital
                </span>
            </div>

            <div class="wali-stat-label">
                PDF Rapor Tersedia
            </div>

            <div class="wali-stat-value">
                {{ number_format($totalPdfTersedia, 0, ',', '.') }}
            </div>

            <div class="wali-stat-description">
                Dari {{ number_format($totalRapor, 0, ',', '.') }}
                data rapor siswa
            </div>
        </article>

        <article class="wali-stat-card">
            <div class="wali-stat-top">
                <div class="wali-stat-icon wali-icon-purple">
                    ☁
                </div>

                <span class="badge badge-purple">
                    Pinata IPFS
                </span>
            </div>

            <div class="wali-stat-label">
                Berhasil di IPFS
            </div>

            <div class="wali-stat-value">
                {{ number_format($totalIpfsBerhasil, 0, ',', '.') }}
            </div>

            <div class="wali-stat-description">
                PDF rapor yang telah memperoleh CID IPFS
            </div>
        </article>

        <article class="wali-stat-card">
            <div class="wali-stat-top">
                <div class="wali-stat-icon wali-icon-green">
                    ⛓
                </div>

                <span class="badge badge-success">
                    Arbitrum Sepolia
                </span>
            </div>

            <div class="wali-stat-label">
                Kelas di Blockchain
            </div>

            <div class="wali-stat-value">
                {{
                    number_format(
                        $totalKelasBlockchain,
                        0,
                        ',',
                        '.'
                    )
                }}
            </div>

            <div class="wali-stat-description">
                Manifest kelas yang telah tercatat permanen
            </div>
        </article>
    </section>

    {{-- Chart --}}
    <section class="wali-chart-grid">

        {{-- Chart progres --}}
        <article class="wali-chart-card">
            <header class="wali-chart-header">
                <div>
                    <h3 class="wali-chart-title">
                        Progres Arsip Rapor
                    </h3>

                    <p class="wali-chart-description">
                        Perbandingan jumlah rapor pada setiap tahap
                        pemrosesan dokumen digital.
                    </p>
                </div>

                <span class="wali-chart-badge">
                    {{ number_format($totalRapor, 0, ',', '.') }}
                    rapor
                </span>
            </header>

            <div class="wali-chart-body">
                @if($totalRapor > 0)
                    <div class="wali-progress-chart-container">
                        <canvas
                            id="progresRaporWaliChart"
                            aria-label="Chart progres arsip rapor"
                        ></canvas>
                    </div>
                @else
                    <div class="wali-empty-chart">
                        <div class="wali-empty-chart-icon">
                            📄
                        </div>

                        <strong>
                            Belum ada data rapor
                        </strong>

                        <p>
                            Data rapor akan tersedia setelah nilai
                            divalidasi oleh Kepala Sekolah.
                        </p>
                    </div>
                @endif
            </div>
        </article>

        {{-- Chart posisi terakhir --}}
        <article class="wali-chart-card">
            <header class="wali-chart-header">
                <div>
                    <h3 class="wali-chart-title">
                        Status Pemrosesan Rapor
                    </h3>

                    <p class="wali-chart-description">
                        Menampilkan posisi terakhir setiap dokumen rapor.
                    </p>
                </div>
            </header>

            <div class="wali-chart-body">
                @if($totalRapor > 0)
                    <div class="wali-status-chart-container">
                        <canvas
                            id="statusRaporWaliChart"
                            aria-label="Chart status pemrosesan rapor"
                        ></canvas>
                    </div>
                @else
                    <div class="wali-empty-chart">
                        <div class="wali-empty-chart-icon">
                            📊
                        </div>

                        <strong>
                            Belum ada status rapor
                        </strong>

                        <p>
                            Status pemrosesan akan muncul setelah
                            data rapor siswa tersedia.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </section>

    {{-- Ringkasan kelas --}}
    <section class="wali-table-card">
        <header class="wali-table-header">
            <div>
                <h3 class="wali-table-title">
                    Ringkasan Kelas yang Diwalikan
                </h3>

                <p class="wali-table-description">
                    Informasi proses PDF, IPFS, manifest, dan blockchain
                    pada setiap kelas periode.
                </p>
            </div>

            <a
                href="{{ route('wali.blockchain.index') }}"
                class="btn btn-outline"
            >
                Lihat Semua Kelas
            </a>
        </header>

        <div class="wali-table-wrapper">
            <table class="wali-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Periode</th>
                        <th>Kode Rekap</th>
                        <th>Siswa</th>
                        <th>Rapor</th>
                        <th>PDF</th>
                        <th>IPFS</th>
                        <th>Manifest</th>
                        <th>Blockchain</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ringkasanKelas as $item)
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
                                {{ $item['tahun_ajaran'] }}
                                ·
                                {{ $item['semester'] }}
                            </td>

                            <td>
                                {{ $item['kode_rekap'] }}
                            </td>

                            <td>
                                <span class="wali-count">
                                    {{ $item['jumlah_siswa'] }}
                                </span>
                            </td>

                            <td>
                                <span class="wali-count">
                                    {{ $item['jumlah_rapor'] }}
                                </span>
                            </td>

                            <td>
                                {{ $item['jumlah_pdf'] }}
                                /
                                {{ $item['jumlah_rapor'] }}
                            </td>

                            <td>
                                {{ $item['jumlah_ipfs'] }}
                                /
                                {{ $item['jumlah_rapor'] }}
                            </td>

                            <td>
                                @if($item['manifest_berhasil'])
                                    <span
                                        class="
                                            wali-status
                                            wali-status-purple
                                        "
                                    >
                                        Tersedia
                                    </span>
                                @else
                                    <span
                                        class="
                                            wali-status
                                            wali-status-gray
                                        "
                                    >
                                        Belum
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($item['blockchain_tercatat'])
                                    <span
                                        class="
                                            wali-status
                                            wali-status-success
                                        "
                                    >
                                        Tercatat
                                    </span>

                                    @if($item['transaction_hash'])
                                        <div
                                            class="wali-hash"
                                            title="{{
                                                $item[
                                                    'transaction_hash'
                                                ]
                                            }}"
                                        >
                                            {{
                                                $item[
                                                    'transaction_hash'
                                                ]
                                            }}
                                        </div>
                                    @endif
                                @else
                                    <span
                                        class="
                                            wali-status
                                            wali-status-gray
                                        "
                                    >
                                        Belum
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span
                                    class="
                                        wali-status
                                        wali-status-{{
                                            $item['status_class']
                                        }}
                                    "
                                >
                                    {{ $item['status'] }}
                                </span>
                            </td>

                            <td>
                                @if($item['id_rekap_kelas'])
                                    <a
                                        href="{{
                                            route(
                                                'wali.blockchain.show',
                                                $item[
                                                    'id_rekap_kelas'
                                                ]
                                            )
                                        }}"
                                        class="wali-detail-button"
                                    >
                                        🔍 Detail Proses
                                    </a>
                                @else
                                    <span class="wali-disabled-button">
                                        Belum Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="12"
                                class="wali-empty-table"
                            >
                                Belum ada kelas periode aktif yang
                                ditugaskan kepada Anda sebagai Wali Kelas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data chart --}}
    <div
        id="waliChartData"
        hidden
        data-progres-labels="{{
            base64_encode(
                json_encode($chartProgresLabels)
            )
        }}"
        data-progres-values="{{
            base64_encode(
                json_encode($chartProgresValues)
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
            if (typeof Chart === 'undefined') {
                console.error(
                    'Chart.js gagal dimuat. Periksa koneksi internet.'
                );

                return;
            }

            const dataElement =
                document.getElementById('waliChartData');

            if (!dataElement) {
                console.error(
                    'Data chart Wali Kelas tidak ditemukan.'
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

            const progresLabels = decodeData(
                dataElement.dataset.progresLabels
            );

            const progresValues = decodeData(
                dataElement.dataset.progresValues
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
            | Chart progres rapor
            |--------------------------------------------------------------------------
            */

            const progresCanvas =
                document.getElementById(
                    'progresRaporWaliChart'
                );

            if (
                progresCanvas &&
                progresValues.length > 0
            ) {
                new Chart(progresCanvas, {
                    type: 'bar',

                    data: {
                        labels: progresLabels,

                        datasets: [
                            {
                                label: 'Jumlah dokumen',
                                data: progresValues,

                                backgroundColor: [
                                    'rgba(37, 99, 235, 0.84)',
                                    'rgba(8, 145, 178, 0.84)',
                                    'rgba(124, 58, 237, 0.84)',
                                    'rgba(22, 163, 74, 0.84)'
                                ],

                                borderColor: [
                                    '#2563eb',
                                    '#0891b2',
                                    '#7c3aed',
                                    '#16a34a'
                                ],

                                borderWidth: 1,
                                borderRadius: 8,
                                borderSkipped: false,
                                maxBarThickness: 58
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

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
                                            context.raw +
                                            ' dokumen'
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                ticks: {
                                    color: '#475569',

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
                            },

                            y: {
                                beginAtZero: true,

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
                                    text: 'Jumlah dokumen',
                                    color: '#64748b',

                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            }
                        }
                    }
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Chart status posisi terakhir
            |--------------------------------------------------------------------------
            */

            const statusCanvas =
                document.getElementById(
                    'statusRaporWaliChart'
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
                                    'rgba(148, 163, 184, 0.88)',
                                    'rgba(8, 145, 178, 0.86)',
                                    'rgba(124, 58, 237, 0.86)',
                                    'rgba(22, 163, 74, 0.86)'
                                ],

                                borderColor: [
                                    '#94a3b8',
                                    '#0891b2',
                                    '#7c3aed',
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
                                            ' dokumen'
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