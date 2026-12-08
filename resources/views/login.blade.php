<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Nilai Blockchain</title>

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #0f172a;
            --soft-blue: #eff6ff;
            --muted: #64748b;
            --border: #dbeafe;
            --white: #ffffff;
            --danger: #dc2626;
        }

        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(37, 99, 235, 0.28), transparent 32%),
                radial-gradient(circle at bottom right, rgba(14, 165, 233, 0.25), transparent 30%),
                linear-gradient(135deg, #0f172a 0%, #1e3a8a 45%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 26px;
            color: var(--secondary);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1180px;
            min-height: 650px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 30px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .hero {
            position: relative;
            padding: 48px;
            background:
                linear-gradient(135deg, rgba(239, 246, 255, 0.96), rgba(255, 255, 255, 0.95)),
                url("{{ asset('assets/landing/pattern-blockchain.svg') }}");
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .school-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .school-logo {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            background: var(--white);
            border: 2px solid var(--border);
            padding: 10px;
            box-shadow: 0 10px 28px rgba(37, 99, 235, 0.16);
        }

        .school-name {
            margin: 0;
            font-size: 28px;
            line-height: 1.15;
            font-weight: 800;
            color: #0f172a;
        }

        .school-subtitle {
            margin: 5px 0 0;
            font-size: 15px;
            color: var(--muted);
            font-weight: 600;
        }

        .headline {
            margin-top: 42px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1e40af;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .headline h1 {
            margin: 0;
            font-size: 52px;
            line-height: 1.07;
            letter-spacing: -1px;
            color: #0f172a;
        }

        .headline p {
            margin: 18px 0 0;
            max-width: 650px;
            color: #475569;
            font-size: 18px;
            line-height: 1.7;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-top: 32px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px;
            min-height: 112px;
        }

        .feature-icon {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .feature-title {
            font-weight: 800;
            font-size: 15px;
            margin-bottom: 6px;
            color: #0f172a;
        }

        .feature-text {
            font-size: 13px;
            line-height: 1.45;
            color: #64748b;
        }

        .hero-illustration {
            margin-top: 24px;
            width: 100%;
            max-height: 205px;
            object-fit: contain;
        }

        .login-panel {
            padding: 54px 48px;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-card-title {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-card-title h2 {
            margin: 0;
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
        }

        .login-card-title p {
            margin: 10px 0 0;
            font-size: 15px;
            color: #64748b;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 14px;
            font-size: 14px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #0f172a;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap span {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #64748b;
        }

        .form-control {
            width: 100%;
            border: 1.8px solid #cbd5e1;
            border-radius: 15px;
            height: 52px;
            padding: 0 16px 0 46px;
            font-size: 15px;
            outline: none;
            transition: 0.2s ease;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13);
        }

        .btn-login {
            width: 100%;
            border: none;
            border-radius: 15px;
            height: 54px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 14px 28px rgba(37, 99, 235, 0.28);
            transition: 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(37, 99, 235, 0.34);
        }

        .login-note {
            margin-top: 24px;
            padding: 16px;
            border-radius: 16px;
            background: var(--soft-blue);
            border: 1px solid var(--border);
            color: #334155;
            font-size: 13.5px;
            line-height: 1.55;
        }

        .login-note strong {
            color: #1e40af;
        }

        .footer-small {
            margin-top: 26px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 980px) {
            body {
                padding: 14px;
            }

            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 540px;
            }

            .hero {
                padding: 30px;
            }

            .headline h1 {
                font-size: 36px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .hero-illustration {
                display: none;
            }

            .login-panel {
                padding: 34px 28px;
            }
        }
    </style>
</head>
<body>
    <main class="login-wrapper">
        <section class="hero">
            <div>
                <div class="school-brand">
                    <img
                        src="{{ landing_page_smpn1_astanajapura('public/assets/landing/logo-smpn-asjap.png') }}"
                        alt="Logo SMPN 1 Astanajapura"
                        class="school-logo"
                    >

                    <div>
                        <h1 class="school-name">SMPN 1 Astanajapura</h1>
                        <p class="school-subtitle">
                            Sistem Pengelolaan Nilai Akademik Siswa
                        </p>
                    </div>
                </div>

                <div class="headline">
                    <div class="badge">
                        🔗 Sistem Nilai Berbasis Web dan Blockchain
                    </div>

                    <h1>
                        Kelola nilai siswa lebih aman, rapi, dan terverifikasi.
                    </h1>

                    <p>
                        Aplikasi ini membantu proses input nilai, capaian
                        kompetensi, verifikasi kurikulum, validasi kepala
                        sekolah, pembuatan PDF rapor, penyimpanan IPFS,
                        dan pencatatan bukti integritas ke blockchain.
                    </p>

                    <div class="feature-grid">
                        <div class="feature-card">
                            <div class="feature-icon">📘</div>
                            <div class="feature-title">Nilai Akademik</div>
                            <div class="feature-text">
                                Pengelolaan nilai siswa berdasarkan kelas,
                                mata pelajaran, dan semester.
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">📄</div>
                            <div class="feature-title">Rapor PDF</div>
                            <div class="feature-text">
                                Pembuatan PDF rapor otomatis dari nilai final
                                dan capaian kompetensi.
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">🧩</div>
                            <div class="feature-title">IPFS & Blockchain</div>
                            <div class="feature-text">
                                Dokumen rapor memiliki CID dan hash sebagai
                                bukti integritas digital.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <img
                src="{{ asset('assets/landing/hero-education-blockchain.svg') }}"
                alt="Ilustrasi pendidikan dan blockchain"
                class="hero-illustration"
            > -->
        </section>

        <section class="login-panel">
            <div class="login-card-title">
                <h2>Masuk Sistem</h2>
                <p>Gunakan akun yang telah terdaftar pada sistem.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span>👤</span>
                        <input
                            id="username"
                            type="text"
                            name="username"
                            value="{{ old('username') }}"
                            class="form-control"
                            placeholder="Masukkan username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span>🔒</span>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Masuk
                </button>
            </form>

            <div class="login-note">
                <strong>Hak akses pengguna:</strong><br>
                Administrator, Guru Mata Pelajaran, Kurikulum,
                Kepala Sekolah, dan Wali Kelas.
            </div>

            <div class="footer-small">
                © {{ date('Y') }} SMPN 1 Astanajapura
            </div>
        </section>
    </main>
</body>
</html>
