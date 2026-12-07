
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - LAPORAN DATA PELAMAR
    | EXECUTIVE REPORTING & ANALYTICS
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $user->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $reportSummary = $reportSummary ?? [
        'total' => 0,
        'staff' => 0,
        'internship' => 0,
        'passed' => 0,
        'rejected' => 0,
        'in_process' => 0,
    ];

    $reportRows = $reportRows ?? collect();
    $chartMonths = $chartMonths ?? [];

    $reportFrom = $reportFrom ?? '';
    $reportTo = $reportTo ?? '';
    $reportType = $reportType ?? '';

    $chartMax = max(1, (int) ($chartMax ?? 1));

    $whatIfForm = $whatIfForm ?? [
        'job_type' => 'all',
        'branch' => '',
        'target_hires' => 10,
        'pass_rate' => 25,
    ];

    $whatIfResult = $whatIfResult ?? [
        'actual_candidates' => 0,
        'estimated_accepted' => 0,
        'required_candidates' => 0,
        'additional_candidates' => 0,
    ];

    $sieCourse = $sieCourse ?? [];
    $sieCpmks = $sieCpmks ?? [];
    $etlMetrics = $etlMetrics ?? [];

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laporan Rekrutmen | Equityworld Futures</title>

    <style>

        :root {
            --navy: #102b50;
            --navy-dark: #0b203c;
            --orange: #f7941d;
            --bg: #f5f7fb;
            --text: #172b45;
            --muted: #8793a5;
            --border: #e8edf4;
            --green: #16865b;
            --red: #c84c4c;
            --blue: #3975c6;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* LAYOUT */

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            width: 245px;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            background: var(--navy-dark);
            color: #dce6f4;
        }

        .main {
            min-height: 100vh;
            margin-left: 245px;
        }

        .page-content {
            max-width: 1600px;
            padding: 25px 29px 35px;
            margin: auto;
        }

        /* BRAND */

        .brand {
            min-height: 75px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 21px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
        }

        .brand-name {
            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-sub {
            margin-top: 4px;
            color: #aabbd0;
            font-size: 9px;
        }

        /* SIDEBAR */

        .sidebar-content {
            flex: 1;
            padding: 19px 12px;
            overflow-y: auto;
        }

        .menu-heading {
            padding: 15px 11px 8px;
            color: #8296b2;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            margin-bottom: 4px;
            border-radius: 7px;
            color: #c2d0e2;
            font-size: 11px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: var(--orange);
            color: white;
            font-weight: 700;
        }

        .nav-icon {
            width: 18px;
            text-align: center;
        }

        /* PROFILE */

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,.09);
        }

        .sidebar-profile-trigger {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            cursor: pointer;
            list-style: none;
        }

        .sidebar-profile-trigger::-webkit-details-marker {
            display: none;
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--orange);
            color: white;
            font-weight: 800;
        }

        .sidebar-user-info {
            flex: 1;
        }

        .sidebar-user-name {
            font-size: 11px;
            font-weight: 700;
        }

        .sidebar-user-role {
            margin-top: 3px;
            color: #91a5bf;
            font-size: 9px;
        }

        .sidebar-profile-panel {
            position: absolute;
            bottom: 75px;
            left: 15px;
            width: 215px;
            padding: 12px;
            border-radius: 10px;
            background: white;
            color: var(--navy);
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
        }

        .logout-button {
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 7px;
            background: #fff1f0;
            color: #c0392b;
            font-size: 11px;
            font-weight: 700;
        }

        /* TOPBAR */

        .topbar {
            min-height: 70px;
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 29px;
            border-bottom: 1px solid var(--border);
            background: white;
        }

        .topbar-left,
        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .profile {
            padding-left: 15px;
            border-left: 1px solid var(--border);
        }

        .profile-avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: var(--navy);
            color: white;
            font-weight: 800;
        }

        .profile-name {
            font-size: 10px;
            font-weight: 700;
        }

        .profile-role {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        .mobile-toggle {
            display: none;
            border: 0;
            background: none;
            color: var(--navy);
            font-size: 23px;
        }

        /* WELCOME */

        .welcome {
            min-height: 130px;
            padding: 26px 28px;
            margin-bottom: 23px;
            border-radius: 11px;
            background: linear-gradient(115deg, #102b50, #183c68);
            color: white;
        }

        .welcome-label {
            margin-bottom: 10px;
            color: #ffbd70;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .welcome h1 {
            margin-bottom: 9px;
            font-size: 24px;
        }

        .welcome p {
            max-width: 650px;
            color: #d0dced;
            font-size: 11px;
            line-height: 1.8;
        }

        /* CARD */

        .card {
            min-width: 0;
            padding: 19px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 19px;
        }

        .card-title {
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
        }

        .card-description {
            margin-top: 5px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
        }

        .period-label {
            color: #e88918;
            font-size: 9px;
            font-weight: 700;
        }

        /* BUTTON */

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-height: 36px;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: var(--navy);
            font-size: 10px;
            font-weight: 700;
        }

        .button-orange {
            border-color: var(--orange);
            background: var(--orange);
            color: white;
        }

        .button-orange:hover {
            background: #e7830b;
        }

        /* FORM */

        .form-control {
            width: 100%;
            min-height: 40px;
            padding: 10px 12px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            outline: none;
            background: white;
            color: var(--text);
            font-size: 11px;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(247,148,29,.12);
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344861;
            font-size: 10px;
            font-weight: 700;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 13px;
            align-items: end;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* KPI */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 14px;
            margin-bottom: 23px;
        }

        .stat-card {
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .stat-label {
            color: #78879a;
            font-size: 10px;
            font-weight: 600;
        }

        .stat-number {
            margin: 10px 0 7px;
            color: var(--navy);
            font-size: 27px;
            font-weight: 800;
        }

        .stat-description {
            color: #9aa4b2;
            font-size: 9px;
            line-height: 1.6;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .applicant-table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
        }

        .applicant-table th {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            background: #f7f9fc;
            color: #8592a5;
            font-size: 9px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        .applicant-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            color: #53657b;
            font-size: 10px;
            vertical-align: middle;
        }

        .applicant-name {
            color: var(--navy);
            font-weight: 700;
        }

        .muted {
            display: block;
            margin-top: 4px;
            color: #9aa5b3;
            font-size: 9px;
        }

        /* STATUS */

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status.success {
            background: #e4f5eb;
            color: var(--green);
        }

        .status.warning {
            background: #fff1dc;
            color: #c47b16;
        }

        .status.danger {
            background: #fde9e9;
            color: var(--red);
        }

        .status.info {
            background: #e8f0ff;
            color: var(--blue);
        }

        /* MONTHLY CHART */

        .monthly-chart {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: 100px 1fr 55px;
            align-items: center;
            gap: 12px;
        }

        .chart-label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
        }

        .chart-track {
            height: 12px;
            overflow: hidden;
            border-radius: 20px;
            background: #edf1f7;
        }

        .chart-bar {
            height: 100%;
            min-width: 0;
            border-radius: 20px;
            background: linear-gradient(90deg, #102b50, #f7941d);
        }

        .chart-value {
            color: var(--navy);
            font-size: 10px;
            font-weight: 800;
            text-align: right;
        }

        /* WHAT IF */

        .whatif-grid {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 13px;
            margin-top: 20px;
        }

        /* ETL */

        .etl-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 13px;
        }

        .etl-card {
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #f8f9fc;
        }

        .etl-stage {
            color: #e88918;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .etl-number {
            margin: 10px 0;
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
        }

        .etl-description {
            color: #78879a;
            font-size: 10px;
            line-height: 1.7;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 30px 15px;
            border: 1px dashed #dce3ed;
            border-radius: 8px;
            background: #f8f9fc;
            text-align: center;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 7px;
            color: var(--navy);
            font-size: 11px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* NOTE */

        .note {
            padding: 12px 14px;
            margin-top: 15px;
            border-radius: 7px;
            background: #f4f7fc;
            color: #627895;
            font-size: 10px;
            line-height: 1.7;
        }

        /* FOOTER */

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 16px;
            margin-top: 22px;
            border-radius: 8px;
            background: #eaf1ff;
            color: #627895;
            font-size: 9px;
            line-height: 1.6;
        }

        .footer strong {
            color: var(--navy);
        }

        /* RESPONSIVE */

        @media(max-width:1100px) {

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .whatif-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

        }

        @media(max-width:760px) {

            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s;
            }

            .app-shell.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .app-shell.sidebar-open::before {
                content: "";
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(11,32,60,.55);
            }

            .main {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .topbar {
                min-height: 62px;
                padding: 0 14px;
            }

            .profile-name,
            .profile-role {
                display: none;
            }

            .page-content {
                padding: 17px 13px 25px;
            }

            .welcome {
                padding: 21px;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .filter-grid,
            .whatif-grid,
            .etl-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .chart-row {
                grid-template-columns: 75px 1fr 40px;
                gap: 7px;
            }

            .chart-label,
            .chart-value {
                font-size: 9px;
            }

            .footer {
                flex-direction: column;
            }

        }

    </style>

</head>

<body>

<div class="app-shell" id="appShell">


    {{-- SIDEBAR --}}

    <aside class="sidebar">

        <div class="brand">

            <img
                src="{{ asset('images/logo-ewf-transparent.png') }}"
                alt="Logo Equityworld Futures"
                class="brand-logo"
            >

            <div>
                <div class="brand-name">PT. Equityworld Futures</div>
                <div class="brand-sub">HRD & Recruitment Portal</div>
            </div>

        </div>


        <div class="sidebar-content">

            <div class="menu-heading">MENU UTAMA</div>

            <a href="{{ route('hrd.dashboard', ['page' => 'home']) }}"
               class="nav-link">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>


            <div class="menu-heading">MANAJEMEN PROGRAM</div>

            <a href="{{ route('hrd.programs.internship.index') }}"
               class="nav-link">
                <span class="nav-icon">▤</span>
                Program Magang
            </a>

            <a href="{{ route('hrd.programs.vacancies.index') }}"
               class="nav-link">
                <span class="nav-icon">▣</span>
                Lowongan Pekerjaan
            </a>


            <div class="menu-heading">DATA PENDAFTARAN</div>

            <a href="{{ route('hrd.dashboard', ['page' => 'internship']) }}"
               class="nav-link">
                <span class="nav-icon">♙</span>
                Pendaftar Magang
            </a>

            <a href="{{ route('hrd.dashboard', ['page' => 'applicants']) }}"
               class="nav-link">
                <span class="nav-icon">♧</span>
                Pelamar Kerja
            </a>


            <div class="menu-heading">PROSES SELEKSI</div>

            <a href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
               class="nav-link">
                <span class="nav-icon">▦</span>
                Jadwal Seleksi
            </a>

            <a href="{{ route('hrd.dashboard', ['page' => 'results']) }}"
               class="nav-link">
                <span class="nav-icon">✓</span>
                Hasil Seleksi
            </a>


            <div class="menu-heading">PELAPORAN</div>

            <a href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
               class="nav-link active">
                <span class="nav-icon">▥</span>
                Laporan Data Pelamar
            </a>

        </div>


        <div class="sidebar-footer">

            <details>

                <summary class="sidebar-profile-trigger">

                    <div class="avatar">{{ $avatar }}</div>

                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ $displayName }}</div>
                        <div class="sidebar-user-role">Human Resource Department</div>
                    </div>

                    <span>▾</span>

                </summary>


                <div class="sidebar-profile-panel">

                    <strong>Akun HRD</strong>

                    <p style="margin:6px 0 12px;font-size:10px">
                        {{ $displayName }}
                    </p>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="logout-button">
                            ↪ Keluar dari Dashboard
                        </button>
                    </form>

                </div>

            </details>

        </div>

    </aside>


    {{-- MAIN CONTENT --}}

    <main class="main">

        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-toggle"
                    onclick="toggleSidebar()"
                    aria-controls="appShell"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div class="breadcrumb">
                    Portal HRD &nbsp;/&nbsp;
                    <strong>Laporan Data Pelamar</strong>
                </div>

            </div>


            <div class="profile">

                <div class="profile-avatar">{{ $avatar }}</div>

                <div>
                    <div class="profile-name">{{ $displayName }}</div>
                    <div class="profile-role">Human Resources</div>
                </div>

            </div>

        </header>


        <div class="page-content">


            {{-- WELCOME --}}

            <section class="welcome">

                <div class="welcome-label">
                    EXECUTIVE REPORTING & ANALYTICS
                </div>

                <h1>Laporan Rekrutmen</h1>

                <p>
                    Analisis dan evaluasi kegiatan rekrutmen berdasarkan
                    jumlah pendaftaran, jenis lamaran, posisi,
                    periode, dan hasil seleksi.
                </p>

            </section>


            {{-- =================================================
                 FILTER LAPORAN
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Filter Laporan Rekrutmen
                        </div>

                        <div class="card-description">
                            Tentukan periode dan jenis pendaftaran.
                        </div>
                    </div>

                    <span class="period-label">
                        REPORT FILTER
                    </span>

                </div>


                <form
                    method="GET"
                    action="{{ route('hrd.dashboard') }}"
                    class="filter-grid"
                >

                    <input type="hidden" name="page" value="reports">


                    <div>

                        <label>Dari Tanggal</label>

                        <input
                            type="date"
                            name="from"
                            value="{{ $reportFrom }}"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Sampai Tanggal</label>

                        <input
                            type="date"
                            name="to"
                            value="{{ $reportTo }}"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Jenis Pendaftaran</label>

                        <select name="job_type" class="form-control">

                            <option value="">Semua Jenis</option>

                            <option value="staff"
                                {{ $reportType === 'staff' ? 'selected' : '' }}>
                                Staff
                            </option>

                            <option value="internship"
                                {{ $reportType === 'internship' ? 'selected' : '' }}>
                                Magang
                            </option>

                        </select>

                    </div>


                    <div class="filter-actions">

                        <button type="submit" class="button button-orange">
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
                            class="button"
                        >
                            Reset
                        </a>

                    </div>

                </form>

            </section>


            {{-- =================================================
                 KPI LAPORAN
            ================================================== --}}

            <section class="stats-grid">

                <article class="stat-card">

                    <div class="stat-label">Total Pendaftar</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['total'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Seluruh pendaftaran sesuai filter.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">Pendaftar Staff</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['staff'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Pendaftaran posisi pekerjaan.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">Pendaftar Magang</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['internship'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Pendaftaran program magang.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">Pelamar Diterima</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['passed'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Pelamar yang lolos seleksi.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">Pelamar Ditolak</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['rejected'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Pelamar yang tidak lolos.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">Dalam Proses</div>

                    <div class="stat-number">
                        {{ number_format($reportSummary['in_process'] ?? 0, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Pelamar yang masih diproses.
                    </div>

                </article>

            </section>


            {{-- =================================================
                 GRAFIK PENDAFTARAN BULANAN
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Grafik Pendaftaran Bulanan
                        </div>

                        <div class="card-description">
                            Perbandingan jumlah pendaftar setiap bulan.
                        </div>
                    </div>

                    <span class="period-label">
                        MONTHLY ANALYTICS
                    </span>

                </div>


                @if(count($chartMonths) > 0)

                    <div class="monthly-chart">

                        @foreach($chartMonths as $month)

                            @php

                                $total = (int) ($month['total'] ?? 0);

                                $barWidth = $chartMax > 0
                                    ? min(100, ($total / $chartMax) * 100)
                                    : 0;

                            @endphp

                            <div class="chart-row">

                                <div class="chart-label">
                                    {{ $month['label'] ?? '-' }}
                                </div>

                                <div class="chart-track">

                                    <div
                                        class="chart-bar"
                                        style="width:{{ $barWidth }}%"
                                    ></div>

                                </div>

                                <div class="chart-value">
                                    {{ number_format($total, 0, ',', '.') }}
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="empty-state">
                        <strong>Belum Ada Data Grafik</strong>
                        <p>
                            Grafik akan terbentuk setelah data pendaftaran tersedia.
                        </p>
                    </div>

                @endif

            </section>


            {{-- =================================================
                 REKAPITULASI BULANAN
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Rekapitulasi Pendaftaran Bulanan
                        </div>

                        <div class="card-description">
                            Perbandingan pendaftar, penerimaan, penolakan,
                            Staff, dan Magang.
                        </div>
                    </div>

                    <span class="period-label">
                        MONTHLY REPORT
                    </span>

                </div>


                <div class="table-wrap">

                    <table class="applicant-table" id="reportTable">

                        <thead>

                            <tr>
                                <th>PERIODE</th>
                                <th>TOTAL PENDAFTAR</th>
                                <th>DITERIMA</th>
                                <th>DITOLAK</th>
                                <th>STAFF</th>
                                <th>MAGANG</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($chartMonths as $month)

                                <tr>

                                    <td>
                                        <strong class="applicant-name">
                                            {{ $month['label'] ?? '-' }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ number_format($month['total'] ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ number_format($month['passed'] ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ number_format($month['rejected'] ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ number_format($month['staff'] ?? 0, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ number_format($month['internship'] ?? 0, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <strong>Belum Ada Rekap Bulanan</strong>
                                            <p>
                                                Data bulanan belum tersedia.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="note">
                    Sumber data: tabel job_applications.
                    Rekap mengikuti hasil agregasi DashboardController.
                </div>

            </section>


            {{-- =================================================
                 DETAIL DATA PELAMAR
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Detail Data Pendaftaran
                        </div>

                        <div class="card-description">
                            Data pelamar sesuai periode dan jenis pendaftaran.
                        </div>
                    </div>

                    <span class="period-label">
                        APPLICANT DETAILS
                    </span>

                </div>


                {{-- FILTER POSISI DAN STATUS --}}

                <div class="filter-grid" style="margin-bottom:18px">

                    <div>

                        <label>Cari Posisi</label>

                        <input
                            type="search"
                            id="positionSearch"
                            class="form-control"
                            placeholder="Masukkan nama posisi..."
                        >

                    </div>


                    <div>

                        <label>Filter Status</label>

                        <select id="detailStatusFilter" class="form-control">

                            <option value="">Semua Status</option>

                            <option value="lolos">
                                Diterima
                            </option>

                            <option value="ditolak">
                                Ditolak
                            </option>

                            <option value="proses">
                                Dalam Proses
                            </option>

                            <option value="pending">
                                Menunggu
                            </option>

                        </select>

                    </div>

                </div>


                <div class="table-wrap">

                    <table class="applicant-table" id="reportDetailTable">

                        <thead>

                            <tr>
                                <th>NO.</th>
                                <th>NAMA PELAMAR</th>
                                <th>EMAIL</th>
                                <th>POSISI</th>
                                <th>JENIS PENDAFTARAN</th>
                                <th>STATUS</th>
                                <th>TANGGAL DAFTAR</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($reportRows as $index => $row)

                                @php

                                    $rawStatus = strtolower(
                                        trim((string) ($row->status ?? ''))
                                    );

                                    $passedStatuses = [
                                        'lolos',
                                        'lulus',
                                        'diterima',
                                        'accepted',
                                        'passed',
                                        'qualified',
                                    ];

                                    $rejectedStatuses = [
                                        'ditolak',
                                        'rejected',
                                        'gagal',
                                        'failed',
                                    ];

                                    $pendingStatuses = [
                                        'submitted',
                                        'pending',
                                        'menunggu',
                                        'baru',
                                        'belum_ditinjau',
                                    ];

                                    $statusClass = in_array(
                                        $rawStatus,
                                        $passedStatuses,
                                        true
                                    )
                                        ? 'success'
                                        : (
                                            in_array(
                                                $rawStatus,
                                                $rejectedStatuses,
                                                true
                                            )
                                                ? 'danger'
                                                : (
                                                    in_array(
                                                        $rawStatus,
                                                        $pendingStatuses,
                                                        true
                                                    )
                                                        ? 'warning'
                                                        : 'info'
                                                )
                                        );

                                    $statusLabel = $rawStatus ?: 'pending';

                                    $typeLabel = $row->job_type === 'internship'
                                        ? 'Magang'
                                        : 'Staff';

                                @endphp


                                <tr
                                    class="report-detail-row"
                                    data-status="{{ $statusLabel }}"
                                >

                                    <td>{{ $index + 1 }}</td>

                                    <td>
                                        <strong class="applicant-name">
                                            {{ $row->full_name ?? '-' }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $row->email ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $row->position ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $typeLabel }}
                                    </td>

                                    <td>
                                        <span class="status {{ $statusClass }}">
                                            {{ strtoupper($statusLabel) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $row->created_at
                                            ? \Illuminate\Support\Carbon::parse($row->created_at)->format('d M Y')
                                            : '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <strong>Data Pelamar Tidak Ditemukan</strong>
                                            <p>
                                                Tidak ada data yang sesuai dengan filter laporan.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="note">
                    Detail laporan menampilkan maksimal 100 pendaftaran
                    terbaru sesuai filter server.
                    Pencarian posisi dan status di atas menyaring data
                    yang sedang ditampilkan.
                </div>

            </section>


            {{-- =================================================
                 EKSPOR LAPORAN
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Ekspor Laporan
                        </div>

                        <div class="card-description">
                            Unduh rekap bulanan dan detail pendaftaran.
                        </div>
                    </div>

                    <span class="period-label">
                        EXPORT REPORT
                    </span>

                </div>


                <div style="display:flex;gap:10px;flex-wrap:wrap">

                    <button
                        type="button"
                        class="button button-orange"
                        onclick="exportReport('reportTable','rekap-bulanan-equityworld.csv')"
                    >
                        ↓ &nbsp; Unduh Rekap Bulanan
                    </button>

                    <button
                        type="button"
                        class="button button-orange"
                        onclick="exportReport('reportDetailTable','detail-pelamar-equityworld.csv')"
                    >
                        ↓ &nbsp; Unduh Detail Pelamar
                    </button>

                </div>

            </section>


            {{-- =================================================
                 WHAT IF ANALYSIS
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Simulasi Kebutuhan Penerimaan
                        </div>

                        <div class="card-description">
                            Perkirakan jumlah kandidat berdasarkan
                            target penerimaan dan tingkat kelulusan.
                        </div>
                    </div>

                    <span class="period-label">
                        WHAT-IF ANALYSIS
                    </span>

                </div>


                <form
                    method="GET"
                    action="{{ route('hrd.dashboard') }}"
                    class="filter-grid"
                >

                    <input type="hidden" name="page" value="reports">

                    <input type="hidden" name="whatif_branch" value="">


                    <div>

                        <label>Jenis Rekrutmen</label>

                        <select name="whatif_type" class="form-control">

                            <option value="all"
                                {{ ($whatIfForm['job_type'] ?? 'all') === 'all' ? 'selected' : '' }}>
                                Semua Jenis
                            </option>

                            <option value="staff"
                                {{ ($whatIfForm['job_type'] ?? '') === 'staff' ? 'selected' : '' }}>
                                Staff
                            </option>

                            <option value="internship"
                                {{ ($whatIfForm['job_type'] ?? '') === 'internship' ? 'selected' : '' }}>
                                Magang
                            </option>

                        </select>

                    </div>


                    <div>

                        <label>Target Penerimaan</label>

                        <input
                            type="number"
                            name="whatif_target"
                            min="0"
                            max="10000"
                            value="{{ $whatIfForm['target_hires'] ?? 10 }}"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Asumsi Kelulusan (%)</label>

                        <input
                            type="number"
                            name="whatif_pass_rate"
                            min="1"
                            max="100"
                            step="0.1"
                            value="{{ $whatIfForm['pass_rate'] ?? 25 }}"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <button type="submit" class="button button-orange">
                            Hitung Simulasi
                        </button>

                    </div>

                </form>


                {{-- HASIL WHAT IF --}}

                <div class="whatif-grid">

                    <article class="stat-card">

                        <div class="stat-label">
                            Kandidat Aktual
                        </div>

                        <div class="stat-number">
                            {{ number_format($whatIfResult['actual_candidates'] ?? 0, 0, ',', '.') }}
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Estimasi Diterima
                        </div>

                        <div class="stat-number">
                            {{ number_format($whatIfResult['estimated_accepted'] ?? 0, 0, ',', '.') }}
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Kebutuhan Kandidat
                        </div>

                        <div class="stat-number">
                            {{ number_format($whatIfResult['required_candidates'] ?? 0, 0, ',', '.') }}
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Tambahan Kandidat
                        </div>

                        <div class="stat-number">
                            {{ number_format($whatIfResult['additional_candidates'] ?? 0, 0, ',', '.') }}
                        </div>

                    </article>

                </div>


                <div class="note">
                    Simulasi menggunakan data aktual sebagai dasar.
                    Hasil simulasi tidak mengubah data operasional MySQL.
                </div>

            </section>


            {{-- =================================================
                 PEMETAAN CPMK SIE
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Pemetaan Capaian Pembelajaran SIE
                        </div>

                        <div class="card-description">
                            Hubungan implementasi sistem HRD dengan
                            capaian pembelajaran Sistem Informasi Eksekutif.
                        </div>
                    </div>

                    <span class="period-label">
                        CPMK SIE
                    </span>

                </div>


                <div class="table-wrap">

                    <table class="applicant-table">

                        <thead>

                            <tr>
                                <th>CPMK</th>
                                <th>CAPAIAN PEMBELAJARAN</th>
                                <th>IMPLEMENTASI PROJECT</th>
                                <th>BUKTI</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($sieCpmks as $cpmk)

                                <tr>

                                    <td>
                                        <span class="status info">
                                            {{ $cpmk['code'] }}
                                        </span>
                                    </td>

                                    <td>

                                        <strong class="applicant-name">
                                            {{ $cpmk['title'] }}
                                        </strong>

                                        <span class="muted">
                                            {{ $cpmk['outcome'] }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $cpmk['implementation'] }}
                                    </td>

                                    <td>
                                        {{ $cpmk['evidence'] }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <strong>Data CPMK Belum Tersedia</strong>
                                            <p>
                                                Pemetaan CPMK belum disediakan oleh controller.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <div class="note">

                    Mata Kuliah:
                    {{ $sieCourse['name'] ?? '-' }}

                    |

                    Kode:
                    {{ $sieCourse['code'] ?? '-' }}

                    |

                    {{ $sieCourse['credits'] ?? 0 }} SKS

                </div>

            </section>


            {{-- =================================================
                 ETL REPORT
            ================================================== --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Ringkasan Proses ETL
                        </div>

                        <div class="card-description">
                            Proses pengolahan data operasional menjadi
                            informasi eksekutif.
                        </div>
                    </div>

                    <span class="period-label">
                        ETL PROCESS
                    </span>

                </div>


                <div class="etl-grid">

                    @forelse($etlMetrics as $etl)

                        <article class="etl-card">

                            <div class="etl-stage">
                                {{ $etl['stage'] }}
                            </div>

                            <div class="etl-number">
                                {{ number_format($etl['count'], 0, ',', '.') }}
                            </div>

                            <div class="etl-description">
                                {{ $etl['description'] }}
                            </div>

                        </article>

                    @empty

                        <div class="empty-state">
                            <strong>Data ETL Belum Tersedia</strong>
                            <p>
                                Ringkasan ETL belum tersedia.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            {{-- FOOTER --}}

            <footer class="footer">

                <div>
                    <strong>PT. Equityworld Futures</strong>
                    <br>
                    Human Resource & Recruitment Management
                </div>

                <div>
                    Modul Laporan Rekrutmen
                    <br>
                    Sistem Informasi Rekrutmen
                </div>

            </footer>

        </div>

    </main>

</div>


<script>

(function () {

    'use strict';

    const shell = document.getElementById('appShell');


    // =====================================================
    // SIDEBAR
    // =====================================================

    window.toggleSidebar = function () {

        shell?.classList.toggle('sidebar-open');

    };


    // =====================================================
    // FILTER POSISI DAN STATUS
    // =====================================================

    const positionSearch = document.getElementById('positionSearch');

    const statusFilter = document.getElementById('detailStatusFilter');


    function filterReportDetails() {

        const keyword = (
            positionSearch?.value || ''
        ).toLowerCase().trim();

        const selectedStatus = (
            statusFilter?.value || ''
        ).toLowerCase();


        document.querySelectorAll('.report-detail-row').forEach(
            function (row) {

                const rowText = row.innerText.toLowerCase();

                const rowStatus = row.dataset.status || '';

                let matchesStatus = true;

                if (selectedStatus === 'lolos') {

                    matchesStatus = [
                        'lolos',
                        'lulus',
                        'diterima',
                        'accepted',
                        'passed',
                        'qualified'
                    ].includes(rowStatus);

                } else if (selectedStatus === 'ditolak') {

                    matchesStatus = [
                        'ditolak',
                        'rejected',
                        'gagal',
                        'failed'
                    ].includes(rowStatus);

                } else if (selectedStatus === 'pending') {

                    matchesStatus = [
                        'submitted',
                        'pending',
                        'menunggu',
                        'baru',
                        'belum_ditinjau'
                    ].includes(rowStatus);

                } else if (selectedStatus === 'proses') {

                    matchesStatus = [
                        'diproses',
                        'proses',
                        'review',
                        'screening',
                        'administrasi',
                        'tes',
                        'interview',
                        'wawancara'
                    ].includes(rowStatus);

                }


                const matchesPosition = rowText.includes(keyword);

                row.style.display =
                    matchesPosition && matchesStatus
                        ? ''
                        : 'none';

            }
        );

    }


    positionSearch?.addEventListener(
        'input',
        filterReportDetails
    );

    statusFilter?.addEventListener(
        'change',
        filterReportDetails
    );


    // =====================================================
    // EXPORT CSV
    // =====================================================

    window.exportReport = function (tableId, filename) {

        const table = document.getElementById(tableId);

        if (!table) {

            alert('Tabel laporan tidak ditemukan.');

            return;

        }


        const rows = Array.from(
            table.querySelectorAll('tr')
        );


        const csv = rows.map(function (row) {

            const cells = Array.from(
                row.querySelectorAll('th, td')
            );

            return cells.map(function (cell) {

                let value = cell.innerText
                    .replace(/\s+/g, ' ')
                    .trim();

                // MENCEGAH CSV FORMULA INJECTION

                if (/^[=+\-@\t\r]/.test(value)) {

                    value = "'" + value;

                }

                return '"' + value.replace(/"/g, '""') + '"';

            }).join(',');

        }).join('\r\n');


        const blob = new Blob(
            ['\uFEFF' + csv],
            {
                type: 'text/csv;charset=utf-8;'
            }
        );


        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');

        link.href = url;

        link.download = filename;

        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);

        setTimeout(function () {

            URL.revokeObjectURL(url);

        }, 1000);

    };


    // =====================================================
    // TUTUP SIDEBAR MOBILE
    // =====================================================

    document.addEventListener('click', function (event) {

        if (

            shell &&

            window.innerWidth <= 760 &&

            shell.classList.contains('sidebar-open') &&

            !event.target.closest('.sidebar') &&

            !event.target.closest('.mobile-toggle')

        ) {

            shell.classList.remove('sidebar-open');

        }

    });


    // =====================================================
    // ESCAPE KEY
    // =====================================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            shell?.classList.remove('sidebar-open');

        }

    });

})();

</script>

</body>
</html>