@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')
@section('page_title', 'Dashboard Siswa')

@push('styles')
    <style>
        .siswa-welcome {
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

        .siswa-welcome-title {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
        }

        .siswa-welcome-description {
            max-width: 720px;
            margin: 7px 0 0;

            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .siswa-period {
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

        /*
        |--------------------------------------------------------------------------
        | Card statistik
        |--------------------------------------------------------------------------
        */

        .siswa-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .siswa-stat-card {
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

        .siswa-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .siswa-stat-card::after {
            content: "";

            position: absolute;
            top: -34px;
            right: -34px;

            width: 105px;
            height: 105px;

            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .siswa-stat-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .siswa-stat-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 20px;
        }

        .siswa-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .siswa-icon-cyan {
            background: #cffafe;
            color: #155e75;
        }

        .siswa-icon-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .siswa-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .siswa-stat-label {
            position: relative;
            z-index: 2;

            margin-top: 17px;

            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .siswa-stat-value {
            position: relative;
            z-index: 2;

            margin-top: 3px;

            color: #0f172a;
            font-size: 25px;
            font-weight: 850;
            line-height: 1.25;
        }

        .siswa-stat-description {
            position: relative;
            z-index: 2;

            margin-top: 7px;

            color: #94a3b8;
            font-size: 11.5px;
        }

        /*
        |--------------------------------------------------------------------------
        | Card chart
        |--------------------------------------------------------------------------
        */

        .siswa-chart-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 1.15fr)
                minmax(0, 0.85fr);

            gap: 18px;
            margin-bottom: 20px;
        }

        .siswa-chart-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .siswa-chart-header {
            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .siswa-chart-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .siswa-chart-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .siswa-chart-body {
            padding: 20px;
        }

        .siswa-chart-container {
            position: relative;
            width: 100%;
            height: 330px;
        }

        /*
        |--------------------------------------------------------------------------
        | Horizontal bar nilai mata pelajaran
        |--------------------------------------------------------------------------
        */

        .siswa-mapel-bars {
            display: grid;
            align-content: start;
            gap: 18px;

            width: 100%;
            min-height: 330px;
            padding: 5px 0 12px;
        }

        .siswa-mapel-row {
            display: grid;
            grid-template-columns:
                minmax(120px, 160px)
                minmax(160px, 1fr)
                44px;

            align-items: center;
            gap: 14px;
            width: 100%;
        }

        .siswa-mapel-name {
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 750;
            line-height: 1.35;
            word-break: break-word;
        }

        .siswa-mapel-track {
            position: relative;

            width: 100%;
            height: 13px;
            overflow: hidden;

            background: #edf2f7;
            border-radius: 999px;
        }

        .siswa-mapel-fill {
            width: 0;
            height: 100%;

            background: linear-gradient(
                90deg,
                #3b82f6,
                #2563eb
            );

            border-radius: 999px;

            transition:
                width 0.7s ease,
                filter 0.2s ease;
        }

        .siswa-mapel-row:hover .siswa-mapel-fill {
            filter: brightness(0.94);
        }

        .siswa-mapel-value {
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 850;
            text-align: right;
        }

        /*
        |--------------------------------------------------------------------------
        | Kondisi data kosong
        |--------------------------------------------------------------------------
        */

        .siswa-empty-chart {
            min-height: 300px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 25px;
            text-align: center;
            color: #64748b;
        }

        .siswa-empty-chart-icon {
            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 12px;
            border-radius: 17px;

            background: #f1f5f9;
            font-size: 26px;
        }

        .siswa-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .siswa-empty-chart p {
            max-width: 340px;
            margin: 6px 0 0;

            font-size: 12px;
            line-height: 1.5;
        }

        /*
        |--------------------------------------------------------------------------
        | Tabel riwayat rapor
        |--------------------------------------------------------------------------
        */

        .siswa-table-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .siswa-table-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .siswa-table-title {
            margin: 0;

            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .siswa-table-description {
            margin: 5px 0 0;

            color: #64748b;
            font-size: 11.5px;
        }

        .siswa-table-wrapper {
            overflow-x: auto;
        }

        .siswa-table {
            width: 100%;
            min-width: 850px;

            border-collapse: separate;
            border-spacing: 0;
        }

        .siswa-table th {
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

        .siswa-table td {
            padding: 12px 14px;

            border-bottom: 1px solid #edf2f7;

            color: #334155;
            font-size: 12px;
            vertical-align: middle;
        }

        .siswa-table tbody tr:last-child td {
            border-bottom: none;
        }

        .siswa-table tbody tr:hover {
            background: #f8fbff;
        }

        .siswa-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 4px 9px;

            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 750;
            white-space: nowrap;
        }

        .siswa-status::before {
            content: "";

            width: 6px;
            height: 6px;

            border-radius: 50%;
            background: currentColor;
        }

        .siswa-status-success {
            background: #dcfce7;
            color: #166534;
        }

        .siswa-status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .siswa-empty-table {
            padding: 30px !important;
            text-align: center;
            color: #64748b !important;
        }

        /*
        |--------------------------------------------------------------------------
        | Responsive
        |--------------------------------------------------------------------------
        */

        @media (max-width: 1250px) {
            .siswa-stat-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .siswa-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .siswa-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .siswa-welcome-title {
                font-size: 19px;
            }

            .siswa-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .siswa-stat-card {
                min-height: auto;
            }

            .siswa-table-header {
                flex-direction: column;
            }

            .siswa-chart-container {
                height: 310px;
            }

            .siswa-mapel-bars {
                min-height: 310px;
                gap: 16px;
            }

            .siswa-mapel-row {
                grid-template-columns:
                    minmax(95px, 130px)
                    minmax(110px, 1fr)
                    36px;

                gap: 10px;
            }

            .siswa-mapel-name,
            .siswa-mapel-value {
                font-size: 11px;
            }

            .siswa-mapel-track {
                height: 11px;
            }
        }

        @media (max-width: 480px) {
            .siswa-mapel-bars {
                gap: 15px;
            }

            .siswa-mapel-row {
                grid-template-columns:
                    minmax(78px, 105px)
                    minmax(75px, 1fr)
                    32px;

                gap: 8px;
            }

            .siswa-mapel-name {
                font-size: 10.5px;
            }

            .siswa-mapel-value {
                font-size: 11px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan siswa --}}
    <section class="siswa-welcome">
        <div>
            <h2 class="siswa-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="siswa-welcome-description">
                Lihat ringkasan nilai akademik, perkembangan rata-rata,
                riwayat rapor, dan status integritas blockchain.
            </p>
        </div>

        <div class="siswa-period">
            <span>🎓</span>

            <span>
                {{ $namaKelasTerbaru }}
                ·
                {{ $tahunAjaranTerbaru }}
            </span>
        </div>
    </section>

    {{-- Card statistik --}}
    <section class="siswa-stat-grid">

        <article class="siswa-stat-card">
            <div class="siswa-stat-top">
                <div class="siswa-stat-icon siswa-icon-blue">
                    🏫
                </div>

                <span class="badge">
                    Kelas terbaru
                </span>
            </div>

            <div class="siswa-stat-label">
                Kelas
            </div>

            <div class="siswa-stat-value">
                {{ $namaKelasTerbaru }}
            </div>

            <div class="siswa-stat-description">
                Tahun ajaran {{ $tahunAjaranTerbaru }}
            </div>
        </article>

        <article class="siswa-stat-card">
            <div class="siswa-stat-top">
                <div class="siswa-stat-icon siswa-icon-cyan">
                    📅
                </div>

                <span class="badge badge-info">
                    Periode
                </span>
            </div>

            <div class="siswa-stat-label">
                Semester
            </div>

            <div class="siswa-stat-value">
                {{ $semesterTerbaru }}
            </div>

            <div class="siswa-stat-description">
                Periode rapor terbaru
            </div>
        </article>

        <article class="siswa-stat-card">
            <div class="siswa-stat-top">
                <div class="siswa-stat-icon siswa-icon-purple">
                    ★
                </div>

                <span class="badge badge-purple">
                    Nilai akhir
                </span>
            </div>

            <div class="siswa-stat-label">
                Rata-rata Nilai
            </div>

            <div class="siswa-stat-value">
                {{
                    number_format(
                        $rataRataTerbaru,
                        2,
                        ',',
                        '.'
                    )
                }}
            </div>

            <div class="siswa-stat-description">
                Rata-rata rapor terbaru
            </div>
        </article>

        <article class="siswa-stat-card">
            <div class="siswa-stat-top">
                <div class="siswa-stat-icon siswa-icon-green">
                    ⛓
                </div>

                <span class="badge badge-success">
                    Integritas
                </span>
            </div>

            <div class="siswa-stat-label">
                Blockchain
            </div>

            <div class="siswa-stat-value">
                {{ $statusBlockchain }}
            </div>

            <div class="siswa-stat-description">
                Status bukti integritas rapor
            </div>
        </article>
    </section>

    {{-- Chart --}}
    <section class="siswa-chart-grid">

        {{-- Nilai berdasarkan mata pelajaran --}}
        <article class="siswa-chart-card">
            <header class="siswa-chart-header">
                <h3 class="siswa-chart-title">
                    Nilai Berdasarkan Mata Pelajaran
                </h3>

                <p class="siswa-chart-description">
                    Perbandingan nilai akhir pada semester aktif.
                </p>
            </header>

            <div class="siswa-chart-body">
                @if(count($chartMapelLabels) > 0)
                    <div
                        id="nilaiMapelBars"
                        class="siswa-mapel-bars"
                        aria-label="Nilai berdasarkan mata pelajaran"
                    ></div>
                @else
                    <div class="siswa-empty-chart">
                        <div class="siswa-empty-chart-icon">
                            📘
                        </div>

                        <strong>
                            Belum ada nilai
                        </strong>

                        <p>
                            Nilai akan muncul setelah rapor siswa
                            dinyatakan final.
                        </p>
                    </div>
                @endif
            </div>
        </article>

        {{-- Perkembangan rata-rata --}}
        <article class="siswa-chart-card">
            <header class="siswa-chart-header">
                <h3 class="siswa-chart-title">
                    Perkembangan Rata-rata
                </h3>

                <p class="siswa-chart-description">
                    Tren hasil akademik berdasarkan kelas dan semester.
                </p>
            </header>

            <div class="siswa-chart-body">
                @if(count($chartPerkembanganLabels) > 0)
                    <div class="siswa-chart-container">
                        <canvas
                            id="perkembanganNilaiSiswaChart"
                            aria-label="Chart perkembangan rata-rata nilai"
                        ></canvas>
                    </div>
                @else
                    <div class="siswa-empty-chart">
                        <div class="siswa-empty-chart-icon">
                            📈
                        </div>

                        <strong>
                            Belum ada riwayat nilai
                        </strong>

                        <p>
                            Perkembangan rata-rata akan muncul setelah
                            siswa memiliki rapor final.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </section>

    {{-- Riwayat rapor --}}
    <section class="siswa-table-card">
        <header class="siswa-table-header">
            <div>
                <h3 class="siswa-table-title">
                    Riwayat Rapor
                </h3>

                <p class="siswa-table-description">
                    Daftar rapor final berdasarkan kelas dan semester.
                </p>
            </div>

            <a
                href="{{ route('siswa.rapor.index') }}"
                class="btn btn-outline"
            >
                Lihat Rapor/Nilai
            </a>
        </header>

        <div class="siswa-table-wrapper">
            <table class="siswa-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Mata Pelajaran</th>
                        <th>Total Nilai</th>
                        <th>Rata-rata</th>
                        <th>Status</th>
                        <th>Blockchain</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatRapor as $rapor)
                        @php
                            $tercatatBlockchain = filled(
                                $rapor
                                    ->rekapKelas
                                    ?->arsipBlockchainKelas
                                    ?->transaction_hash
                            );
                        @endphp

                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <strong>
                                    {{
                                        $rapor
                                            ->kelasPeriode
                                            ?->kelas
                                            ?->nama_kelas
                                        ?? '-'
                                    }}
                                </strong>
                            </td>

                            <td>
                                {{
                                    $rapor
                                        ->kelasPeriode
                                        ?->periodeSemester
                                        ?->tahun_ajaran
                                    ?? '-'
                                }}
                            </td>

                            <td>
                                {{
                                    $rapor
                                        ->kelasPeriode
                                        ?->periodeSemester
                                        ?->semester
                                    ?? '-'
                                }}
                            </td>

                            <td>
                                {{ $rapor->jumlah_mata_pelajaran }}
                            </td>

                            <td>
                                {{
                                    number_format(
                                        (float) $rapor->total_nilai,
                                        2,
                                        ',',
                                        '.'
                                    )
                                }}
                            </td>

                            <td>
                                <strong>
                                    {{
                                        number_format(
                                            (float) $rapor->rata_rata,
                                            2,
                                            ',',
                                            '.'
                                        )
                                    }}
                                </strong>
                            </td>

                            <td>
                                <span
                                    class="
                                        siswa-status
                                        siswa-status-success
                                    "
                                >
                                    {{ $rapor->status_rapor }}
                                </span>
                            </td>

                            <td>
                                @if($tercatatBlockchain)
                                    <span
                                        class="
                                            siswa-status
                                            siswa-status-success
                                        "
                                    >
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="
                                            siswa-status
                                            siswa-status-warning
                                        "
                                    >
                                        Belum Tercatat
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="9"
                                class="siswa-empty-table"
                            >
                                Belum ada data rapor final.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Data chart dari controller --}}
    <div
        id="siswaChartData"
        hidden
        data-mapel-labels="{{
            base64_encode(
                json_encode($chartMapelLabels)
            )
        }}"
        data-mapel-values="{{
            base64_encode(
                json_encode($chartNilaiMapel)
            )
        }}"
        data-perkembangan-labels="{{
            base64_encode(
                json_encode($chartPerkembanganLabels)
            )
        }}"
        data-perkembangan-values="{{
            base64_encode(
                json_encode($chartPerkembanganNilai)
            )
        }}"
    ></div>
