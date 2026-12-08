@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@push('styles')
    <style>
        .admin-welcome {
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

        .admin-welcome-title {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.3;
        }

        .admin-welcome-description {
            max-width: 700px;
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
        }

        .admin-period {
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

        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .admin-stat-card {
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

        .admin-stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.09);
        }

        .admin-stat-card::after {
            content: "";
            position: absolute;
            top: -34px;
            right: -34px;
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.055);
        }

        .admin-stat-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .admin-stat-icon {
            width: 43px;
            height: 43px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            font-size: 20px;
        }

        .admin-icon-blue {
            background: #dbeafe;
            color: #1e40af;
        }

        .admin-icon-green {
            background: #dcfce7;
            color: #166534;
        }

        .admin-icon-purple {
            background: #ede9fe;
            color: #5b21b6;
        }

        .admin-icon-orange {
            background: #fef3c7;
            color: #92400e;
        }

        .admin-stat-label {
            position: relative;
            z-index: 2;
            margin-top: 17px;

            color: #64748b;
            font-size: 12px;
            font-weight: 650;
        }

        .admin-stat-value {
            position: relative;
            z-index: 2;
            margin-top: 3px;

            color: #0f172a;
            font-size: 29px;
            font-weight: 850;
            line-height: 1.2;
        }

        .admin-stat-description {
            position: relative;
            z-index: 2;
            margin-top: 7px;

            color: #94a3b8;
            font-size: 11.5px;
        }

        /* Chart */

        .admin-chart-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
            gap: 18px;
        }

        .admin-chart-card {
            overflow: hidden;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .admin-chart-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;

            padding: 18px 20px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-chart-title {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            font-weight: 800;
        }

        .admin-chart-description {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 11.5px;
            line-height: 1.5;
        }

        .admin-chart-badge {
            flex-shrink: 0;
            padding: 5px 9px;

            background: #dbeafe;
            color: #1e40af;
            border-radius: 999px;

            font-size: 10.5px;
            font-weight: 750;
        }

        .admin-chart-body {
            position: relative;
            min-height: 350px;
            padding: 20px;
        }

        .admin-chart-container {
            position: relative;
            width: 100%;
            height: 310px;
        }

        .admin-empty-chart {
            min-height: 300px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 25px;
            text-align: center;
        }

        .admin-empty-chart-icon {
            width: 55px;
            height: 55px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 13px;
            border-radius: 16px;

            background: #f1f5f9;
            color: #64748b;
            font-size: 25px;
        }

        .admin-empty-chart strong {
            color: #334155;
            font-size: 14px;
        }

        .admin-empty-chart p {
            max-width: 330px;
            margin: 6px 0 0;

            color: #94a3b8;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Responsive */

        @media (max-width: 1250px) {
            .admin-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .admin-welcome {
                flex-direction: column;
                padding: 18px;
            }

            .admin-welcome-title {
                font-size: 19px;
            }

            .admin-stat-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .admin-stat-card {
                min-height: auto;
            }

            .admin-chart-header {
                flex-direction: column;
            }

            .admin-chart-body {
                min-height: 320px;
                padding: 15px;
            }

            .admin-chart-container {
                height: 290px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Sambutan Admin --}}
    <section class="admin-welcome">
        <div>
            <h2 class="admin-welcome-title">
                Selamat datang, {{ Auth::user()->nama }}
            </h2>

            <p class="admin-welcome-description">
                Pantau ringkasan data pengguna, siswa, kelas periode,
                dan mata pelajaran melalui dashboard administrasi akademik.
            </p>
        </div>

        <div class="admin-period">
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
    <section class="admin-stat-grid">

        {{-- Total Pengguna --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon admin-icon-blue">
                    👥
                </div>

                <span class="badge">
                    Seluruh akun
                </span>
            </div>

            <div class="admin-stat-label">
                Total Pengguna
            </div>

            <div class="admin-stat-value">
                {{ number_format($totalPengguna, 0, ',', '.') }}
            </div>

            <div class="admin-stat-description">
                Seluruh pengguna yang terdaftar di sistem
            </div>
        </article>

        {{-- Total Siswa --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon admin-icon-green">
                    🎓
                </div>

                <span class="badge badge-success">
                    Aktif
                </span>
            </div>

            <div class="admin-stat-label">
                Total Siswa
            </div>

            <div class="admin-stat-value">
                {{ number_format($totalSiswa, 0, ',', '.') }}
            </div>

            <div class="admin-stat-description">
                Siswa aktif yang terdaftar di sistem
            </div>
        </article>

        {{-- Kelas Periode --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon admin-icon-purple">
                    🏫
                </div>

                <span class="badge badge-purple">
                    Periode aktif
                </span>
            </div>

            <div class="admin-stat-label">
                Kelas Periode Aktif
            </div>

            <div class="admin-stat-value">
                {{ number_format($totalKelasPeriodeAktif, 0, ',', '.') }}
            </div>

            <div class="admin-stat-description">
                Kelas yang berjalan pada periode saat ini
            </div>
        </article>

        {{-- Mata Pelajaran --}}
        <article class="admin-stat-card">
            <div class="admin-stat-top">
                <div class="admin-stat-icon admin-icon-orange">
                    📘
                </div>

                <span class="badge badge-warning">
                    Master data
                </span>
            </div>

            <div class="admin-stat-label">
                Mata Pelajaran Aktif
            </div>

            <div class="admin-stat-value">
                {{ number_format($totalMataPelajaranAktif, 0, ',', '.') }}
            </div>

            <div class="admin-stat-description">
                Mata pelajaran yang dapat digunakan
            </div>
        </article>
    </section>

    {{-- Chart --}}
    <section class="admin-chart-grid">

        {{-- Chart Pengguna Berdasarkan Role --}}
        <article class="admin-chart-card">
            <header class="admin-chart-header">
                <div>
                    <h3 class="admin-chart-title">
                        Jumlah Pengguna Berdasarkan Role
                    </h3>

                    <p class="admin-chart-description">
                        Menampilkan komposisi akun berdasarkan hak akses
                        masing-masing pengguna.
                    </p>
                </div>

                <span class="admin-chart-badge">
                    {{ number_format($totalPengguna, 0, ',', '.') }}
                    akun
                </span>
            </header>

            <div class="admin-chart-body">
                <div class="admin-chart-container">
                    <canvas id="penggunaRoleChart"></canvas>
                </div>
            </div>
        </article>

        {{-- Chart Siswa Berdasarkan Kelas --}}
        <article class="admin-chart-card">
            <header class="admin-chart-header">
                <div>
                    <h3 class="admin-chart-title">
                        Jumlah Siswa per Kelas
                    </h3>

                    <p class="admin-chart-description">
                        Menampilkan jumlah anggota aktif pada kelas periode
                        yang sedang berjalan.
                    </p>
                </div>

                <span class="admin-chart-badge">
                    {{ count($kelasLabels) }}
                    kelas
                </span>
            </header>

            <div class="admin-chart-body">
                @if(count($kelasLabels) > 0)
                    <div class="admin-chart-container">
                        <canvas id="siswaKelasChart"></canvas>
                    </div>
                @else
                    <div class="admin-empty-chart">
                        <div class="admin-empty-chart-icon">
                            🏫
                        </div>

                        <strong>
                            Belum ada data kelas periode
                        </strong>

                        <p>
                            Buat dan aktifkan kelas periode terlebih dahulu
                            agar data jumlah siswa dapat ditampilkan.
                        </p>
                    </div>
                @endif
            </div>
        </article>
    </section>

    {{-- Data chart disimpan di HTML agar tidak dibaca sebagai error JavaScript --}}
    <div
        id="adminChartData"
        hidden
        data-role-labels="{{ base64_encode(json_encode($roleLabels)) }}"
        data-jumlah-pengguna-per-role="{{ base64_encode(json_encode($jumlahPenggunaPerRole)) }}"
        data-kelas-labels="{{ base64_encode(json_encode($kelasLabels)) }}"
        data-jumlah-siswa-per-kelas="{{ base64_encode(json_encode($jumlahSiswaPerKelas)) }}"
    ></div>
@endsection

@push('scripts')
    {{-- Library Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') {
                console.error(
                    'Chart.js gagal dimuat. Periksa koneksi internet.'
                );

                return;
            }

            const chartDataElement =
                document.getElementById('adminChartData');

            if (!chartDataElement) {
                console.error(
                    'Data chart Dashboard Admin tidak ditemukan.'
                );

                return;
            }

            function decodeChartData(encodedData) {
                if (!encodedData) {
                    return [];
                }

                try {
                    return JSON.parse(atob(encodedData));
                } catch (error) {
                    console.error(
                        'Data chart tidak dapat dibaca:',
                        error
                    );

                    return [];
                }
            }

            const roleLabels = decodeChartData(
                chartDataElement.dataset.roleLabels
            );

            const jumlahPenggunaPerRole = decodeChartData(
                chartDataElement.dataset.jumlahPenggunaPerRole
            );

            const kelasLabels = decodeChartData(
                chartDataElement.dataset.kelasLabels
            );

            const jumlahSiswaPerKelas = decodeChartData(
                chartDataElement.dataset.jumlahSiswaPerKelas
            );

            Chart.defaults.font.family =
                'Inter, "Segoe UI", Arial, sans-serif';

            Chart.defaults.color = '#64748b';

            /*
            |--------------------------------------------------------------------------
            | Chart Pengguna Berdasarkan Role
            |--------------------------------------------------------------------------
            */

            const penggunaRoleCanvas =
                document.getElementById('penggunaRoleChart');

            if (penggunaRoleCanvas) {
                new Chart(penggunaRoleCanvas, {
                    type: 'bar',

                    data: {
                        labels: roleLabels,

                        datasets: [
                            {
                                label: 'Jumlah pengguna',
                                data: jumlahPenggunaPerRole,

                                backgroundColor: [
                                    'rgba(37, 99, 235, 0.82)',
                                    'rgba(8, 145, 178, 0.82)',
                                    'rgba(124, 58, 237, 0.82)',
                                    'rgba(245, 158, 11, 0.82)',
                                    'rgba(22, 163, 74, 0.82)',
                                    'rgba(30, 64, 175, 0.82)'
                                ],

                                borderColor: [
                                    '#2563eb',
                                    '#0891b2',
                                    '#7c3aed',
                                    '#f59e0b',
                                    '#16a34a',
                                    '#1e40af'
                                ],

                                borderWidth: 1,
                                borderRadius: 7,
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
                                            context.raw +
                                            ' pengguna'
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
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
            | Chart Siswa Berdasarkan Kelas
            |--------------------------------------------------------------------------
            */

            const siswaKelasCanvas =
                document.getElementById('siswaKelasChart');

            if (siswaKelasCanvas) {
                new Chart(siswaKelasCanvas, {
                    type: 'bar',

                    data: {
                        labels: kelasLabels,

                        datasets: [
                            {
                                label: 'Jumlah siswa',
                                data: jumlahSiswaPerKelas,

                                backgroundColor:
                                    'rgba(22, 163, 74, 0.80)',

                                borderColor: '#16a34a',
                                borderWidth: 1,
                                borderRadius: 7,
                                borderSkipped: false,
                                maxBarThickness: 42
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
                                            ' siswa'
                                        );
                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                ticks: {
                                    color: '#475569',
                                    maxRotation: 45,
                                    minRotation: 0,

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
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush