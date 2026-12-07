
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - JADWAL DAN HASIL SELEKSI
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $user->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $dashboardPage = $dashboardPage ?? request('page', 'schedule');

    $isSchedulePage = $dashboardPage === 'schedule';
    $isResultsPage = $dashboardPage === 'results';

    $totalSchedules = (int) ($totalSchedules ?? 0);
    $upcomingSchedules = (int) ($upcomingSchedules ?? 0);

    $totalSelectionResults = (int) ($totalSelectionResults ?? 0);
    $totalSelectionHistories = (int) ($totalSelectionHistories ?? 0);
    $passedApplications = (int) ($passedApplications ?? 0);

    $scheduleRows = $scheduleRows ?? collect();
    $selectionResultRows = $selectionResultRows ?? collect();
    $selectionHistoryRows = $selectionHistoryRows ?? collect();

    $scheduleModuleAvailable = $scheduleModuleAvailable ?? false;
    $resultModuleAvailable = $resultModuleAvailable ?? false;
    $historyModuleAvailable = $historyModuleAvailable ?? false;

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Manajemen Seleksi | Equityworld Futures</title>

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

        button {
            font: inherit;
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

        /* TABS */

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .tab-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
        }

        .tab-link:hover {
            background: #f7f9fc;
        }

        .tab-link.active {
            border-color: var(--navy);
            background: var(--navy);
            color: white;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 14px;
            margin-bottom: 23px;
        }

        .stat-card,
        .card {
            min-width: 0;
            padding: 18px;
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

        /* CARD */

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

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .applicant-table {
            width: 100%;
            min-width: 900px;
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

        .applicant-table tr:last-child td {
            border-bottom: 0;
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

        .status.neutral {
            background: #edf0f5;
            color: #748195;
        }

        /* EMPTY AND WARNING */

        .empty-state {
            padding: 35px 15px;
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

        .module-warning {
            padding: 14px 16px;
            margin-bottom: 17px;
            border: 1px solid #f2d7a7;
            border-radius: 8px;
            background: #fff8e9;
            color: #8a5a13;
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

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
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
               class="nav-link {{ $isSchedulePage ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                Jadwal Seleksi
            </a>

            <a href="{{ route('hrd.dashboard', ['page' => 'results']) }}"
               class="nav-link {{ $isResultsPage ? 'active' : '' }}">
                <span class="nav-icon">✓</span>
                Hasil Seleksi
            </a>


            <div class="menu-heading">PELAPORAN</div>

            <a href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
               class="nav-link">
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


    {{-- MAIN --}}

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
                    <strong>Manajemen Seleksi</strong>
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


            {{-- NOTIFIKASI --}}

            @if(session('success'))
                <div class="module-warning">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="module-warning">
                    {{ session('error') }}
                </div>
            @endif


            {{-- WELCOME --}}

            <section class="welcome">

                <div class="welcome-label">
                    RECRUITMENT SELECTION PROCESS
                </div>

                <h1>Manajemen Seleksi</h1>

                <p>
                    Pantau agenda wawancara, tahapan seleksi,
                    hasil penilaian, keputusan penerimaan,
                    dan riwayat perubahan status pelamar.
                </p>

            </section>


            {{-- TAB NAVIGATION --}}

            <div class="tabs">

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
                    class="tab-link {{ $isSchedulePage ? 'active' : '' }}"
                >
                    ▦ &nbsp; Jadwal Seleksi
                </a>

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'results']) }}"
                    class="tab-link {{ $isResultsPage ? 'active' : '' }}"
                >
                    ✓ &nbsp; Hasil Seleksi
                </a>

            </div>


            {{-- JADWAL SELEKSI --}}

            @if($isSchedulePage)

                <section class="stats-grid">

                    <article class="stat-card">
                        <div class="stat-label">Total Jadwal</div>

                        <div class="stat-number">
                            {{ number_format($totalSchedules, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Seluruh agenda seleksi.
                        </div>
                    </article>


                    <article class="stat-card">
                        <div class="stat-label">Jadwal Mendatang</div>

                        <div class="stat-number">
                            {{ number_format($upcomingSchedules, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Agenda yang belum berlangsung.
                        </div>
                    </article>

                </section>


                <section class="card">

                    <div class="card-header">

                        <div>
                            <div class="card-title">
                                Agenda Seleksi dan Wawancara
                            </div>

                            <div class="card-description">
                                Daftar jadwal seleksi yang tersimpan.
                            </div>
                        </div>

                        <span class="period-label">
                            SELECTION SCHEDULE
                        </span>

                    </div>


                    @if($scheduleModuleAvailable)

                        <div class="table-wrap">

                            <table class="applicant-table">

                                <thead>
                                    <tr>
                                        <th>NAMA PELAMAR</th>
                                        <th>POSISI</th>
                                        <th>JENIS LAMARAN</th>
                                        <th>TAHAPAN</th>
                                        <th>TANGGAL</th>
                                        <th>JAM</th>
                                        <th>PEWAWANCARA</th>
                                        <th>LOKASI</th>
                                        <th>KEHADIRAN</th>
                                    </tr>
                                </thead>


                                <tbody>

                                    @forelse($scheduleRows as $schedule)

                                        @php

                                            $attendance = strtolower(
                                                (string) ($schedule->attendance_status ?? 'pending')
                                            );

                                            $attendanceClass = $attendance === 'present'
                                                ? 'success'
                                                : (
                                                    $attendance === 'absent'
                                                        ? 'danger'
                                                        : 'warning'
                                                );

                                        @endphp


                                        <tr>

                                            <td>
                                                <strong class="applicant-name">
                                                    {{ $schedule->full_name ?? 'Pelamar #' . $schedule->application_id }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $schedule->position ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $schedule->job_type === 'internship' ? 'Magang' : 'Staff' }}
                                            </td>

                                            <td>
                                                {{ $schedule->stage ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $schedule->scheduled_at
                                                    ? \Illuminate\Support\Carbon::parse($schedule->scheduled_at)->format('d M Y')
                                                    : '-' }}
                                            </td>

                                            <td>
                                                {{ $schedule->scheduled_at
                                                    ? \Illuminate\Support\Carbon::parse($schedule->scheduled_at)->format('H:i')
                                                    : '-' }}
                                            </td>

                                            <td>
                                                {{ $schedule->interviewer_name ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $schedule->location ?? $schedule->meeting_link ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="status {{ $attendanceClass }}">
                                                    {{ strtoupper($attendance) }}
                                                </span>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="9">
                                                <div class="empty-state">
                                                    <strong>Belum Ada Jadwal Seleksi</strong>
                                                    <p>
                                                        Jadwal seleksi belum tersedia.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="module-warning">

                            <strong>Modul Jadwal Belum Terhubung.</strong>

                            Tabel <code>selection_schedules</code> belum tersedia
                            pada database yang sudah diperiksa.

                            Modul ini memerlukan migration, controller,
                            dan route sebelum HRD dapat menyimpan jadwal.

                        </div>

                        <div class="empty-state">
                            <strong>Belum Ada Data Jadwal</strong>
                            <p>
                                Data jadwal akan muncul setelah modul penyimpanan
                                jadwal seleksi diintegrasikan.
                            </p>
                        </div>

                    @endif

                </section>

            @endif


            {{-- HASIL SELEKSI --}}

            @if($isResultsPage)

                <section class="stats-grid">

                    <article class="stat-card">
                        <div class="stat-label">Total Hasil Penilaian</div>

                        <div class="stat-number">
                            {{ number_format($totalSelectionResults, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Seluruh hasil tahapan seleksi.
                        </div>
                    </article>


                    <article class="stat-card">
                        <div class="stat-label">Riwayat Seleksi</div>

                        <div class="stat-number">
                            {{ number_format($totalSelectionHistories, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Perubahan status yang tercatat.
                        </div>
                    </article>


                    <article class="stat-card">
                        <div class="stat-label">Pelamar Diterima</div>

                        <div class="stat-number">
                            {{ number_format($passedApplications, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Berdasarkan status lamaran.
                        </div>
                    </article>

                </section>


                {{-- HASIL PENILAIAN --}}

                <section class="card" style="margin-bottom:20px">

                    <div class="card-header">

                        <div>
                            <div class="card-title">
                                Hasil Penilaian Seleksi
                            </div>

                            <div class="card-description">
                                Rekapitulasi nilai dan keputusan setiap tahapan.
                            </div>
                        </div>

                        <span class="period-label">
                            SELECTION RESULTS
                        </span>

                    </div>


                    @if($resultModuleAvailable)

                        <div class="table-wrap">

                            <table class="applicant-table">

                                <thead>
                                    <tr>
                                        <th>NAMA PELAMAR</th>
                                        <th>POSISI</th>
                                        <th>JENIS LAMARAN</th>
                                        <th>TAHAPAN</th>
                                        <th>NILAI</th>
                                        <th>EVALUATOR</th>
                                        <th>KEPUTUSAN</th>
                                        <th>TANGGAL PENILAIAN</th>
                                    </tr>
                                </thead>


                                <tbody>

                                    @forelse($selectionResultRows as $result)

                                        @php

                                            $decision = strtolower(
                                                (string) ($result->decision ?? 'menunggu')
                                            );

                                            $decisionClass = in_array(
                                                $decision,
                                                ['lolos', 'lulus', 'diterima', 'passed', 'accepted'],
                                                true
                                            )
                                                ? 'success'
                                                : (
                                                    in_array($decision, ['ditolak', 'rejected', 'gagal'], true)
                                                        ? 'danger'
                                                        : 'warning'
                                                );

                                        @endphp


                                        <tr>

                                            <td>
                                                <strong class="applicant-name">
                                                    {{ $result->full_name ?? 'Pelamar #' . $result->application_id }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $result->position ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $result->job_type === 'internship' ? 'Magang' : 'Staff' }}
                                            </td>

                                            <td>
                                                {{ $result->stage ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $result->score ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $result->evaluator_name ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="status {{ $decisionClass }}">
                                                    {{ strtoupper($decision) }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $result->evaluated_at
                                                    ? \Illuminate\Support\Carbon::parse($result->evaluated_at)->format('d M Y H:i')
                                                    : '-' }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="8">
                                                <div class="empty-state">
                                                    <strong>Belum Ada Hasil Penilaian</strong>
                                                    <p>
                                                        Hasil seleksi belum tersedia.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="module-warning">
                            <strong>Modul Penilaian Belum Terhubung.</strong>
                            Tabel <code>selection_results</code> belum tersedia
                            pada database yang sudah diperiksa.
                        </div>

                        <div class="empty-state">
                            <strong>Belum Ada Data Penilaian</strong>
                            <p>
                                Data penilaian akan muncul setelah modul
                                penyimpanan hasil seleksi dibuat.
                            </p>
                        </div>

                    @endif

                </section>


                {{-- RIWAYAT SELEKSI --}}

                <section class="card">

                    <div class="card-header">

                        <div>
                            <div class="card-title">
                                Riwayat Perubahan Status
                            </div>

                            <div class="card-description">
                                Rekam jejak perubahan status pelamar.
                            </div>
                        </div>

                        <span class="period-label">
                            SELECTION HISTORY
                        </span>

                    </div>


                    @if($historyModuleAvailable)

                        <div class="table-wrap">

                            <table class="applicant-table">

                                <thead>
                                    <tr>
                                        <th>NAMA PELAMAR</th>
                                        <th>STATUS SEBELUMNYA</th>
                                        <th>STATUS TERBARU</th>
                                        <th>CATATAN</th>
                                        <th>HRD</th>
                                        <th>TANGGAL</th>
                                    </tr>
                                </thead>


                                <tbody>

                                    @forelse($selectionHistoryRows as $history)

                                        <tr>

                                            <td>
                                                {{ $history->full_name ?? 'Pelamar #' . $history->application_id }}
                                            </td>

                                            <td>
                                                {{ $history->old_status ?? '-' }}
                                            </td>

                                            <td>
                                                <span class="status info">
                                                    {{ $history->new_status ?? '-' }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $history->notes ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $history->changed_by ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $history->created_at
                                                    ? \Illuminate\Support\Carbon::parse($history->created_at)->format('d M Y H:i')
                                                    : '-' }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="6">
                                                <div class="empty-state">
                                                    <strong>Belum Ada Riwayat Seleksi</strong>
                                                    <p>
                                                        Belum ada perubahan status yang tercatat.
                                                    </p>
                                                </div>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-state">
                            <strong>Riwayat Seleksi Belum Tersedia</strong>
                            <p>
                                Tabel selection_histories belum tersedia.
                                Riwayat akan ditampilkan setelah backend
                                pencatatan perubahan status dibuat.
                            </p>
                        </div>

                    @endif

                </section>

            @endif


            {{-- FOOTER --}}

            <footer class="footer">

                <div>
                    <strong>PT. Equityworld Futures</strong>
                    <br>
                    Human Resource & Recruitment Management
                </div>

                <div>
                    Modul Jadwal dan Hasil Seleksi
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

    window.toggleSidebar = function () {
        shell?.classList.toggle('sidebar-open');
    };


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


    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            shell?.classList.remove('sidebar-open');
        }

    });

})();

</script>

</body>
</html>