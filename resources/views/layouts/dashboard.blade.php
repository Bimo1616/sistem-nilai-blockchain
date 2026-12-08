<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>
        @yield('title', 'Dashboard') - Sistem Nilai Blockchain
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#0f172a">

    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-dark: #1e3a8a;
            --primary-soft: #dbeafe;

            --secondary: #0f172a;
            --secondary-light: #1e293b;

            --background: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;

            --border: #e2e8f0;
            --border-dark: #cbd5e1;

            --text: #0f172a;
            --text-secondary: #334155;
            --text-muted: #64748b;
            --text-soft: #94a3b8;

            --success: #16a34a;
            --success-dark: #166534;
            --success-soft: #dcfce7;

            --warning: #f59e0b;
            --warning-dark: #92400e;
            --warning-soft: #fef3c7;

            --danger: #dc2626;
            --danger-dark: #991b1b;
            --danger-soft: #fee2e2;

            --info: #0891b2;
            --info-dark: #155e75;
            --info-soft: #cffafe;

            --purple: #7c3aed;
            --purple-dark: #5b21b6;
            --purple-soft: #ede9fe;

            --sidebar-width: 280px;
            --topbar-height: 76px;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;

            --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.06);
            --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.07);
            --shadow-lg: 0 18px 45px rgba(15, 23, 42, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family:
                Inter,
                "Segoe UI",
                Roboto,
                Helvetica,
                Arial,
                sans-serif;

            background: var(--background);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        /* =========================================================
           APP LAYOUT
        ========================================================= */

        .app {
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;

            display: flex;
            flex-direction: column;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(37, 99, 235, 0.25),
                    transparent 35%
                ),
                linear-gradient(
                    180deg,
                    #0f172a 0%,
                    #111c33 48%,
                    #0f172a 100%
                );

            color: #ffffff;
            border-right: 1px solid rgba(148, 163, 184, 0.12);
            box-shadow: 10px 0 35px rgba(15, 23, 42, 0.12);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .sidebar-header {
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.14);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo-container {
            width: 48px;
            height: 48px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 6px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.22);
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 9px;
        }

        .brand-logo-fallback {
            width: 100%;
            height: 100%;
            display: none;
            align-items: center;
            justify-content: center;

            border-radius: 9px;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
        }

        .brand-content {
            min-width: 0;
        }

        .brand-title {
            margin: 0;
            color: #ffffff;
            font-size: 15px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.2px;
        }

        .brand-subtitle {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 11.5px;
            line-height: 1.4;
        }

        .sidebar-body {
            flex: 1;
            overflow-y: auto;
            padding: 16px 13px;
        }

        .sidebar-body::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-body::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.32);
            border-radius: 999px;
        }

        /* =========================================================
           USER PANEL
        ========================================================= */

        .user-panel {
            display: flex;
            align-items: center;
            gap: 11px;

            margin-bottom: 20px;
            padding: 12px;

            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 15px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            background: linear-gradient(
                135deg,
                #3b82f6,
                #1d4ed8
            );

            color: #ffffff;
            font-size: 17px;
            font-weight: 800;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.28);
        }

        .user-information {
            min-width: 0;
            flex: 1;
        }

        .user-name {
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            max-width: 100%;
            margin-top: 5px;
            padding: 3px 8px;

            border-radius: 999px;
            background: rgba(59, 130, 246, 0.18);
            border: 1px solid rgba(96, 165, 250, 0.25);

            color: #bfdbfe;
            font-size: 10.5px;
            font-weight: 700;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role::before {
            content: "";
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.12);
        }

        /* =========================================================
           SIDEBAR MENU
        ========================================================= */

        .menu-section {
            margin-bottom: 18px;
        }

        .menu-title {
            margin: 0 10px 8px;
            color: #64748b;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .menu-link {
            position: relative;

            display: flex;
            align-items: center;
            gap: 11px;

            min-height: 43px;
            margin-bottom: 5px;
            padding: 10px 12px;

            border-radius: 11px;
            color: #cbd5e1;

            font-size: 13.5px;
            font-weight: 500;

            transition:
                background 0.18s ease,
                color 0.18s ease,
                transform 0.18s ease;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(2px);
        }

        .menu-link.active {
            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );

            color: #ffffff;
            font-weight: 700;
            box-shadow: 0 9px 20px rgba(37, 99, 235, 0.27);
        }

        .menu-link.active::after {
            content: "";
            position: absolute;
            right: 10px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.13);
        }

        .menu-icon {
            width: 25px;
            height: 25px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;
            background: rgba(255, 255, 255, 0.07);

            font-size: 14px;
            line-height: 1;
        }

        .menu-link.active .menu-icon {
            background: rgba(255, 255, 255, 0.16);
        }

        .menu-label {
            min-width: 0;
            flex: 1;
        }

        .sidebar-footer {
            padding: 14px 13px 18px;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 11px;
            padding: 9px 11px;

            border-radius: 10px;
            background: rgba(22, 163, 74, 0.09);
            border: 1px solid rgba(34, 197, 94, 0.14);

            color: #bbf7d0;
            font-size: 11px;
            font-weight: 600;
        }

        .system-status-dot {
            width: 8px;
            height: 8px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            width: 100%;
            min-height: 42px;

            display: flex;
            align-items: center;
            gap: 10px;

            padding: 10px 12px;
            border: 1px solid rgba(248, 113, 113, 0.20);
            border-radius: 11px;

            background: rgba(220, 38, 38, 0.10);
            color: #fecaca;

            cursor: pointer;
            font-size: 13.5px;
            font-weight: 700;
            text-align: left;

            transition:
                background 0.18s ease,
                color 0.18s ease;
        }

        .logout-button:hover {
            background: #dc2626;
            color: #ffffff;
        }

        /* =========================================================
           MAIN CONTENT
        ========================================================= */

        .main {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            margin-left: var(--sidebar-width);

            display: flex;
            flex-direction: column;

            transition:
                margin-left 0.25s ease,
                width 0.25s ease;
        }

        .topbar {
            min-height: var(--topbar-height);

            position: sticky;
            top: 0;
            z-index: 900;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;

            padding: 14px 28px;

            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            backdrop-filter: blur(12px);
        }

        .topbar-left {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sidebar-toggle {
            width: 42px;
            height: 42px;
            flex-shrink: 0;

            display: none;
            align-items: center;
            justify-content: center;

            border: 1px solid var(--border);
            border-radius: 11px;
            background: var(--surface);
            color: var(--text-secondary);

            cursor: pointer;
            font-size: 20px;
            box-shadow: var(--shadow-sm);
        }

        .sidebar-toggle:hover {
            background: var(--surface-soft);
            color: var(--primary);
        }

        .topbar-heading {
            min-width: 0;
        }

        .topbar-title {
            margin: 0;
            color: var(--text);
            font-size: 21px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: -0.35px;
        }

        .topbar-subtitle {
            margin-top: 4px;
            color: var(--text-muted);
            font-size: 12.5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .trust-indicator {
            display: flex;
            align-items: center;
            gap: 8px;

            padding: 8px 11px;
            border-radius: 10px;

            background: var(--success-soft);
            color: var(--success-dark);

            font-size: 11.5px;
            font-weight: 700;
        }

        .trust-indicator-icon {
            width: 23px;
            height: 23px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 8px;
            background: #ffffff;
            font-size: 12px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 7px 9px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface-soft);
        }

        .topbar-avatar {
            width: 36px;
            height: 36px;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;
            background: linear-gradient(
                135deg,
                var(--primary),
                var(--primary-dark)
            );

            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
        }

        .topbar-user-info {
            min-width: 0;
            max-width: 175px;
        }

        .topbar-user-name {
            display: block;
            color: var(--text);
            font-size: 12.5px;
            font-weight: 750;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-user-role {
            display: block;
            margin-top: 1px;
            color: var(--text-muted);
            font-size: 10.5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .content {
            flex: 1;
            width: 100%;
            padding: 26px 28px 34px;
        }

        .content-inner {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
        }

        .page-footer {
            padding: 15px 28px;
            border-top: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.68);
            color: var(--text-soft);
            font-size: 11.5px;
            text-align: center;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 950;

            display: none;

            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
        }

        /* =========================================================
           CARDS
        ========================================================= */

        .card {
            position: relative;

            margin-bottom: 20px;
            padding: 20px;

            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);

            transition:
                box-shadow 0.2s ease,
                transform 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card h1,
        .card h2,
        .card h3,
        .card h4 {
            color: var(--text);
        }

        .card h2,
        .card h3 {
            margin-top: 0;
        }

        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;

            margin: -20px -20px 20px;
            padding: 18px 20px;

            border-bottom: 1px solid var(--border);
        }

        .card-title {
            margin: 0;
            color: var(--text);
            font-size: 17px;
            font-weight: 800;
        }

        .card-description {
            margin: 5px 0 0;
            color: var(--text-muted);
            font-size: 12.5px;
        }

        /* =========================================================
           STATISTIC CARDS
        ========================================================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 20px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;

            min-height: 128px;
            padding: 19px;

            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
        }

        .stat-card::after {
            content: "";
            position: absolute;
            top: -34px;
            right: -34px;

            width: 105px;
            height: 105px;
            border-radius: 50%;

            background: rgba(37, 99, 235, 0.06);
        }

        .stat-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            background: var(--primary-soft);
            color: var(--primary-dark);

            font-size: 20px;
        }

        .stat-label {
            margin-top: 16px;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 650;
        }

        .stat-value {
            margin-top: 3px;
            color: var(--text);
            font-size: 27px;
            font-weight: 850;
            line-height: 1.2;
        }

        .stat-meta {
            margin-top: 7px;
            color: var(--text-soft);
            font-size: 11.5px;
        }

        /* =========================================================
           BUTTONS
        ========================================================= */

        .btn {
            min-height: 38px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            padding: 8px 13px;

            border: 1px solid transparent;
            border-radius: 9px;

            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
            text-decoration: none;

            transition:
                background 0.18s ease,
                color 0.18s ease,
                border-color 0.18s ease,
                transform 0.18s ease,
                box-shadow 0.18s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 7px 15px rgba(37, 99, 235, 0.20);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            color: #ffffff;
        }

        .btn-success {
            background: var(--success);
            color: #ffffff;
        }

        .btn-success:hover {
            background: #15803d;
            color: #ffffff;
        }

        .btn-warning {
            background: var(--warning);
            color: #ffffff;
        }

        .btn-warning:hover {
            background: #d97706;
            color: #ffffff;
        }

        .btn-danger {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #b91c1c;
            color: #ffffff;
        }

        .btn-secondary {
            background: #475569;
            color: #ffffff;
        }

        .btn-secondary:hover {
            background: #334155;
            color: #ffffff;
        }

        .btn-outline {
            background: #ffffff;
            color: var(--text-secondary);
            border-color: var(--border-dark);
        }

        .btn-outline:hover {
            background: var(--surface-soft);
            color: var(--primary);
            border-color: #93c5fd;
        }

        .btn-disabled,
        .btn:disabled {
            background: #cbd5e1;
            color: #64748b;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* =========================================================
           BADGES
        ========================================================= */

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;

            padding: 4px 9px;
            border-radius: 999px;

            background: var(--primary-soft);
            color: var(--primary-dark);

            font-size: 11.5px;
            font-weight: 750;
            line-height: 1.35;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .badge-success {
            background: var(--success-soft);
            color: var(--success-dark);
        }

        .badge-danger {
            background: var(--danger-soft);
            color: var(--danger-dark);
        }

        .badge-warning {
            background: var(--warning-soft);
            color: var(--warning-dark);
        }

        .badge-info {
            background: var(--info-soft);
            color: var(--info-dark);
        }

        .badge-purple {
            background: var(--purple-soft);
            color: var(--purple-dark);
        }

        .badge-secondary {
            background: #e2e8f0;
            color: #475569;
        }

        /* =========================================================
           ALERTS
        ========================================================= */

        .alert {
            position: relative;

            margin-bottom: 16px;
            padding: 13px 15px;

            border: 1px solid transparent;
            border-radius: 11px;

            font-size: 13px;
            line-height: 1.55;
        }

        .alert-success {
            background: var(--success-soft);
            border-color: #bbf7d0;
            color: var(--success-dark);
        }

        .alert-danger {
            background: var(--danger-soft);
            border-color: #fecaca;
            color: var(--danger-dark);
        }

        .alert-warning {
            background: var(--warning-soft);
            border-color: #fde68a;
            color: var(--warning-dark);
        }

        .alert-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        /* =========================================================
           TABLES
        ========================================================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;

            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
        }

        .table-wrapper::-webkit-scrollbar {
            height: 7px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--surface);
        }

        .table th {
            padding: 12px 14px;

            background: var(--surface-soft);
            border: none;
            border-bottom: 1px solid var(--border);

            color: var(--text-secondary);
            font-size: 11.5px;
            font-weight: 800;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            white-space: nowrap;
        }

        .table td {
            padding: 12px 14px;

            border: none;
            border-bottom: 1px solid #edf2f7;

            color: var(--text-secondary);
            font-size: 13px;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr {
            transition: background 0.16s ease;
        }

        .table tbody tr:hover {
            background: #f8fbff;
        }

        .table th:first-child {
            border-top-left-radius: 12px;
        }

        .table th:last-child {
            border-top-right-radius: 12px;
        }

        /* Membantu tabel lama yang belum memakai class .table */
        .card table {
            max-width: 100%;
        }

        /* =========================================================
           FORMS
        ========================================================= */

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;

            color: var(--text-secondary);
            font-size: 12.5px;
            font-weight: 750;
        }

        .form-control {
            width: 100%;
            min-height: 43px;

            padding: 10px 12px;

            border: 1px solid var(--border-dark);
            border-radius: 10px;

            background: #ffffff;
            color: var(--text);

            font-size: 13.5px;
            outline: none;

            transition:
                border-color 0.18s ease,
                box-shadow 0.18s ease,
                background 0.18s ease;
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-control:focus {
            border-color: var(--primary);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.11);
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
        }

        .form-help {
            margin-top: 5px;
            color: var(--text-muted);
            font-size: 11.5px;
        }

        .input-error {
            border-color: var(--danger) !important;
        }

        .error-text {
            display: block;
            margin-top: 5px;
            color: var(--danger);
            font-size: 11.5px;
        }

        /* =========================================================
           PAGE ELEMENTS
        ========================================================= */

        .page-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;

            margin-bottom: 18px;
        }

        .page-actions-left,
        .page-actions-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            width: 100%;
            max-width: 420px;
        }

        .search-box input {
            width: 100%;
            min-height: 43px;

            padding: 10px 40px 10px 13px;

            border: 1px solid var(--border-dark);
            border-radius: 10px;

            background: var(--surface);
            color: var(--text);
            outline: none;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        }

        .search-box-icon {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            color: var(--text-soft);
            pointer-events: none;
        }

        .text-muted {
            color: var(--text-muted);
        }

        .text-primary {
            color: var(--primary);
        }

        .text-success {
            color: var(--success);
        }

        .text-danger {
            color: var(--danger);
        }

        .text-warning {
            color: var(--warning);
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: 700;
        }

        .w-100 {
            width: 100%;
        }

        .d-flex {
            display: flex;
        }

        .align-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .gap-8 {
            gap: 8px;
        }

        .gap-12 {
            gap: 12px;
        }

        /* =========================================================
           BLOCKCHAIN INFORMATION
        ========================================================= */

        .blockchain-card {
            padding: 18px;

            background:
                linear-gradient(
                    135deg,
                    rgba(237, 233, 254, 0.82),
                    rgba(239, 246, 255, 0.95)
                );

            border: 1px solid #c4b5fd;
            border-radius: var(--radius-lg);
        }

        .blockchain-status {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .blockchain-status-icon {
            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 13px;
            background: var(--purple);
            color: #ffffff;
            font-size: 20px;
        }

        .hash-box {
            padding: 10px 12px;

            border: 1px solid #ddd6fe;
            border-radius: 9px;

            background: rgba(255, 255, 255, 0.78);
            color: #4c1d95;

            font-family:
                Consolas,
                Monaco,
                "Courier New",
                monospace;

            font-size: 11.5px;
            word-break: break-all;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1250px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .trust-indicator {
                display: none;
            }
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-105%);
                box-shadow: none;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 18px 0 50px rgba(15, 23, 42, 0.35);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main {
                width: 100%;
                margin-left: 0;
            }

            .sidebar-toggle {
                display: flex;
            }

            .topbar {
                padding: 12px 20px;
            }

            .content {
                padding: 22px 20px 30px;
            }
        }

        @media (max-width: 768px) {
            :root {
                --topbar-height: 68px;
            }

            .topbar {
                gap: 12px;
                padding: 11px 14px;
            }

            .topbar-title {
                font-size: 17px;
            }

            .topbar-subtitle {
                max-width: 440px;
                font-size: 11px;
            }

            .topbar-user-info {
                display: none;
            }

            .topbar-user {
                padding: 5px;
                border: none;
                background: transparent;
            }

            .topbar-avatar {
                width: 37px;
                height: 37px;
            }

            .content {
                padding: 18px 14px 26px;
            }

            .card {
                padding: 16px;
                border-radius: 14px;
            }

            .card-header {
                margin: -16px -16px 16px;
                padding: 15px 16px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .stat-card {
                min-height: auto;
            }

            .page-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .page-actions-left,
            .page-actions-right {
                width: 100%;
            }

            .search-box {
                max-width: none;
            }

            .page-footer {
                padding: 13px 14px;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: min(86vw, 300px);
            }

            .topbar-subtitle {
                display: none;
            }

            .topbar-title {
                max-width: 195px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .content {
                padding: 15px 11px 24px;
            }

            .card {
                padding: 14px;
            }

            .btn {
                min-height: 39px;
            }
        }

        @media print {
            .sidebar,
            .topbar,
            .page-footer,
            .sidebar-overlay {
                display: none !important;
            }

            .main {
                width: 100%;
                margin-left: 0;
            }

            .content {
                padding: 0;
            }

            .card {
                box-shadow: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="app">

    {{-- Overlay saat sidebar dibuka di HP --}}
    <div
        id="sidebarOverlay"
        class="sidebar-overlay"
        aria-hidden="true"
    ></div>

    {{-- SIDEBAR --}}
    <aside
        id="appSidebar"
        class="sidebar"
        aria-label="Navigasi utama"
    >
        <div class="sidebar-header">
            <div class="brand">
                <div class="brand-logo-container">
                    <img
                        src="{{ asset('assets/landing/logo-smp-asjap.png') }}"
                        alt="Logo SMPN 1 Astanajapura"
                        class="brand-logo"
                        onerror="
                            this.style.display='none';
                            this.nextElementSibling.style.display='flex';
                        "
                    >

                    <div class="brand-logo-fallback">
                        S1
                    </div>
                </div>

                <div class="brand-content">
                    <p class="brand-title">
                        Sistem Nilai Blockchain
                    </p>

                    <div class="brand-subtitle">
                        SMPN 1 Astanajapura
                    </div>
                </div>
            </div>
        </div>

        <div class="sidebar-body">

            {{-- Profil pengguna --}}
            <div class="user-panel">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                </div>

                <div class="user-information">
                    <div
                        class="user-name"
                        title="{{ Auth::user()->nama }}"
                    >
                        {{ Auth::user()->nama }}
                    </div>

                    <span
                        class="user-role"
                        title="{{ Auth::user()->role }}"
                    >
                        {{ Auth::user()->role }}
                    </span>
                </div>
            </div>

            {{-- MENU UTAMA --}}
            <div class="menu-section">
                <div class="menu-title">
                    Menu Utama
                </div>

                {{-- ADMIN --}}
                @if(Auth::user()->role === 'Admin')
                    <a
                        class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                        href="{{ route('admin.pengguna.index') }}"
                    >
                        <span class="menu-icon">👥</span>
                        <span class="menu-label">Data Pengguna</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}"
                        href="{{ route('admin.kelas.index') }}"
                    >
                        <span class="menu-icon">🏫</span>
                        <span class="menu-label">Data Kelas</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.mata-pelajaran.*') ? 'active' : '' }}"
                        href="{{ route('admin.mata-pelajaran.index') }}"
                    >
                        <span class="menu-icon">📘</span>
                        <span class="menu-label">Data Mata Pelajaran</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.periode-semester.*') ? 'active' : '' }}"
                        href="{{ route('admin.periode-semester.index') }}"
                    >
                        <span class="menu-icon">📅</span>
                        <span class="menu-label">Data Periode Semester</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.kelas-periode.*') ? 'active' : '' }}"
                        href="{{ route('admin.kelas-periode.index') }}"
                    >
                        <span class="menu-icon">🗂</span>
                        <span class="menu-label">Data Kelas Periode</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('admin.anggota-kelas.*') ? 'active' : '' }}"
                        href="{{ route('admin.anggota-kelas.index') }}"
                    >
                        <span class="menu-icon">🎓</span>
                        <span class="menu-label">Data Anggota Kelas</span>
                    </a>
                @endif

                {{-- KEPALA SEKOLAH --}}
                @if(Auth::user()->role === 'Kepala Sekolah')
                    <a
                        class="menu-link {{ request()->routeIs('kepsek.dashboard') ? 'active' : '' }}"
                        href="{{ route('kepsek.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('kepsek.pengampu-mapel.*') ? 'active' : '' }}"
                        href="{{ route('kepsek.pengampu-mapel.index') }}"
                    >
                        <span class="menu-icon">👨‍🏫</span>
                        <span class="menu-label">
                            Penugasan Guru Pengampu
                        </span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('kepsek.validasi-nilai.*') ? 'active' : '' }}"
                        href="{{ route('kepsek.validasi-nilai.index') }}"
                    >
                        <span class="menu-icon">✓</span>
                        <span class="menu-label">
                            Validasi Nilai Kelas
                        </span>
                    </a>
                @endif

                {{-- GURU MATA PELAJARAN --}}
                @if(Auth::user()->role === 'Guru Mata Pelajaran')
                    <a
                        class="menu-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}"
                        href="{{ route('guru.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('guru.kelas-mapel.*') ? 'active' : '' }}"
                        href="{{ route('guru.kelas-mapel.index') }}"
                    >
                        <span class="menu-icon">🏫</span>
                        <span class="menu-label">
                            Daftar Kelas Mapel
                        </span>
                    </a>

                    <!-- <a
                        class="menu-link {{ request()->routeIs('guru.kelas-mapel.*') ? 'active' : '' }}"
                        href="{{ route('guru.kelas-mapel.index') }}"
                    >
                        <span class="menu-icon">✎</span>
                        <span class="menu-label">Input Nilai</span>
                    </a> -->
                @endif

                {{-- KURIKULUM --}}
                @if(Auth::user()->role === 'Kurikulum')
                    <a
                        class="menu-link {{ request()->routeIs('kurikulum.dashboard') ? 'active' : '' }}"
                        href="{{ route('kurikulum.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('kurikulum.verifikasi-nilai.*') ? 'active' : '' }}"
                        href="{{ route('kurikulum.verifikasi-nilai.index') }}"
                    >
                        <span class="menu-icon">✓</span>
                        <span class="menu-label">
                            Verifikasi Nilai Kelas
                        </span>
                    </a>
                @endif

                {{-- WALI KELAS --}}
                @if(Auth::user()->role === 'Wali Kelas')
                    <a
                        class="menu-link {{ request()->routeIs('wali.dashboard') ? 'active' : '' }}"
                        href="{{ route('wali.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('wali.blockchain.*') ? 'active' : '' }}"
                        href="{{ route('wali.blockchain.index') }}"
                    >
                        <span class="menu-icon">🏫</span>
                        <span class="menu-label">Kelas Saya</span>
                    </a>


                    <a
                        class="menu-link {{ request()->routeIs('wali.kenaikan-kelas.*') ? 'active' : '' }}"
                        href="{{ route('wali.kenaikan-kelas.index') }}"
                    >
                        <span class="menu-icon">⬆</span>
                        <span class="menu-label">Kenaikan Kelas</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('wali.lanjut-semester.*') ? 'active' : '' }}"
                        href="{{ route('wali.lanjut-semester.index') }}"
                    >
                        <span class="menu-icon">↪</span>
                        <span class="menu-label">Lanjut Semester</span>
                    </a>


                    <a
                        class="menu-link {{ request()->routeIs('wali.kelulusan.*') ? 'active' : '' }}"
                        href="{{ route('wali.kelulusan.index') }}"
                    >
                        <span class="menu-icon">✓</span>
                        <span class="menu-label">Kelulusan Kelas 9</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('wali.blockchain.*') ? 'active' : '' }}"
                        href="{{ route('wali.blockchain.index') }}"
                    >
                        <span class="menu-icon">⛓</span>
                        <span class="menu-label">
                            Upload Blockchain
                        </span>
                    </a>
                @endif

                {{-- SISWA --}}
                @if(Auth::user()->role === 'Siswa')
                    <a
                        class="menu-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"
                        href="{{ route('siswa.dashboard') }}"
                    >
                        <span class="menu-icon">▦</span>
                        <span class="menu-label">Dashboard</span>
                    </a>

                    <a
                        class="menu-link {{ request()->routeIs('siswa.rapor.*') ? 'active' : '' }}"
                        href="{{ route('siswa.rapor.index') }}"
                    >
                        <span class="menu-icon">📄</span>
                        <span class="menu-label">Rapor/Nilai</span>
                    </a>
                @endif
            </div>

            {{-- MENU AKUN --}}
            <div class="menu-section">
                <div class="menu-title">
                    Pengaturan Akun
                </div>

                <a
                    class="menu-link {{ request()->routeIs('akun.ubah-password') ? 'active' : '' }}"
                    href="{{ route('akun.ubah-password') }}"
                >
                    <span class="menu-icon">🔐</span>
                    <span class="menu-label">Ubah Password</span>
                </a>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="system-status">
                <span class="system-status-dot"></span>
                <span>Sistem aktif dan terlindungi</span>
            </div>

            <form
                method="POST"
                action="{{ route('logout') }}"
                class="logout-form"
            >
                @csrf

                <button
                    class="logout-button"
                    type="submit"
                    onclick="
                        return confirm(
                            'Apakah Anda yakin ingin keluar dari sistem?'
                        );
                    "
                >
                    <span class="menu-icon">↪</span>
                    <span>Keluar dari Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN AREA --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="topbar-left">
                <button
                    type="button"
                    id="sidebarToggle"
                    class="sidebar-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div class="topbar-heading">
                    <h1 class="topbar-title">
                        @yield('page_title', 'Dashboard')
                    </h1>

                    <div class="topbar-subtitle">
                        Sistem Hybrid Pengelolaan Nilai Akademik
                        Berbasis Web dan Blockchain
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="trust-indicator">
                    <span class="trust-indicator-icon">✓</span>

                    <span>
                        Academic Trust System
                    </span>
                </div>

                <div class="topbar-user">
                    <div class="topbar-avatar">
                        {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
                    </div>

                    <div class="topbar-user-info">
                        <span
                            class="topbar-user-name"
                            title="{{ Auth::user()->nama }}"
                        >
                            {{ Auth::user()->nama }}
                        </span>

                        <span
                            class="topbar-user-role"
                            title="{{ Auth::user()->role }}"
                        >
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <section class="content">
            <div class="content-inner">
                @yield('content')
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="page-footer">
            © {{ date('Y') }} SMPN 1 Astanajapura ·
            Sistem Pengelolaan Nilai Akademik Berbasis Blockchain
        </footer>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleButton = document.getElementById('sidebarToggle');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
            document.body.classList.add('sidebar-open');

            toggleButton.setAttribute('aria-expanded', 'true');
            overlay.setAttribute('aria-hidden', 'false');
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.classList.remove('sidebar-open');

            toggleButton.setAttribute('aria-expanded', 'false');
            overlay.setAttribute('aria-hidden', 'true');
        }

        toggleButton.addEventListener('click', function () {
            if (sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        document.querySelectorAll('.menu-link').forEach(function (menuLink) {
            menuLink.addEventListener('click', function () {
                if (window.innerWidth <= 1024) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024) {
                closeSidebar();
            }
        });
    });
</script>

@stack('scripts')

</body>
</html>