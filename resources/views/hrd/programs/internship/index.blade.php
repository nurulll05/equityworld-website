
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - PENGELOLAAN PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $user->name ?? 'HRD';

    $avatar = strtoupper(substr($displayName, 0, 1));

    $programs = $programs ?? collect();

    $totalPrograms = (int) ($totalPrograms ?? 0);
    $publishedPrograms = (int) ($publishedPrograms ?? 0);
    $draftPrograms = (int) ($draftPrograms ?? 0);
    $closedPrograms = (int) ($closedPrograms ?? 0);
    $archivedPrograms = (int) ($archivedPrograms ?? 0);

    /*
    |--------------------------------------------------------------------------
    | HELPER TANGGAL
    |--------------------------------------------------------------------------
    */

    $formatDate = function ($value) {
        if (empty($value)) {
            return '-';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)
                ->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $firstItem = method_exists($programs, 'firstItem')
        ? ($programs->firstItem() ?? 0)
        : ($programs->count() > 0 ? 1 : 0);

    $lastItem = method_exists($programs, 'lastItem')
        ? ($programs->lastItem() ?? 0)
        : $programs->count();

    $programTotal = method_exists($programs, 'total')
        ? $programs->total()
        : $programs->count();

    $hasPagination = method_exists($programs, 'hasPages')
        && $programs->hasPages();

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    $statusLabels = [
        'draft' => 'Draft',
        'published' => 'Published',
        'closed' => 'Closed',
        'archived' => 'Archived',
    ];

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Program Magang | Equityworld Futures</title>

    <style>

        /* =====================================================
           1. GLOBAL
        ====================================================== */

        :root {
            --navy: #102b50;
            --navy-dark: #0b203c;
            --navy-light: #183b68;

            --orange: #f7941d;
            --orange-dark: #e7830b;

            --bg: #f5f7fb;
            --white: #ffffff;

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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
            min-height: 100vh;
            overflow-x: hidden;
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


        /* =====================================================
           2. APP LAYOUT
        ====================================================== */

        .app-shell {
            min-height: 100vh;
            width: 100%;
        }


        /* =====================================================
           3. SIDEBAR
        ====================================================== */

        .sidebar {
            width: 245px;
            min-width: 245px;

            height: 100vh;

            position: fixed;
            inset: 0 auto 0 0;

            z-index: 100;

            display: flex;
            flex-direction: column;

            background: var(--navy-dark);
            color: #dce6f4;

            box-shadow: 4px 0 18px rgba(11,32,60,.08);
        }


        /* =====================================================
           4. BRAND
        ====================================================== */

        .brand {
            min-height: 82px;

            display: flex;
            align-items: center;

            gap: 11px;

            padding: 0 20px;

            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-logo {
            width: 46px;
            height: 46px;

            object-fit: contain;

            flex-shrink: 0;
        }

        .brand-name {
            color: white;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
        }

        .brand-sub {
            margin-top: 4px;
            color: #aabbd0;
            font-size: 9px;
        }


        /* =====================================================
           5. SIDEBAR MENU
        ====================================================== */

        .sidebar-content {
            flex: 1;

            padding: 19px 12px;

            overflow-y: auto;
            min-height: 0;
        }

        .menu-heading {
            padding: 16px 11px 9px;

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

            transition: .2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: var(--orange);
            color: white;
            font-weight: 800;

            box-shadow: 0 5px 15px rgba(247,148,29,.18);
        }

        .nav-icon {
            width: 19px;

            flex-shrink: 0;

            text-align: center;

            font-size: 15px;
        }

        .nav-badge {
            margin-left: auto;

            padding: 4px 7px;

            border-radius: 5px;

            background: rgba(247,148,29,.2);
            color: #ffc77d;

            font-size: 9px;
            font-weight: 700;
        }

        .nav-link.active .nav-badge {
            background: rgba(255,255,255,.2);
            color: white;
        }

        .nav-disabled {
            display: flex;
            align-items: center;

            gap: 11px;

            min-height: 42px;

            padding: 10px 12px;

            color: #71839d;

            font-size: 11px;

            opacity: .55;
            cursor: not-allowed;
        }


        /* =====================================================
           6. SIDEBAR PROFILE
        ====================================================== */

        .sidebar-footer {
            padding: 15px;

            border-top: 1px solid rgba(255,255,255,.09);

            flex-shrink: 0;
        }

        .sidebar-profile-dropdown {
            position: relative;
        }

        .sidebar-profile-trigger {
            display: flex;
            align-items: center;

            gap: 9px;

            width: 100%;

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
            width: 35px;
            height: 35px;

            display: grid;
            place-items: center;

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
            font-size: 11px;
            font-weight: 700;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            margin-top: 3px;
            color: #91a5bf;
            font-size: 9px;
        }

        .sidebar-profile-chevron {
            margin-left: auto;
            transition: transform .2s;
        }

        .sidebar-profile-dropdown[open] .sidebar-profile-chevron {
            transform: rotate(180deg);
        }

        .sidebar-profile-panel {
            position: absolute;

            bottom: calc(100% + 10px);

            left: 0;
            right: 0;

            width: 100%;

            padding: 12px;

            border: 1px solid var(--border);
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

        .logout-button:hover {
            background: #fee2e2;
        }


        /* =====================================================
           7. MAIN CONTENT
        ====================================================== */

        .main {
            min-height: 100vh;

            width: calc(100% - 245px);

            margin-left: 245px;
        }

        .page-content {
            width: 100%;
            max-width: 1600px;

            padding: 25px 29px 35px;

            margin: auto;
        }


        /* =====================================================
           8. TOPBAR
        ====================================================== */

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
        .topbar-actions,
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
            width: 35px;
            height: 35px;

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
            background: transparent;

            color: var(--navy);
            font-size: 23px;
        }


        /* =====================================================
           9. WELCOME
        ====================================================== */

        .welcome {
            min-height: 130px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 15px;

            padding: 26px 28px;
            margin-bottom: 23px;

            border-radius: 11px;

            background: linear-gradient(
                115deg,
                #102b50,
                #183c68
            );

            color: white;
        }

        .welcome-label {
            margin-bottom: 10px;

            color: #ffbd70;

            font-size: 10px;
            font-weight: 800;

            letter-spacing: 1px;
        }

        .welcome h1 {
            margin-bottom: 9px;
            font-size: 24px;
            line-height: 1.3;
        }

        .welcome p {
            max-width: 650px;

            color: #d0dced;

            font-size: 11px;
            line-height: 1.8;
        }

        .welcome-date {
            padding: 12px 16px;

            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;

            background: rgba(255,255,255,.1);

            font-size: 10px;
            white-space: nowrap;
        }


        /* =====================================================
           10. STATISTICS
        ====================================================== */

        .stats-grid {
            display: grid;

            grid-template-columns: repeat(4,minmax(0,1fr));

            gap: 14px;

            margin-bottom: 23px;
        }

        .stat-card {
            min-width: 0;

            padding: 18px;

            border: 1px solid var(--border);
            border-radius: 10px;

            background: white;

            box-shadow: 0 3px 12px rgba(16,43,80,.025);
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


        /* =====================================================
           11. CARD
        ====================================================== */

        .card {
            min-width: 0;

            padding: 19px;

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
            font-weight: 800;
        }


        /* =====================================================
           12. BUTTON
        ====================================================== */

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

            transition: .2s;
        }

        .button:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .button-orange {
            border-color: var(--orange);
            background: var(--orange);
            color: white;
        }

        .button-orange:hover {
            border-color: var(--orange-dark);
            background: var(--orange-dark);
            color: white;
        }

        .button-green {
            border-color: var(--green);
            background: var(--green);
            color: white;
        }

        .button-danger {
            border-color: var(--red);
            background: var(--red);
            color: white;
        }

        .button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }


        /* =====================================================
           13. FORM
        ====================================================== */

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
            min-height: 100px;
            resize: vertical;
        }

        label {
            display: block;

            margin-bottom: 7px;

            color: #344861;

            font-size: 10px;
            font-weight: 700;
        }

        .form-grid {
            display: grid;

            grid-template-columns: repeat(2,minmax(0,1fr));

            gap: 15px;
        }

        .form-full {
            grid-column: 1 / -1;
        }


        /* =====================================================
           14. FILTER
        ====================================================== */

        .filter-row {
            display: flex;
            flex-wrap: wrap;

            gap: 10px;

            margin-bottom: 18px;
        }

        .filter-row .form-control {
            flex: 1;
            min-width: 160px;
        }


        /* =====================================================
           15. TABLE
        ====================================================== */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .program-table {
            width: 100%;
            min-width: 1000px;

            border-collapse: collapse;
        }

        .program-table th {
            padding: 12px 10px;

            border-bottom: 1px solid var(--border);

            background: #f7f9fc;

            color: #8592a5;

            font-size: 9px;
            font-weight: 800;

            text-align: left;
            white-space: nowrap;
        }

        .program-table td {
            padding: 13px 10px;

            border-bottom: 1px solid #edf0f5;

            color: #53657b;

            font-size: 10px;

            vertical-align: middle;
        }

        .program-table tr:last-child td {
            border-bottom: 0;
        }

        .program-name {
            color: var(--navy);
            font-weight: 700;
        }

        .muted {
            display: block;

            margin-top: 4px;

            color: #9aa5b3;
            font-size: 9px;
        }

        .action-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .action-group form {
            margin: 0;
        }


        /* =====================================================
           16. STATUS
        ====================================================== */

        .status {
            display: inline-block;

            padding: 5px 9px;

            border-radius: 5px;

            font-size: 9px;
            font-weight: 700;

            white-space: nowrap;
        }

        .status.draft {
            background: #edf0f5;
            color: #748195;
        }

        .status.published {
            background: #e4f5eb;
            color: var(--green);
        }

        .status.closed {
            background: #fde9e9;
            color: var(--red);
        }

        .status.archived {
            background: #e8f0ff;
            color: var(--blue);
        }


        /* =====================================================
           17. EMPTY STATE
        ====================================================== */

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


        /* =====================================================
           18. MODAL
        ====================================================== */

        .modal-overlay {
            display: none;

            position: fixed;
            inset: 0;

            z-index: 9999;

            overflow-y: auto;

            padding: 20px 15px;

            background: rgba(11,32,60,.72);

            backdrop-filter: blur(3px);
        }

        .modal-card {
            width: 100%;
            max-width: 800px;

            padding: 25px;
            margin: 20px auto;

            border-radius: 12px;

            background: white;

            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }

        .modal-close {
            width: 35px;
            height: 35px;

            border: 1px solid var(--border);
            border-radius: 7px;

            background: white;
            color: var(--navy);
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;

            gap: 10px;

            margin-top: 23px;
        }

        .detail-grid {
            display: grid;

            grid-template-columns: repeat(2,minmax(0,1fr));

            gap: 12px;

            margin-top: 20px;
        }

        .detail-item {
            padding: 13px;

            border: 1px solid var(--border);
            border-radius: 8px;

            background: #f8f9fc;

            min-width: 0;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-item strong {
            display: block;

            margin-bottom: 7px;

            color: var(--navy);
            font-size: 10px;
        }

        .detail-item p {
            color: #64748b;

            font-size: 11px;
            line-height: 1.8;

            overflow-wrap: anywhere;
            white-space: pre-line;
        }


        /* =====================================================
           19. ALERT
        ====================================================== */

        .alert {
            padding: 12px 15px;

            margin-bottom: 15px;

            border-radius: 7px;

            font-size: 11px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e4f5eb;
            color: var(--green);
        }

        .alert-error {
            background: #fde9e9;
            color: var(--red);
        }


        /* =====================================================
           20. FOOTER
        ====================================================== */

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


        /* =====================================================
           21. MOBILE SIDEBAR
        ====================================================== */

        .sidebar-overlay {
            display: none;
        }


        /* =====================================================
           22. RESPONSIVE
        ====================================================== */

        @media(max-width:1100px) {

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

        }

        @media(max-width:760px) {

            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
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

                transition: .2s;
            }

            .app-shell.sidebar-open .sidebar-overlay {
                opacity: 1;
                visibility: visible;
            }

            .main {
                width: 100%;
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

            .welcome-date {
                display: none;
            }

            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .form-full,
            .detail-item.full {
                grid-column: auto;
            }

            .filter-row {
                flex-direction: column;
            }

            .filter-row .form-control {
                width: 100%;
            }

            .modal-card {
                padding: 17px;
                margin: 10px auto;
            }

            .footer {
                flex-direction: column;
            }

        }

        @media(max-width:420px) {

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 9px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-number {
                font-size: 23px;
            }

            .welcome h1 {
                font-size: 17px;
            }

        }

    </style>

</head>


<body>

<div class="app-shell" id="appShell">


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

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


        {{-- NAVIGASI --}}

        <nav class="sidebar-content" aria-label="Navigasi HRD">


            {{-- MENU UTAMA --}}

            <div class="menu-heading">
                MENU UTAMA
            </div>

            <a
                href="{{ route('hrd.dashboard') }}"
                class="nav-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}"
            >

                <span class="nav-icon">⌂</span>

                <span>Dashboard</span>

            </a>


            {{-- MANAJEMEN PROGRAM --}}

            <div class="menu-heading">
                MANAJEMEN PROGRAM
            </div>

            <a
                href="{{ route('hrd.programs.internship.index') }}"
                class="nav-link {{ request()->routeIs('hrd.programs.internship.*') ? 'active' : '' }}"
                aria-current="page"
            >

                <span class="nav-icon">▤</span>

                <span>Program Magang</span>

            </a>

            <a
                href="{{ route('hrd.programs.vacancies.index') }}"
                class="nav-link {{ request()->routeIs('hrd.programs.vacancies.*') ? 'active' : '' }}"
            >

                <span class="nav-icon">▣</span>

                <span>Lowongan Pekerjaan</span>

            </a>


            {{-- DATA PENDAFTARAN --}}

            <div class="menu-heading">
                DATA PENDAFTARAN
            </div>

            <a
                href="{{ route('hrd.applicants.internship.index') }}"
                class="nav-link {{ request()->routeIs('hrd.applicants.internship.*') ? 'active' : '' }}"
            >

                <span class="nav-icon">♙</span>

                <span>Pendaftar Magang</span>

            </a>

            <a
                href="{{ route('hrd.applicants.staff.index') }}"
                class="nav-link {{ request()->routeIs('hrd.applicants.staff.*') ? 'active' : '' }}"
            >

                <span class="nav-icon">♧</span>

                <span>Pelamar Kerja</span>

            </a>


            
{{-- =====================================================
     PROSES SELEKSI
====================================================== --}}

<div class="menu-heading">
    PROSES SELEKSI
</div>

<a
    href="{{ route('hrd.selection.schedule') }}"
    class="nav-link {{ request()->routeIs('hrd.selection.schedule') ? 'active' : '' }}"
>
    <span class="nav-icon">▦</span>
    <span>Jadwal Seleksi</span>
</a>

<a
    href="{{ route('hrd.selection.results') }}"
    class="nav-link {{ request()->routeIs('hrd.selection.results') ? 'active' : '' }}"
>
    <span class="nav-icon">✓</span>
    <span>Hasil Seleksi</span>
</a>


{{-- =====================================================
     PELAPORAN
====================================================== --}}

<div class="menu-heading">
    PELAPORAN
</div>

<a
    href="{{ route('hrd.reports.index') }}"
    class="nav-link {{ request()->routeIs('hrd.reports.*') ? 'active' : '' }}"
>
    <span class="nav-icon">▥</span>
    <span>Laporan Data Pelamar</span>
</a>

        {{-- PROFIL --}}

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


    {{-- OVERLAY MOBILE --}}

    <div
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="main">


        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-toggle"
                    id="mobileToggle"
                    aria-label="Buka navigasi"
                    aria-controls="hrdSidebar"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div class="breadcrumb">

                    Portal HRD &nbsp;/&nbsp;

                    <strong>Program Magang</strong>

                </div>

            </div>


            <div class="topbar-actions">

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

            </div>

        </header>


        {{-- PAGE CONTENT --}}

        <div class="page-content">


            {{-- NOTIFIKASI --}}

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-error">
                    {{ session('error') }}
                </div>

            @endif


            @if($errors->any())

                <div class="alert alert-error">

                    <strong>Periksa kembali data program:</strong>

                    <ul style="margin:8px 0 0 18px">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- WELCOME --}}

            <section class="welcome">

                <div>

                    <div class="welcome-label">
                        INTERNSHIP PROGRAM MANAGEMENT
                    </div>

                    <h1>
                        Pengelolaan Program Magang
                    </h1>

                    <p>
                        Kelola informasi program magang, persyaratan,
                        periode pendaftaran, kuota peserta,
                        serta status publikasi program.
                    </p>

                </div>

                <div class="welcome-date">
                    📅 {{ now()->translatedFormat('d F Y') }}
                </div>

            </section>


            {{-- =================================================
                 STATISTIK PROGRAM
            ================================================== --}}

            <section class="stats-grid">


                <article class="stat-card">

                    <div class="stat-label">
                        Total Program
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalPrograms, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Seluruh program tersimpan.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">
                        Published
                    </div>

                    <div class="stat-number">
                        {{ number_format($publishedPrograms, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Program yang diterbitkan.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">
                        Draft
                    </div>

                    <div class="stat-number">
                        {{ number_format($draftPrograms, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Program yang belum diterbitkan.
                    </div>

                </article>


                <article class="stat-card">

                    <div class="stat-label">
                        Closed / Archived
                    </div>

                    <div class="stat-number">
                        {{ number_format(
                            $closedPrograms + $archivedPrograms,
                            0,
                            ',',
                            '.'
                        ) }}
                    </div>

                    <div class="stat-description">
                        Program yang ditutup atau diarsipkan.
                    </div>

                </article>


            </section>


            {{-- =================================================
                 DAFTAR PROGRAM MAGANG
            ================================================== --}}

            <section class="card">


                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Daftar Program Magang
                        </div>

                        <div class="card-description">
                            Kelola seluruh program magang perusahaan.
                        </div>

                    </div>


                    <button
                        type="button"
                        class="button button-orange"
                        onclick="openCreateProgram()"
                    >
                        + Tambah Program
                    </button>

                </div>


                {{-- FILTER --}}

                <form
                    method="GET"
                    action="{{ route('hrd.programs.internship.index') }}"
                    class="filter-row"
                >

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau deskripsi program..."
                    >


                    <select
                        name="status"
                        class="form-control"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="draft"
                            {{ request('status') === 'draft' ? 'selected' : '' }}
                        >
                            Draft
                        </option>

                        <option
                            value="published"
                            {{ request('status') === 'published' ? 'selected' : '' }}
                        >
                            Published
                        </option>

                        <option
                            value="closed"
                            {{ request('status') === 'closed' ? 'selected' : '' }}
                        >
                            Closed
                        </option>

                        <option
                            value="archived"
                            {{ request('status') === 'archived' ? 'selected' : '' }}
                        >
                            Archived
                        </option>

                    </select>


                    <button
                        type="submit"
                        class="button button-orange"
                    >
                        Cari
                    </button>


                    <a
                        href="{{ route('hrd.programs.internship.index') }}"
                        class="button"
                    >
                        Reset
                    </a>

                </form>


                {{-- TABEL PROGRAM --}}

                <div class="table-wrap">

                    <table class="program-table">

                        <thead>

                            <tr>

                                <th>NO.</th>

                                <th>NAMA PROGRAM</th>

                                <th>PENDAFTARAN</th>

                                <th>PERIODE MAGANG</th>

                                <th>KUOTA</th>

                                <th>STATUS</th>

                                <th>AKSI</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($programs as $index => $program)

                                @php

                                    $status = strtolower(
                                        (string) data_get(
                                            $program,
                                            'status',
                                            'draft'
                                        )
                                    );

                                    $statusClass = in_array(
                                        $status,
                                        ['draft', 'published', 'closed', 'archived'],
                                        true
                                    ) ? $status : 'draft';

                                    $statusLabel = $statusLabels[$status]
                                        ?? ucfirst($status);

                                @endphp


                                <tr>


                                    {{-- NOMOR --}}

                                    <td>
                                        {{ $firstItem + $index }}
                                    </td>


                                    {{-- NAMA PROGRAM --}}

                                    <td>

                                        <div class="program-name">
                                            {{ data_get($program, 'name', '-') }}
                                        </div>

                                        <span class="muted">

                                            {{ \Illuminate\Support\Str::limit(
                                                data_get($program, 'description', ''),
                                                65
                                            ) }}

                                        </span>

                                    </td>


                                    {{-- PENDAFTARAN --}}

                                    <td>

                                        {{ $formatDate(
                                            data_get($program, 'registration_start')
                                        ) }}

                                        <span class="muted">

                                            s.d.

                                            {{ $formatDate(
                                                data_get($program, 'registration_end')
                                            ) }}

                                        </span>

                                    </td>


                                    {{-- PERIODE MAGANG --}}

                                    <td>

                                        {{ $formatDate(
                                            data_get($program, 'internship_start')
                                        ) }}

                                        <span class="muted">

                                            s.d.

                                            {{ $formatDate(
                                                data_get($program, 'internship_end')
                                            ) }}

                                        </span>

                                    </td>


                                    {{-- KUOTA --}}

                                    <td>

                                        {{ number_format(
                                            (int) data_get($program, 'quota', 0),
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        <span class="status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </td>


                                    {{-- AKSI --}}

                                    <td>

                                        <div class="action-group">


                                            {{-- DETAIL --}}

                                            <button
                                                type="button"
                                                class="button"
                                                onclick="showProgram({{ (int) data_get($program, 'id') }})"
                                            >
                                                Detail
                                            </button>


                                            {{-- EDIT --}}

                                            @if($status !== 'archived')

                                                <button
                                                    type="button"
                                                    class="button button-orange"
                                                    onclick="editProgram({{ (int) data_get($program, 'id') }})"
                                                >
                                                    Edit
                                                </button>

                                            @endif


                                            {{-- DRAFT MENJADI PUBLISHED --}}

                                            @if($status === 'draft')

                                                <form
                                                    method="POST"
                                                    action="{{ route(
                                                        'hrd.programs.internship.status',
                                                        data_get($program, 'id')
                                                    ) }}"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="published"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="button button-green"
                                                        onclick="return confirm('Terbitkan program ini?')"
                                                    >
                                                        Terbitkan
                                                    </button>

                                                </form>


                                            {{-- PUBLISHED MENJADI CLOSED --}}

                                            @elseif($status === 'published')

                                                <form
                                                    method="POST"
                                                    action="{{ route(
                                                        'hrd.programs.internship.status',
                                                        data_get($program, 'id')
                                                    ) }}"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="closed"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="button button-danger"
                                                        onclick="return confirm('Tutup program ini?')"
                                                    >
                                                        Tutup
                                                    </button>

                                                </form>


                                            {{-- CLOSED MENJADI ARCHIVED --}}

                                            @elseif($status === 'closed')

                                                <form
                                                    method="POST"
                                                    action="{{ route(
                                                        'hrd.programs.internship.status',
                                                        data_get($program, 'id')
                                                    ) }}"
                                                >

                                                    @csrf

                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="archived"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="button"
                                                        onclick="return confirm('Arsipkan program ini?')"
                                                    >
                                                        Arsip
                                                    </button>

                                                </form>

                                            @endif

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="7">

                                        <div class="empty-state">

                                            <strong>
                                                Belum Ada Program Magang
                                            </strong>

                                            <p>
                                                Tambahkan program magang
                                                melalui tombol Tambah Program.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- INFORMASI PAGINATION --}}

                <div class="muted" style="margin-top:15px">

                    Menampilkan

                    {{ $firstItem }}

                    sampai

                    {{ $lastItem }}

                    dari

                    {{ $programTotal }}

                    program.

                </div>


                {{-- PAGINATION --}}

                @if($hasPagination)

                    <div style="margin-top:18px">

                        {{ $programs->withQueryString()->links() }}

                    </div>

                @endif


            </section>


            {{-- FOOTER --}}

            <footer class="footer">

                <div>

                    <strong>
                        PT. Equityworld Futures
                    </strong>

                    <br>

                    Human Resource & Recruitment Management

                </div>

                <div>

                    Modul Program Magang

                    <br>

                    Sistem Informasi Rekrutmen

                </div>

            </footer>


        </div>

    </main>

</div>


{{-- =====================================================
     MODAL TAMBAH / EDIT PROGRAM
====================================================== --}}

<div
    class="modal-overlay"
    id="programFormModal"
    @if($errors->any())
        style="display:block"
    @endif
>

    <div class="modal-card">


        <div class="card-header">

            <div>

                <div
                    class="card-title"
                    id="programFormTitle"
                >
                    Tambah Program Magang
                </div>

                <div class="card-description">
                    Lengkapi informasi program magang.
                </div>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeProgramForm()"
                aria-label="Tutup modal"
            >
                ✕
            </button>

        </div>


        <form
            id="programForm"
            method="POST"
            action="{{ route('hrd.programs.internship.store') }}"
        >

            @csrf


            {{-- METHOD EDIT --}}

            <input
                type="hidden"
                name="_method"
                id="programMethod"
                value="PUT"
                disabled
            >


            <div class="form-grid">


                {{-- NAMA PROGRAM --}}

                <div class="form-full">

                    <label for="program_name">
                        Nama Program *
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="program_name"
                        class="form-control"
                        maxlength="150"
                        value="{{ old('name') }}"
                        required
                    >

                </div>


                {{-- DESKRIPSI --}}

                <div class="form-full">

                    <label for="program_description">
                        Deskripsi Program *
                    </label>

                    <textarea
                        name="description"
                        id="program_description"
                        class="form-control"
                        required
                    >{{ old('description') }}</textarea>

                </div>


                {{-- PERSYARATAN --}}

                <div class="form-full">

                    <label for="program_requirements">
                        Persyaratan Peserta
                    </label>

                    <textarea
                        name="requirements"
                        id="program_requirements"
                        class="form-control"
                    >{{ old('requirements') }}</textarea>

                </div>


                {{-- PENDAFTARAN --}}

                <div>

                    <label for="program_registration_start">
                        Awal Pendaftaran
                    </label>

                    <input
                        type="date"
                        name="registration_start"
                        id="program_registration_start"
                        class="form-control"
                        value="{{ old('registration_start') }}"
                    >

                </div>


                <div>

                    <label for="program_registration_end">
                        Akhir Pendaftaran
                    </label>

                    <input
                        type="date"
                        name="registration_end"
                        id="program_registration_end"
                        class="form-control"
                        value="{{ old('registration_end') }}"
                    >

                </div>


                {{-- PERIODE MAGANG --}}

                <div>

                    <label for="program_internship_start">
                        Awal Pelaksanaan
                    </label>

                    <input
                        type="date"
                        name="internship_start"
                        id="program_internship_start"
                        class="form-control"
                        value="{{ old('internship_start') }}"
                    >

                </div>


                <div>

                    <label for="program_internship_end">
                        Akhir Pelaksanaan
                    </label>

                    <input
                        type="date"
                        name="internship_end"
                        id="program_internship_end"
                        class="form-control"
                        value="{{ old('internship_end') }}"
                    >

                </div>


                {{-- KUOTA --}}

                <div>

                    <label for="program_quota">
                        Kuota Peserta *
                    </label>

                    <input
                        type="number"
                        name="quota"
                        id="program_quota"
                        class="form-control"
                        min="0"
                        max="10000"
                        value="{{ old('quota', 0) }}"
                        required
                    >

                </div>


            </div>


            <div class="modal-actions">

                <button
                    type="button"
                    class="button"
                    onclick="closeProgramForm()"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    class="button button-orange"
                    id="programSubmitButton"
                >
                    Simpan Program
                </button>

            </div>

        </form>

    </div>

