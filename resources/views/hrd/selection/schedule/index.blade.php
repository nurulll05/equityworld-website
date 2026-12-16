
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $user?->name ?? 'HRD';

    $avatar = strtoupper(
        substr($displayName, 0, 1)
    );

    $applications = collect($applications ?? []);

    $scheduleRows = $scheduleRows ?? collect();

    $applicationLookup = $applications->keyBy('id');

    $totalSchedules = (int) ($totalSchedules ?? 0);

    $upcomingSchedules = (int) ($upcomingSchedules ?? 0);

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Jadwal Seleksi | Equityworld Futures</title>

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
            background: var(--bg);
            color: var(--text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =================================================
           LAYOUT
        ================================================= */

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            width: 245px;
            background: var(--navy-dark);
            color: white;
            transition: transform .25s ease;
        }

        .main {
            min-height: 100vh;
            margin-left: 245px;
            transition: margin-left .25s ease;
        }

        .app-shell.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        .app-shell.sidebar-collapsed .main {
            margin-left: 0;
        }

        .page-content {
            width: 100%;
            max-width: 1600px;
            padding: 25px 29px 35px;
            margin: auto;
        }

        /* =================================================
           BRAND
        ================================================= */

        .brand {
            min-height: 78px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,.09);
        }

        .brand-logo {
            width: 45px;
            height: 45px;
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

        /* =================================================
           SIDEBAR NAVIGATION
        ================================================= */

        .sidebar-content {
            flex: 1;
            padding: 17px 12px;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .sidebar-content::-webkit-scrollbar {
            display: none;
        }

        .menu-heading {
            padding: 15px 11px 8px;
            color: #8296b2;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 42px;
            padding: 10px 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #c2d0e2;
            font-size: 11px;
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .nav-link.active {
            background: var(--orange);
            color: white;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(247,148,29,.2);
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        /* =================================================
           PROFILE SIDEBAR
        ================================================= */

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,.1);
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

        .sidebar-profile-trigger::marker {
            content: "";
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--orange);
            color: white;
            font-weight: 800;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            overflow: hidden;
            color: white;
            font-size: 11px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            margin-top: 4px;
            color: #aabbd0;
            font-size: 9px;
        }

        .sidebar-profile-panel {
            position: absolute;
            bottom: 75px;
            left: 15px;
            z-index: 120;
            width: 215px;
            padding: 14px;
            border-radius: 9px;
            background: white;
            color: var(--navy);
            box-shadow: 0 8px 25px rgba(0,0,0,.2);
        }

        .sidebar-profile-chevron {
            transition: transform .2s;
        }

        .sidebar-profile-dropdown[open] .sidebar-profile-chevron {
            transform: rotate(180deg);
        }

        .logout-button {
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 7px;
            background: #fff0ef;
            color: #c0392b;
            font-size: 10px;
            font-weight: 800;
        }

        /* =================================================
           TOPBAR
        ================================================= */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 70px;
            padding: 0 29px;
            border-bottom: 1px solid var(--border);
            background: white;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .mobile-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--navy);
            font-size: 23px;
        }

        .mobile-toggle:hover {
            background: #f1f4f8;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--navy);
            color: white;
            font-weight: 800;
        }

        .profile-name {
            color: var(--navy);
            font-size: 10px;
            font-weight: 800;
        }

        .profile-role {
            margin-top: 3px;
            color: var(--muted);
            font-size: 9px;
        }

        /* =================================================
           PAGE HEADER
        ================================================= */

        .welcome {
            padding: 25px 28px;
            margin-bottom: 22px;
            border-radius: 11px;
            background: linear-gradient(115deg, #102b50, #183c68);
            color: white;
        }

        .welcome-label {
            margin-bottom: 9px;
            color: #ffbd70;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .welcome h1 {
            margin-bottom: 9px;
            font-size: 24px;
            font-weight: 800;
        }

        .welcome p {
            max-width: 650px;
            color: #d0dced;
            font-size: 11px;
            line-height: 1.8;
        }

        /* =================================================
           ALERT
        ================================================= */

        .alert {
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            border: 1px solid #bce8d0;
            background: #e8f7ef;
            color: #16865b;
        }

        .alert-warning {
            border: 1px solid #f4dfad;
            background: #fff8e8;
            color: #a66b0a;
        }

        .alert-danger {
            border: 1px solid #f2c6c6;
            background: #fff0f0;
            color: #c0392b;
        }

        /* =================================================
           STATISTICS
        ================================================= */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .stat-label {
            color: #77879a;
            font-size: 10px;
            font-weight: 700;
        }

        .stat-number {
            margin: 10px 0 5px;
            color: var(--navy);
            font-size: 29px;
            font-weight: 800;
        }

        .stat-description {
            color: #9aa5b3;
            font-size: 9px;
        }

        /* =================================================
           CARD
        ================================================= */

        .card {
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
            box-shadow: 0 3px 12px rgba(16,43,80,.025);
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
            font-size: 13px;
            font-weight: 800;
        }

        .card-description {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        .period-label {
            color: #e88918;
            font-size: 9px;
            font-weight: 800;
        }

        /* =================================================
           BUTTON
        ================================================= */

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            min-height: 37px;
            padding: 9px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            color: var(--navy);
            font-size: 10px;
            font-weight: 800;
            transition: .2s;
        }

        .button:hover {
            background: #f3f6fa;
        }

        .button-orange {
            border-color: var(--orange);
            background: var(--orange);
            color: white;
        }

        .button-orange:hover {
            background: #e7830b;
            color: white;
        }

        .button-danger {
            border-color: #f3cccc;
            background: #fff1f0;
            color: #c0392b;
        }

        .button-small {
            min-height: 30px;
            padding: 6px 9px;
            font-size: 9px;
        }

        /* =================================================
           FORM
        ================================================= */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
        }

        .form-group {
            min-width: 0;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 7px;
            color: #344861;
            font-size: 10px;
            font-weight: 800;
        }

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

        textarea.form-control {
            min-height: 85px;
            resize: vertical;
        }

        .form-hint {
            margin-top: 6px;
            color: var(--muted);
            font-size: 9px;
            line-height: 1.6;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 17px;
        }

        /* =================================================
           TABLE
        ================================================= */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .schedule-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        .schedule-table th {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            background: #f7f9fc;
            color: #8592a5;
            font-size: 9px;
            font-weight: 800;
            text-align: left;
            white-space: nowrap;
        }

        .schedule-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            color: #53657b;
            font-size: 10px;
            vertical-align: middle;
        }

        .schedule-table tr:last-child td {
            border-bottom: 0;
        }

        .applicant-name {
            color: var(--navy);
            font-weight: 800;
        }

        .sub-text {
            margin-top: 4px;
            color: #94a0af;
            font-size: 9px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-success {
            background: #e4f5eb;
            color: var(--green);
        }

        .status-warning {
            background: #fff1dc;
            color: #b87512;
        }

        .status-danger {
            background: #fde9e9;
            color: var(--red);
        }

        .status-info {
            background: #e8f0ff;
            color: var(--blue);
        }

        .status-neutral {
            background: #eef1f5;
            color: #65758b;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        /* =================================================
           SEARCH AND FILTER
        ================================================= */

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 17px;
        }

        .toolbar-field {
            width: 230px;
            max-width: 100%;
        }

        /* =================================================
           EMPTY STATE
        ================================================= */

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
            font-size: 12px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* =================================================
           MODAL
        ================================================= */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 200;
            justify-content: center;
            align-items: center;
            padding: 18px;
            overflow-y: auto;
            background: rgba(8,25,48,.62);
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            width: 100%;
            max-width: 650px;
            max-height: 92vh;
            overflow-y: auto;
            border-radius: 12px;
            background: white;
            box-shadow: 0 15px 45px rgba(0,0,0,.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
        }

        .modal-title {
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
        }

        .modal-close {
            display: grid;
            place-items: center;
            width: 31px;
            height: 31px;
            border: 0;
            border-radius: 7px;
            background: #f1f3f7;
            color: var(--navy);
            font-size: 18px;
        }

        .modal-body {
            padding: 20px;
        }

        /* =================================================
           NOTE AND FOOTER
        ================================================= */

        .note {
            padding: 12px 14px;
            margin-top: 15px;
            border-radius: 7px;
            background: #f4f7fc;
            color: #627895;
            font-size: 10px;
            line-height: 1.7;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 18px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            margin-top: 22px;
            border-radius: 8px;
            background: #eaf1ff;
            color: #627895;
            font-size: 9px;
            line-height: 1.7;
        }

        .footer strong {
            color: var(--navy);
        }

        /* =================================================
           OVERLAY
        ================================================= */

        .sidebar-overlay {
            display: none;
        }

        /* =================================================
           RESPONSIVE
        ================================================= */

        @media(max-width:1100px) {

            .page-content {
                padding: 20px;
            }

            .schedule-table {
                min-width: 900px;
            }

        }

        @media(max-width:760px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .app-shell.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .sidebar-overlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(11,32,60,.55);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: .2s;
            }

            .app-shell.sidebar-open .sidebar-overlay {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            .main {
                width: 100%;
                margin-left: 0;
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
                font-size: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-number {
                font-size: 24px;
            }

            .toolbar {
                align-items: stretch;
            }

            .toolbar-field {
                width: 100%;
            }

            .footer {
                flex-direction: column;
            }

        }

        @media(max-width:420px) {

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .card {
                padding: 15px;
            }

            .stat-number {
                font-size: 22px;
            }

        }

    </style>

</head>

<body>

<div class="app-shell" id="appShell">

    {{-- =================================================
         SIDEBAR
    ================================================== --}}

    <aside class="sidebar" id="hrdSidebar">

        {{-- BRAND --}}

        <div class="brand">

            <img
                src="{{ asset('images/logo-ewf-transparent.png') }}"
                alt="Logo Equityworld Futures"
                class="brand-logo"
            >

            <div>

                <div class="brand-name">
                    PT. Equityworld Futures
                </div>

                <div class="brand-sub">
                    HRD & Recruitment Portal
                </div>

            </div>

        </div>

        {{-- NAVIGATION --}}

        <nav class="sidebar-content">

            <div class="menu-heading">
                MENU UTAMA
            </div>

            <a
                href="{{ route('hrd.dashboard') }}"
                class="nav-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}"
            >
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <div class="menu-heading">
                MANAJEMEN PROGRAM
            </div>

            <a
                href="{{ route('hrd.programs.internship.index') }}"
                class="nav-link {{ request()->routeIs('hrd.programs.internship.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▤</span>
                Program Magang
            </a>

            <a
                href="{{ route('hrd.programs.vacancies.index') }}"
                class="nav-link {{ request()->routeIs('hrd.programs.vacancies.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▣</span>
                Lowongan Pekerjaan
            </a>

            <div class="menu-heading">
                DATA PENDAFTARAN
            </div>

            <a
                href="{{ route('hrd.applicants.internship.index') }}"
                class="nav-link {{ request()->routeIs('hrd.applicants.internship.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♙</span>
                Pendaftar Magang
            </a>

            <a
                href="{{ route('hrd.applicants.staff.index') }}"
                class="nav-link {{ request()->routeIs('hrd.applicants.staff.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♧</span>
                Pelamar Kerja
            </a>

            <div class="menu-heading">
                PROSES SELEKSI
            </div>

            <a
                href="{{ route('hrd.selection.schedule') }}"
                class="nav-link active"
                aria-current="page"
            >
                <span class="nav-icon">▦</span>
                Jadwal Seleksi
            </a>

            <div class="menu-heading">
                PELAPORAN
            </div>

            <a
                href="{{ route('hrd.reports.index') }}"
                class="nav-link {{ request()->routeIs('hrd.reports.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">▥</span>
                Laporan Data Pelamar
            </a>

        </nav>

        {{-- PROFIL HRD --}}

        <div class="sidebar-footer">

            <details class="sidebar-profile-dropdown">

                <summary class="sidebar-profile-trigger">

                    <div class="avatar">
                        {{ $avatar }}
                    </div>

                    <div class="sidebar-user-info">

                        <div class="sidebar-user-name">
                            {{ $displayName }}
                        </div>

                        <div class="sidebar-user-role">
                            Human Resource Department
                        </div>

                    </div>

                    <span class="sidebar-profile-chevron">
                        ▾
                    </span>

                </summary>

                <div class="sidebar-profile-panel">

                    <strong>Akun HRD</strong>

                    <p style="margin:6px 0 12px;font-size:10px">
                        {{ $displayName }}
                    </p>

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="logout-button"
                        >
                            ↪ Keluar dari Dashboard
                        </button>

                    </form>

                </div>

            </details>

        </div>

    </aside>

    {{-- OVERLAY --}}

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
    ></div>

    {{-- =================================================
         MAIN
    ================================================== --}}

    <main class="main">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-toggle"
                    id="mobileToggle"
                    aria-controls="hrdSidebar"
                    aria-expanded="false"
                    aria-label="Buka navigasi"
                >
                    ☰
                </button>

                <div class="breadcrumb">
                    Portal HRD /
                    <strong>Jadwal Seleksi</strong>
                </div>

            </div>

            <div class="profile">

                <div class="profile-avatar">
                    {{ $avatar }}
                </div>

                <div>

                    <div class="profile-name">
                        {{ $displayName }}
                    </div>

                    <div class="profile-role">
                        Human Resources
                    </div>

                </div>

            </div>

        </header>

        <div class="page-content">

            {{-- NOTIFIKASI --}}

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('email_success'))
                <div class="alert alert-success">
                    <strong>Email berhasil dikirim!</strong>
                    {{ session('email_success') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning">
                    {{ session('warning') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">

                    <strong>Periksa kembali formulir:</strong>

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>
            @endif

            {{-- HEADER --}}

            <section class="welcome">

                <div class="welcome-label">
                    HRD RECRUITMENT MANAGEMENT
                </div>

                <h1>Jadwal Seleksi</h1>

                <p>
                    Kelola jadwal tes dan wawancara pelamar.
                    Sistem akan mengirimkan undangan dan informasi
                    perubahan jadwal ke alamat email yang terdaftar
                    pada formulir pendaftaran pelamar.
                </p>

            </section>

            {{-- STATISTIK --}}

            <section class="stats-grid">

                <article class="stat-card">

                    <div class="stat-label">
                        TOTAL JADWAL SELEKSI
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalSchedules, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Seluruh jadwal yang tersimpan.
                    </div>

                </article>

                <article class="stat-card">

                    <div class="stat-label">
                        JADWAL MENDATANG
                    </div>

                    <div class="stat-number">
                        {{ number_format($upcomingSchedules, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Jadwal yang belum dilaksanakan.
                    </div>

                </article>

            </section>

            {{-- FORM TAMBAH JADWAL --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Tambah Jadwal Seleksi
                        </div>

                        <div class="card-description">
                            Tentukan pelamar dan informasi pelaksanaan seleksi.
                        </div>

                    </div>

                    <span class="period-label">
                        CREATE SCHEDULE
                    </span>

                </div>

                @if(!$hasSchedules)

                    <div class="alert alert-danger">
                        Tabel selection_schedules belum tersedia.
                        Periksa dan jalankan migration terlebih dahulu.
                    </div>

                @elseif(!$hasApplications)

                    <div class="alert alert-danger">
                        Tabel job_applications belum tersedia.
                    </div>

                @else

                    <form
                        action="{{ route('hrd.selection.schedule.store') }}"
                        method="POST"
                    >

                        @csrf

                        <div class="form-grid">

                            {{-- PILIH PELAMAR --}}

                            <div class="form-group full">

                                <label class="form-label">
                                    Pilih Pelamar *
                                </label>

                                <select
                                    name="application_id"
                                    class="form-control"
                                    required
                                >

                                    <option value="">
                                        -- Pilih pelamar --
                                    </option>

                                    @foreach($applications as $application)

                                        <option
                                            value="{{ $application->id }}"
                                            {{ old('application_id') == $application->id ? 'selected' : '' }}
                                        >

                                            {{ $application->full_name ?? 'Nama tidak tersedia' }}

                                            -
                                            {{ $application->position ?? 'Posisi tidak tersedia' }}

                                            -
                                            {{ $application->email ?? 'Email tidak tersedia' }}

                                        </option>

                                    @endforeach

                                </select>

                                <div class="form-hint">
                                    Email undangan otomatis dikirim ke email
                                    yang tersimpan pada data pendaftaran pelamar.
                                </div>

                            </div>

                            {{-- TAHAPAN --}}

                            <div class="form-group">

                                <label class="form-label">
                                    Tahapan Seleksi *
                                </label>
                                
                        <select
                            name="selection_stage"
                            class="form-control"
                            required
                        >
                            <option value="Wawancara" selected>
                                Wawancara
                            </option>

                            <option value="Tes Kompetensi">
                                Tes Kompetensi
                            </option>
                        </select>

                            </div>

                            {{-- TANGGAL --}}

                            <div class="form-group">

                                <label class="form-label">
                                    Tanggal dan Waktu Seleksi *
                                </label>

                                <input
                                    type="datetime-local"
                                    name="scheduled_at"
                                    class="form-control"
                                    value="{{ old('scheduled_at') }}"
                                    min="{{ now()->format('Y-m-d\TH:i') }}"
                                    required
                                >

                            </div>

                            {{-- LOKASI --}}

                            <div class="form-group full">

                                <label class="form-label">
                                    Lokasi atau Link Seleksi
                                </label>

                                <input
                                    type="text"
                                    name="location"
                                    class="form-control"
                                    value="{{ old('location') }}"
                                    placeholder="Contoh: Kantor Equityworld Futures / Link Zoom"
                                    maxlength="255"
                                >

                            </div>

                            {{-- CATATAN --}}

                            <div class="form-group full">

                                <label class="form-label">
                                    Catatan untuk Pelamar
                                </label>

                                <textarea
                                    name="notes"
                                    class="form-control"
                                    placeholder="Contoh: Harap membawa CV dan dokumen pendukung."
                                >{{ old('notes') }}</textarea>

                            </div>

                        </div>

                        <div class="form-actions">

                            <button
                                type="reset"
                                class="button"
                            >
                                Reset
                            </button>

                            <button
                                type="submit"
                                class="button button-orange"
                            >
                                + Simpan Jadwal dan Kirim Email
                            </button>

                        </div>

                    </form>

                @endif

            </section>

            {{-- DAFTAR JADWAL --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Daftar Jadwal Seleksi
                        </div>

                        <div class="card-description">
                            Kelola seluruh jadwal seleksi yang telah dibuat HRD.
                        </div>

                    </div>

                    <span class="period-label">
                        SELECTION SCHEDULE
                    </span>

                </div>

                {{-- SEARCH DAN FILTER --}}

                <div class="toolbar">

                    <div class="toolbar-field">

                        <label class="form-label">
                            Cari Pelamar atau Posisi
                        </label>

                        <input
                            type="search"
                            id="scheduleSearch"
                            class="form-control"
                            placeholder="Cari nama, email, posisi..."
                        >

                    </div>

                    <div class="toolbar-field">

                        <label class="form-label">
                            Filter Status Jadwal
                        </label>

                        <select
                            id="scheduleStatusFilter"
                            class="form-control"
                        >

                            <option value="">
                                Semua Status
                            </option>

                            <option value="scheduled">
                                Terjadwal
                            </option>

                            <option value="completed">
                                Selesai
                            </option>

                            <option value="cancelled">
                                Dibatalkan
                            </option>

                        </select>

                    </div>

                </div>

                <div class="table-wrap">

                    <table
                        class="schedule-table"
                        id="scheduleTable"
                    >

                        <thead>

                            <tr>

                                <th>NO.</th>

                                <th>NAMA PELAMAR</th>

                                <th>TAHAPAN SELEKSI</th>

                                <th>TANGGAL DAN WAKTU</th>

                                <th>LOKASI</th>

                                <th>STATUS JADWAL</th>

                                <th>STATUS EMAIL</th>

                                <th>AKSI</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($scheduleRows as $index => $schedule)

                                @php

                                    $application = $applicationLookup->get(
                                        $schedule->application_id ?? null
                                    );

                                    $applicantName =
                                        $schedule->applicant_full_name
                                        ?? $application?->full_name
                                        ?? 'Pelamar tidak ditemukan';

                                    $applicantEmail =
                                        $schedule->applicant_email
                                        ?? $application?->email
                                        ?? '-';

                                    $applicantPosition =
                                        $schedule->applicant_position
                                        ?? $application?->position
                                        ?? '-';

                                    $applicantType =
                                        $schedule->applicant_job_type
                                        ?? $application?->job_type
                                        ?? '-';

                                    $stageColumn = $schedule->selection_stage
                                        ?? 'Wawancara';

                                    $rawStatus = strtolower(
                                        trim((string) ($schedule->status ?? 'scheduled'))
                                    );

                                    if (in_array($rawStatus, ['completed', 'selesai'])) {
                                        $statusLabel = 'Selesai';
                                        $statusClass = 'status-success';
                                        $normalizedStatus = 'completed';
                                    } elseif (in_array($rawStatus, ['cancelled', 'canceled', 'dibatalkan'])) {
                                        $statusLabel = 'Dibatalkan';
                                        $statusClass = 'status-danger';
                                        $normalizedStatus = 'cancelled';
                                    } else {
                                        $statusLabel = 'Terjadwal';
                                        $statusClass = 'status-info';
                                        $normalizedStatus = 'scheduled';
                                    }

                                    $scheduledAtValue = '';

                                    $scheduledDateLabel = '-';

                                    try {

                                        $parsedDate = \Illuminate\Support\Carbon::parse(
                                            $schedule->scheduled_at
                                        );

                                        $scheduledAtValue = $parsedDate->format(
                                            'Y-m-d\TH:i'
                                        );

                                        $scheduledDateLabel = $parsedDate
                                            ->locale('id')
                                            ->translatedFormat('d F Y, H:i') . ' WIB';

                                    } catch (\Throwable $e) {

                                        $scheduledAtValue = '';

                                    }

                                    $notificationSentAt =
                                        $schedule->notification_sent_at ?? null;

                                    $notificationError =
                                        $schedule->notification_error ?? null;

                                    if ($notificationSentAt) {

                                        $emailLabel = 'Email Terkirim';
                                        $emailClass = 'status-success';

                                    } elseif ($notificationError) {

                                        $emailLabel = 'Gagal Terkirim';
                                        $emailClass = 'status-danger';

                                    } else {

                                        $emailLabel = 'Belum Terkirim';
                                        $emailClass = 'status-warning';

                                    }

                                @endphp

                                <tr
                                    class="schedule-row"
                                    data-status="{{ $normalizedStatus }}"
                                >

                                    <td>
                                        {{ ($scheduleRows->firstItem() ?? 1) + $index }}
                                    </td>

                                    <td>

                                        <div class="applicant-name">
                                            {{ $applicantName }}
                                        </div>

                                        <div class="sub-text">
                                            {{ $applicantEmail }}
                                        </div>

                                        <div class="sub-text">
                                            {{ $applicantPosition }}
                                        </div>

                                    </td>

                                    <td>
                                        {{ $stageColumn }}
                                    </td>

                                    <td>
                                        {{ $scheduledDateLabel }}
                                    </td>

                                    <td>
                                        {{ $schedule->location ?? '-' }}
                                    </td>

                                    <td>

                                        <span class="status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="status {{ $emailClass }}">
                                            {{ $emailLabel }}
                                        </span>

                                        @if($notificationSentAt)

                                            <div class="sub-text">
                                                {{ \Illuminate\Support\Carbon::parse($notificationSentAt)->format('d/m/Y H:i') }}
                                            </div>

                                        @elseif($notificationError)

                                            <div class="sub-text">
                                                Periksa SMTP
                                            </div>

                                        @endif

                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            {{-- EDIT --}}

                                            <button
                                                type="button"
                                                class="button button-small button-orange edit-schedule-button"

                                                data-id="{{ $schedule->id }}"

                                                data-application-id="{{ $schedule->application_id }}"

                                                data-applicant-name="{{ $applicantName }}"

                                                data-applicant-email="{{ $applicantEmail }}"

                                                data-stage="{{ $stageColumn }}"

                                                data-scheduled-at="{{ $scheduledAtValue }}"

                                                data-location="{{ $schedule->location ?? '' }}"

                                                data-notes="{{ $schedule->notes ?? '' }}"

                                                data-status="{{ $normalizedStatus }}"
                                            >
                                                Edit
                                            </button>

                                            {{-- HAPUS --}}

                                            <form
                                                action="{{ route('hrd.selection.schedule.destroy', $schedule->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus jadwal ini? Email pembatalan akan dikirim kepada pelamar jika SMTP tersedia.')"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="button button-small button-danger"
                                                >
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty-state">

                                            <strong>
                                                Belum Ada Jadwal Seleksi
                                            </strong>

                                            <p>
                                                Silakan tambahkan jadwal seleksi
                                                menggunakan formulir di atas.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}

                @if(method_exists($scheduleRows, 'hasPages') && $scheduleRows->hasPages())

                    <div class="pagination-wrapper">
                        {{ $scheduleRows->links() }}
                    </div>

                @endif

                <div class="note">

                    <strong>Informasi:</strong>

                    Jadwal yang dibuat akan disimpan pada database.
                    Undangan dikirim ke alamat email yang tersimpan
                    pada data pendaftaran pelamar.

                    Jika pengiriman gagal, periksa konfigurasi SMTP
                    pada file .env.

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

                    Modul Jadwal Seleksi

                    <br>

                    Sistem Informasi Rekrutmen

                </div>

            </footer>

        </div>

    </main>

</div>


{{-- =====================================================
     MODAL EDIT JADWAL
===================================================== --}}

<div
    class="modal"
    id="editScheduleModal"
    aria-hidden="true"
>

    <div class="modal-content">

        <div class="modal-header">

            <div class="modal-title">
                Ubah Jadwal Seleksi
            </div>

            <button
                type="button"
                class="modal-close"
                id="closeEditModal"
                aria-label="Tutup"
            >
                ×
            </button>

        </div>

        <div class="modal-body">

            <form
                id="editScheduleForm"
                method="POST"
            >

                @csrf

                @method('PUT')

                <div class="form-grid">

                    {{-- PELAMAR --}}

                    <div class="form-group full">

                        <label class="form-label">
                            Pelamar
                        </label>

                        <input
                            type="text"
                            id="editApplicantDisplay"
                            class="form-control"
                            readonly
                        >

                        <input
                            type="hidden"
                            name="application_id"
                            id="editApplicationId"
                        >

                        <div class="form-hint">
                            Jadwal tetap terhubung dengan pelamar yang dipilih sebelumnya.
                        </div>

                    </div>

                    {{-- TAHAPAN --}}

                    <div class="form-group">

                        <label class="form-label">
                            Tahapan Seleksi
                        </label>
                        
                    <select
                        name="selection_stage"
                        id="editSelectionStage"
                        class="form-control"
                        required
                    >
                        <option value="Wawancara">
                            Wawancara
                        </option>

                        <option value="Tes Kompetensi">
                            Tes Kompetensi
                        </option>
                    </select>

                    </div>

                    {{-- TANGGAL --}}

                    <div class="form-group">

                        <label class="form-label">
                            Tanggal dan Waktu
                        </label>

                        <input
                            type="datetime-local"
                            name="scheduled_at"
                            id="editScheduledAt"
                            class="form-control"
                            required
                        >

                    </div>

                    {{-- LOKASI --}}

                    <div class="form-group full">

                        <label class="form-label">
                            Lokasi atau Link Seleksi
                        </label>

                        <input
                            type="text"
                            name="location"
                            id="editLocation"
                            class="form-control"
                            maxlength="255"
                        >

                    </div>

                    {{-- CATATAN --}}

                    <div class="form-group full">

                        <label class="form-label">
                            Catatan HRD
                        </label>

                        <textarea
                            name="notes"
                            id="editNotes"
                            class="form-control"
                        ></textarea>

                    </div>

                    {{-- STATUS --}}

                    <div class="form-group full">

                        <label class="form-label">
                            Status Jadwal
                        </label>

                        <select
                            name="status"
                            id="editScheduleStatus"
                            class="form-control"
                        >

                            <option value="scheduled">
                                Terjadwal
                            </option>

                            <option value="completed">
                                Selesai
                            </option>

                            <option value="cancelled">
                                Dibatalkan
                            </option>

                        </select>

                        <div class="form-hint">
                            Jika status diubah menjadi Dibatalkan,
                            sistem akan mencoba mengirim email pembatalan.
                        </div>

                    </div>

                </div>

                <div class="form-actions">

                    <button
                        type="button"
                        class="button"
                        id="cancelEditModal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="button button-orange"
                    >
                        Simpan Perubahan dan Kirim Email
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- =====================================================
     JAVASCRIPT
===================================================== --}}

<script>
(function () {

    'use strict';

    // =================================================
    // SIDEBAR BURGER MENU
    // =================================================

    const shell = document.getElementById('appShell');

    const sidebar = document.getElementById('hrdSidebar');

    const toggle = document.getElementById('mobileToggle');

    const overlay = document.getElementById('sidebarOverlay');

    const mobileQuery = window.matchMedia('(max-width: 760px)');

    function updateSidebarAccessibility() {

        if (!toggle) return;

        const expanded = mobileQuery.matches
            ? shell.classList.contains('sidebar-open')
            : !shell.classList.contains('sidebar-collapsed');

        toggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );

    }

    function closeMobileSidebar() {

        shell.classList.remove('sidebar-open');

        updateSidebarAccessibility();

    }

    toggle?.addEventListener('click', function () {

        if (mobileQuery.matches) {

            shell.classList.toggle('sidebar-open');

        } else {

            shell.classList.toggle('sidebar-collapsed');

        }

        updateSidebarAccessibility();

    });

    overlay?.addEventListener(
        'click',
        closeMobileSidebar
    );

    sidebar?.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobileQuery.matches) {
                closeMobileSidebar();
            }

        });

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            mobileQuery.matches
        ) {

            closeMobileSidebar();

        }

    });

    mobileQuery.addEventListener('change', function () {

        shell.classList.remove(
            'sidebar-open',
            'sidebar-collapsed'
        );

        updateSidebarAccessibility();

    });

    updateSidebarAccessibility();


    // =================================================
    // MODAL EDIT JADWAL
    // =================================================

    const editModal = document.getElementById(
        'editScheduleModal'
    );

    const editForm = document.getElementById(
        'editScheduleForm'
    );

    const closeEditModal = document.getElementById(
        'closeEditModal'
    );

    const cancelEditModal = document.getElementById(
        'cancelEditModal'
    );

    function openEditModal() {

        editModal.classList.add('show');

        editModal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';

    }

    function closeModal() {

        editModal.classList.remove('show');

        editModal.setAttribute('aria-hidden', 'true');

        document.body.style.overflow = '';

    }

    closeEditModal?.addEventListener(
        'click',
        closeModal
    );

    cancelEditModal?.addEventListener(
        'click',
        closeModal
    );

    editModal?.addEventListener('click', function (event) {

        if (event.target === editModal) {
            closeModal();
        }

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            editModal.classList.contains('show')
        ) {

            closeModal();

        }

    });


    // =================================================
    // ISI FORM EDIT
    // =================================================

    const updateBaseUrl = @json(url('/hrd/selection/schedule'));

    document.querySelectorAll('.edit-schedule-button').forEach(
        function (button) {

            button.addEventListener('click', function () {

                const id = button.dataset.id;

                editForm.action = updateBaseUrl + '/' + id;

                document.getElementById(
                    'editApplicationId'
                ).value = button.dataset.applicationId || '';

                document.getElementById(
                    'editApplicantDisplay'
                ).value =
                    (button.dataset.applicantName || '-') +
                    ' | ' +
                    (button.dataset.applicantEmail || '-');

                document.getElementById(
                    'editSelectionStage'
                ).value = button.dataset.stage || 'Wawancara';

                document.getElementById(
                    'editScheduledAt'
                ).value = button.dataset.scheduledAt || '';

                document.getElementById(
                    'editLocation'
                ).value = button.dataset.location || '';

                document.getElementById(
                    'editNotes'
                ).value = button.dataset.notes || '';

                document.getElementById(
                    'editScheduleStatus'
                ).value = button.dataset.status || 'scheduled';

                openEditModal();

            });

        }
    );


    // =================================================
    // PENCARIAN JADWAL
    // =================================================

    const searchInput = document.getElementById(
        'scheduleSearch'
    );

    const statusFilter = document.getElementById(
        'scheduleStatusFilter'
    );

    function filterSchedules() {

        const keyword = (
            searchInput?.value || ''
        ).toLowerCase().trim();

        const selectedStatus = (
            statusFilter?.value || ''
        ).toLowerCase();

        document.querySelectorAll('.schedule-row').forEach(
            function (row) {

                const rowText = row.innerText.toLowerCase();

                const rowStatus = (
                    row.dataset.status || ''
                ).toLowerCase();

                const matchesKeyword =
                    rowText.includes(keyword);

                const matchesStatus =
                    !selectedStatus ||
                    rowStatus === selectedStatus;

                row.style.display =
                    matchesKeyword && matchesStatus
                        ? ''
                        : 'none';

            }
        );

    }

    searchInput?.addEventListener(
        'input',
        filterSchedules
    );

    statusFilter?.addEventListener(
        'change',
        filterSchedules
    );

})();
</script>

</body>
</html>