@endsection

@push('scripts')
    {{-- Chart.js hanya digunakan untuk perkembangan rata-rata --}}
    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"
    ></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dataElement =
                document.getElementById('siswaChartData');

            if (!dataElement) {
                console.error(
                    'Data chart Dashboard Siswa tidak ditemukan.'
                );

                return;
            }

            function decodeData(value) {
                if (!value) {
                    return [];
                }

                try {
                    return JSON.parse(
                        atob(value)
                    );
                } catch (error) {
                    console.error(
                        'Data chart tidak dapat dibaca:',
                        error
                    );

                    return [];
                }
            }

            const mapelLabels = decodeData(
                dataElement.dataset.mapelLabels
            );

            const mapelValues = decodeData(
                dataElement.dataset.mapelValues
            );

            const perkembanganLabels = decodeData(
                dataElement.dataset.perkembanganLabels
            );

            const perkembanganValues = decodeData(
                dataElement.dataset.perkembanganValues
            );

            /*
            |--------------------------------------------------------------------------
            | Horizontal bar nilai mata pelajaran
            |--------------------------------------------------------------------------
            */

            const mapelBarsContainer =
                document.getElementById('nilaiMapelBars');

            if (
                mapelBarsContainer &&
                mapelLabels.length > 0
            ) {
                mapelBarsContainer.innerHTML = '';

                mapelLabels.forEach(function (label, index) {
                    let nilai = Number(
                        mapelValues[index] ?? 0
                    );

                    if (!Number.isFinite(nilai)) {
                        nilai = 0;
                    }

                    const nilaiUntukBar = Math.max(
                        0,
                        Math.min(100, nilai)
                    );

                    const row =
                        document.createElement('div');

                    row.className =
                        'siswa-mapel-row';

                    const name =
                        document.createElement('div');

                    name.className =
                        'siswa-mapel-name';

                    name.textContent =
                        String(label);

                    name.title =
                        String(label);

                    const track =
                        document.createElement('div');

                    track.className =
                        'siswa-mapel-track';

                    const fill =
                        document.createElement('div');

                    fill.className =
                        'siswa-mapel-fill';

                    fill.setAttribute(
                        'role',
                        'progressbar'
                    );

                    fill.setAttribute(
                        'aria-valuemin',
                        '0'
                    );

                    fill.setAttribute(
                        'aria-valuemax',
                        '100'
                    );

                    fill.setAttribute(
                        'aria-valuenow',
                        String(nilaiUntukBar)
                    );

                    fill.setAttribute(
                        'aria-label',
                        String(label) +
                        ': ' +
                        String(nilai)
                    );

                    const value =
                        document.createElement('div');

                    value.className =
                        'siswa-mapel-value';

                    value.textContent =
                        nilai.toLocaleString(
                            'id-ID',
                            {
                                minimumFractionDigits: 0,
                                maximumFractionDigits: 2
                            }
                        );

                    track.appendChild(fill);

                    row.appendChild(name);
                    row.appendChild(track);
                    row.appendChild(value);

                    mapelBarsContainer.appendChild(row);

                    requestAnimationFrame(function () {
                        fill.style.width =
                            nilaiUntukBar + '%';
                    });
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Chart perkembangan rata-rata
            |--------------------------------------------------------------------------
            */

            const perkembanganCanvas =
                document.getElementById(
                    'perkembanganNilaiSiswaChart'
                );

            if (
                !perkembanganCanvas ||
                perkembanganLabels.length === 0
            ) {
                return;
            }

            if (typeof Chart === 'undefined') {
                console.error(
                    'Chart.js gagal dimuat. Periksa koneksi internet.'
                );

                return;
            }

            Chart.defaults.font.family =
                'Inter, "Segoe UI", Arial, sans-serif';

            Chart.defaults.color = '#64748b';

            new Chart(perkembanganCanvas, {
                type: 'line',

                data: {
                    labels: perkembanganLabels,

                    datasets: [
                        {
                            label: 'Rata-rata',
                            data: perkembanganValues,

                            borderColor: '#2563eb',

                            backgroundColor:
                                'rgba(37, 99, 235, 0.15)',

                            borderWidth: 4,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#2563eb',
                            pointBorderWidth: 3,
                            fill: true,
                            tension: 0.32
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
                            offset: true,

                            ticks: {
                                autoSkip: false,
                                maxRotation: 0,
                                minRotation: 0,
                                padding: 8,

                                font: {
                                    size: 10,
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
                            beginAtZero: false,
                            suggestedMin: 0,
                            suggestedMax: 100,

                            ticks: {
                                color: '#64748b',

                                callback: function (value) {
                                    return value;
                                }
                            },

                            grid: {
                                color: '#e2e8f0'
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