</div>


{{-- =====================================================
     MODAL DETAIL PROGRAM
====================================================== --}}

<div
    class="modal-overlay"
    id="programDetailModal"
>

    <div class="modal-card">


        <div class="card-header">

            <div>

                <div class="card-title">
                    Detail Program Magang
                </div>

                <div class="card-description">
                    Informasi lengkap program.
                </div>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeProgramDetail()"
                aria-label="Tutup detail"
            >
                ✕
            </button>

        </div>


        <div id="programDetailContent">

            Memuat informasi program...

        </div>

    </div>

</div>


{{-- =====================================================
     JAVASCRIPT
====================================================== --}}

<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | ELEMENT
    |--------------------------------------------------------------------------
    */

    function element(id) {

        return document.getElementById(id);

    }


    const shell = element('appShell');

    const sidebar = element('hrdSidebar');

    const overlay = element('sidebarOverlay');

    const mobileToggle = element('mobileToggle');


    /*
    |--------------------------------------------------------------------------
    | ROUTE DASAR PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    const baseUrl = @json(
        route('hrd.programs.internship.index')
    );


    /*
    |--------------------------------------------------------------------------
    | HELPER ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        return String(value ?? '-').replace(
            /[&<>"']/g,
            function (character) {

                return {

                    '&': '&amp;',

                    '<': '&lt;',

                    '>': '&gt;',

                    '"': '&quot;',

                    "'": '&#039;'

                }[character];

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | FORMAT TANGGAL
    |--------------------------------------------------------------------------
    */

    function formatDateInput(value) {

        if (!value) {
            return '';
        }

        return String(value).substring(0, 10);

    }


    /*
    |--------------------------------------------------------------------------
    | SIDEBAR MOBILE
    |--------------------------------------------------------------------------
    */

    function closeSidebar() {

        if (!shell) {
            return;
        }

        shell.classList.remove('sidebar-open');

        mobileToggle?.setAttribute(
            'aria-expanded',
            'false'
        );

        mobileToggle?.setAttribute(
            'aria-label',
            'Buka navigasi'
        );

    }


    function openSidebar() {

        if (!shell) {
            return;
        }

        shell.classList.add('sidebar-open');

        mobileToggle?.setAttribute(
            'aria-expanded',
            'true'
        );

        mobileToggle?.setAttribute(
            'aria-label',
            'Tutup navigasi'
        );

    }


    mobileToggle?.addEventListener('click', function () {

        if (shell.classList.contains('sidebar-open')) {

            closeSidebar();

        } else {

            openSidebar();

        }

    });


    overlay?.addEventListener('click', closeSidebar);


    sidebar?.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (window.innerWidth <= 760) {

                closeSidebar();

            }

        });

    });


    window.addEventListener('resize', function () {

        if (window.innerWidth > 760) {

            closeSidebar();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PROGRAM
    |--------------------------------------------------------------------------
    */

    window.openCreateProgram = function () {

        const form = element('programForm');

        form.reset();

        form.action = baseUrl;


        // Nonaktifkan method PUT untuk penyimpanan baru.

        const methodInput = element('programMethod');

        methodInput.disabled = true;

        methodInput.value = 'PUT';


        element('programFormTitle').textContent =
            'Tambah Program Magang';


        element('programSubmitButton').disabled = false;

        element('programSubmitButton').textContent =
            'Simpan Program';


        element('programFormModal').style.display = 'block';

        document.body.style.overflow = 'hidden';

    };


    /*
    |--------------------------------------------------------------------------
    | TUTUP FORM
    |--------------------------------------------------------------------------
    */

    window.closeProgramForm = function () {

        element('programFormModal').style.display = 'none';

        document.body.style.overflow = '';

    };


    /*
    |--------------------------------------------------------------------------
    | AMBIL DETAIL PROGRAM DARI SERVER
    |--------------------------------------------------------------------------
    */

    async function fetchProgram(id) {

        const response = await fetch(

            `${baseUrl}/${encodeURIComponent(id)}`,

            {

                method: 'GET',

                credentials: 'same-origin',

                headers: {

                    'Accept': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest'

                }

            }

        );


        if (!response.ok) {

            throw new Error(
                'Gagal mengambil data program. Silakan coba kembali.'
            );

        }


        const result = await response.json();


        if (!result.success || !result.data) {

            throw new Error(
                'Data program tidak ditemukan.'
            );

        }


        return result.data;

    }


    /*
    |--------------------------------------------------------------------------
    | EDIT PROGRAM
    |--------------------------------------------------------------------------
    */

    window.editProgram = async function (id) {

        const button = element('programSubmitButton');

        try {

            const program = await fetchProgram(id);

            const form = element('programForm');

            form.reset();


            // Arahkan ke route update.

            form.action =
                `${baseUrl}/${encodeURIComponent(id)}`;


            // Aktifkan method PUT.

            const methodInput = element('programMethod');

            methodInput.disabled = false;

            methodInput.value = 'PUT';


            // PEMETAAN INPUT DAN DATA SERVER.

            const fields = {

                name: 'program_name',

                description: 'program_description',

                requirements: 'program_requirements',

                registration_start: 'program_registration_start',

                registration_end: 'program_registration_end',

                internship_start: 'program_internship_start',

                internship_end: 'program_internship_end',

                quota: 'program_quota'

            };


            Object.entries(fields).forEach(function ([key, fieldId]) {

                const input = element(fieldId);

                if (!input) {
                    return;
                }

                let value = program[key] ?? '';

                if (input.type === 'date') {

                    value = formatDateInput(value);

                }

                input.value = value;

            });


            element('programFormTitle').textContent =
                'Edit Program Magang';


            button.disabled = false;

            button.textContent =
                'Simpan Perubahan';


            element('programFormModal').style.display = 'block';

            document.body.style.overflow = 'hidden';


        } catch (error) {

            alert(error.message);

        }

    };


    /*
    |--------------------------------------------------------------------------
    | DETAIL PROGRAM
    |--------------------------------------------------------------------------
    */

    window.showProgram = async function (id) {

        const modal = element('programDetailModal');

        const content = element('programDetailContent');


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';


        content.textContent =
            'Memuat informasi program...';


        try {

            const program = await fetchProgram(id);


            const fields = [

                ['Nama Program', program.name],

                ['Deskripsi', program.description],

                ['Persyaratan', program.requirements],

                [
                    'Awal Pendaftaran',
                    formatDateInput(program.registration_start)
                ],

                [
                    'Akhir Pendaftaran',
                    formatDateInput(program.registration_end)
                ],

                [
                    'Awal Pelaksanaan',
                    formatDateInput(program.internship_start)
                ],

                [
                    'Akhir Pelaksanaan',
                    formatDateInput(program.internship_end)
                ],

                ['Kuota Peserta', program.quota],

                ['Status', program.status],

                ['Dibuat Pada', program.created_at]

            ];


            let html = '<div class="detail-grid">';


            fields.forEach(function (field) {

                const full = [

                    'Deskripsi',

                    'Persyaratan'

                ].includes(field[0]);


                html += `

                    <div class="detail-item ${full ? 'full' : ''}">

                        <strong>
                            ${escapeHtml(field[0])}
                        </strong>

                        <p>
                            ${escapeHtml(field[1])}
                        </p>

                    </div>

                `;

            });


            html += '</div>';


            content.innerHTML = html;


        } catch (error) {

            content.textContent = error.message;

        }

    };


    /*
    |--------------------------------------------------------------------------
    | TUTUP DETAIL
    |--------------------------------------------------------------------------
    */

    window.closeProgramDetail = function () {

        element('programDetailModal').style.display = 'none';

        document.body.style.overflow = '';

    };


    /*
    |--------------------------------------------------------------------------
    | SUBMIT FORM
    |--------------------------------------------------------------------------
    */

    element('programForm')?.addEventListener(
        'submit',
        function () {

            const button = element('programSubmitButton');

            button.disabled = true;

            button.textContent = 'Menyimpan...';

        }
    );


    /*
    |--------------------------------------------------------------------------
    | OVERLAY MODAL
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        if (event.target === element('programFormModal')) {

            window.closeProgramForm();

        }

        if (event.target === element('programDetailModal')) {

            window.closeProgramDetail();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | TOMBOL ESCAPE
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            window.closeProgramForm();

            window.closeProgramDetail();

            closeSidebar();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | KONDISI VALIDASI
    |--------------------------------------------------------------------------
    */

    const hasValidationErrors = @json($errors->any());


    if (hasValidationErrors) {

        element('programFormModal').style.display = 'block';

        document.body.style.overflow = 'hidden';

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE
    |--------------------------------------------------------------------------
    */

    closeSidebar();

})();

</script>

</body>
</html>