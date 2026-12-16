@php
    $user = auth()->user();
    $displayName = $user?->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $reportSummary = $reportSummary ?? [
        'total' => 0,
        'staff' => 0,
        'internship' => 0,
        'passed' => 0,
        'rejected' => 0,
        'pending' => 0,
        'in_process' => 0,
        'other' => 0,
    ];

    $reportRows = $reportRows ?? collect();
    $chartMonths = collect($chartMonths ?? []);

    $reportFrom = $reportFrom ?? '';
    $reportTo = $reportTo ?? '';
    $reportType = $reportType ?? '';

    $chartMax = max(1, (int) ($chartMax ?? 1));

    $waitingTotal =
        ($reportSummary['pending'] ?? 0) +
        ($reportSummary['in_process'] ?? 0);

    $firstItem = method_exists($reportRows, 'firstItem')
        ? ($reportRows->firstItem() ?? 1)
        : 1;

    $menus = [
        'MENU UTAMA' => [
            ['hrd.dashboard', 'hrd.dashboard', '⌂', 'Dashboard'],
        ],
        'MANAJEMEN PROGRAM' => [
            ['hrd.programs.internship.index', 'hrd.programs.internship.*', '▤', 'Program Magang'],
            ['hrd.programs.vacancies.index', 'hrd.programs.vacancies.*', '▣', 'Lowongan Pekerjaan'],
        ],
        'DATA PENDAFTARAN' => [
            ['hrd.applicants.internship.index', 'hrd.applicants.internship.*', '♙', 'Pendaftar Magang'],
            ['hrd.applicants.staff.index', 'hrd.applicants.staff.*', '♧', 'Pelamar Kerja'],
        ],
        'PROSES SELEKSI' => [
            ['hrd.selection.schedule', 'hrd.selection.schedule*', '▦', 'Jadwal Seleksi'],
        ],
        'PELAPORAN' => [
            ['hrd.reports.index', 'hrd.reports.*', '▥', 'Laporan Data Pelamar'],
        ],
    ];

    $statistics = [
        [
            'label' => 'Total Pendaftar',
            'value' => $reportSummary['total'] ?? 0,
            'description' => 'Seluruh pendaftaran sesuai filter.',
            'color' => '#102b50',
        ],
        [
            'label' => 'Pendaftar Staff',
            'value' => $reportSummary['staff'] ?? 0,
            'description' => 'Pendaftaran posisi pekerjaan.',
            'color' => '#3975c6',
        ],
        [
            'label' => 'Pendaftar Magang',
            'value' => $reportSummary['internship'] ?? 0,
            'description' => 'Pendaftaran program magang.',
            'color' => '#7955be',
        ],
        [
            'label' => 'Pelamar Diterima',
            'value' => $reportSummary['passed'] ?? 0,
            'description' => 'Pelamar dengan status diterima.',
            'color' => '#16865b',
        ],
        [
            'label' => 'Pelamar Ditolak',
            'value' => $reportSummary['rejected'] ?? 0,
            'description' => 'Pelamar dengan status ditolak.',
            'color' => '#c84c4c',
        ],
        [
            'label' => 'Menunggu / Dalam Proses',
            'value' => $waitingTotal,
            'description' => 'Pelamar yang belum memperoleh keputusan.',
            'color' => '#e88918',
        ],
    ];

    $statusGroups = [
        'lolos' => [
            'lolos', 'lulus', 'diterima',
            'accepted', 'passed', 'qualified',
        ],
        'ditolak' => [
            'ditolak', 'rejected', 'gagal', 'failed',
        ],
        'pending' => [
            '', 'submitted', 'pending', 'menunggu',
            'baru', 'belum_ditinjau',
        ],
        'proses' => [
            'diproses', 'proses', 'review', 'screening',
            'administrasi', 'tes', 'interview', 'wawancara',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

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

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        [hidden] {
            display: none !important;
        }

        /* LAYOUT UTAMA */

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

        /* BRAND SIDEBAR */

        .brand {
            min-height: 82px;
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

        /* MENU SIDEBAR */

        .sidebar-content {
            flex: 1;
            padding: 19px 12px;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .sidebar-content::-webkit-scrollbar {
            display: none;
        }

        .menu-heading {
            padding: 16px 11px 9px;
            color: #8296b2;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 42px;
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
            font-size: 15px;
            flex-shrink: 0;
        }

        /* PROFIL SIDEBAR */

        .sidebar-footer {
            position: relative;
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

        .sidebar-profile-trigger::marker {
            content: "";
        }

        .avatar {
            width: 34px;
            height: 34px;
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
            overflow: hidden;
            color: white;
            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            margin-top: 3px;
            color: #aabbd0;
            font-size: 9px;
        }

        .sidebar-profile-panel {
            position: absolute;
            bottom: 75px;
            left: 15px;
            z-index: 110;
            width: 215px;
            padding: 12px;
            border-radius: 10px;
            background: white;
            color: var(--navy);
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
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
            background: #fff1f0;
            color: #c0392b;
            font-size: 11px;
            font-weight: 700;
        }

        .logout-button:hover {
            background: #ffe2e0;
        }

        .sidebar-overlay {
            display: none;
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

        /* WELCOME */

        .welcome {
            min-height: 130px;
            position: relative;
            overflow: hidden;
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
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .button:hover {
            background: #f5f7fb;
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

        /* FILTER */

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
            font-size: 11px;
            font-weight: 700;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 13px;
            align-items: end;
        }

        .filter-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            grid-column: 1 / -1;
        }

        /* STATISTIK */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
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
            font-size: 11px;
            font-weight: 600;
        }

        .stat-number {
            margin: 10px 0 7px;
            color: var(--navy);
            font-size: 27px;
            font-weight: 800;
        }

        .stat-description {
            color: #8793a5;
            font-size: 10px;
            line-height: 1.6;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .applicant-table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        .applicant-table th {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            background: #f7f9fc;
            color: #8592a5;
            font-size: 10px;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        .applicant-table td {
            padding: 13px 10px;
            border-bottom: 1px solid #edf0f5;
            color: #53657b;
            font-size: 11px;
            vertical-align: middle;
        }

        .applicant-table tbody tr:hover {
            background: #fafbfc;
        }

        .applicant-name {
            color: var(--navy);
            font-weight: 700;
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

        /* GRAFIK BULANAN */

        .monthly-chart {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .chart-row {
            display: grid;
            grid-template-columns: 110px 1fr 55px;
            align-items: center;
            gap: 12px;
        }

        .chart-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
        }

        .chart-track {
            height: 13px;
            overflow: hidden;
            border-radius: 20px;
            background: #edf1f7;
        }

        .chart-bar {
            height: 100%;
            min-width: 0;
            border-radius: 20px;
            background: linear-gradient(90deg, #102b50, #f7941d);
            transition: width .3s ease;
        }

        .chart-value {
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            text-align: right;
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
            font-size: 12px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* NOTIFIKASI */

        .note {
            padding: 12px 14px;
            margin-top: 15px;
            border-radius: 7px;
            background: #f4f7fc;
            color: #627895;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert {
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 7px;
            font-size: 11px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e5f6ee;
            color: #16865b;
        }

        .alert-danger {
            background: #fff1f0;
            color: #c0392b;
        }

        /* PAGINATION */

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 18px;
            overflow-x: auto;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            list-style: none;
        }

        .page-link {
            display: block;
            padding: 8px 11px;
            border: 1px solid var(--border);
            border-radius: 5px;
            background: white;
            color: var(--navy);
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }

        .page-item.disabled .page-link {
            color: #aab6c4;
        }

        /* EKSPOR */

        .export-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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
            font-size: 10px;
            line-height: 1.7;
        }

        .footer strong {
            color: var(--navy);
        }

        /* RESPONSIVE TABLET */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }

            .filter-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        /* RESPONSIVE MOBILE */

        @media (max-width: 760px) {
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
                font-size: 19px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
                gap: 10px;
            }

            .chart-row {
                grid-template-columns: 80px 1fr 40px;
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

        @media (max-width: 420px) {
            .stat-label {
                font-size: 10px;
            }

            .card {
                padding: 15px;
            }

            .breadcrumb {
                font-size: 10px;
            }

            .stat-number {
                font-size: 23px;
            }
        }

        /* PRINT */

        @media print {
            @page {
                size: A4 landscape;
                margin: 14mm;
            }

            html, body {
                background: white !important;
                color: #172b45 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .sidebar,
            .sidebar-overlay,
            .topbar,
            .mobile-toggle,
            .pagination-wrapper,
            #reportFilterSection,
            #detailFilterSection,
            #reportExportSection {
                display: none !important;
            }

            .main {
                width: 100% !important;
                margin: 0 !important;
            }

            .page-content {
                width: 100% !important;
                max-width: none !important;
                padding: 0 !important;
            }

            .card {
                box-shadow: none !important;
                break-inside: auto;
            }

            .applicant-table {
                min-width: 0 !important;
            }

            .applicant-table thead {
                display: table-header-group;
            }

            .applicant-table tr {
                break-inside: avoid;
            }

            .applicant-table th,
            .applicant-table td {
                padding: 6px 5px !important;
                font-size: 8px !important;
            }

            .note {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="app-shell" id="appShell">

    {{-- SIDEBAR --}}

    <aside class="sidebar" id="hrdSidebar">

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

        <nav class="sidebar-content">

            @foreach($menus as $heading => $items)

                <div class="menu-heading">
                    {{ $heading }}
                </div>

                @foreach($items as $item)

                    <a
                        href="{{ route($item[0]) }}"
                        class="nav-link {{ request()->routeIs($item[1]) ? 'active' : '' }}"
                        @if(request()->routeIs($item[1]))
                            aria-current="page"
                        @endif
                    >
                        <span class="nav-icon">
                            {{ $item[2] }}
                        </span>

                        <span>
                            {{ $item[3] }}
                        </span>
                    </a>

                @endforeach

            @endforeach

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

                        <button type="submit" class="logout-button">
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
        aria-hidden="true"
    ></div>

    {{-- MAIN CONTENT --}}

    <main class="main">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-toggle"
                    id="mobileToggle"
                    aria-controls="hrdSidebar"
                    aria-expanded="true"
                    aria-label="Buka atau tutup navigasi"
                >
                    ☰
                </button>

                <div class="breadcrumb">
                    Portal HRD &nbsp;/
                    <strong>Laporan Data Pelamar</strong>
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

                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="alert alert-danger" role="alert">

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif

            {{-- HEADER HALAMAN --}}

            <section class="welcome">

                <div class="welcome-label">
                    HRD RECRUITMENT REPORT
                </div>

                <h1>Laporan Rekrutmen</h1>

                <p>
                    Kelola laporan pendaftaran Staff dan Magang
                    berdasarkan periode, posisi, jenis pendaftaran,
                    dan status lamaran.
                </p>

            </section>

            {{-- FILTER LAPORAN --}}

            <section class="card" id="reportFilterSection">

                <div class="card-header">

                    <div>
                        <h2 class="card-title">
                            Filter Laporan Rekrutmen
                        </h2>

                        <div class="card-description">
                            Tentukan periode dan jenis pendaftaran.
                        </div>
                    </div>

                </div>

                <form
                    method="GET"
                    action="{{ route('hrd.reports.index') }}"
                    class="filter-grid"
                    id="reportFilterForm"
                >

                    <div>

                        <label for="fromDate">
                            Dari Tanggal
                        </label>

                        <input
                            type="date"
                            id="fromDate"
                            name="from"
                            value="{{ $reportFrom }}"
                            class="form-control"
                        >

                    </div>

                    <div>

                        <label for="toDate">
                            Sampai Tanggal
                        </label>

                        <input
                            type="date"
                            id="toDate"
                            name="to"
                            value="{{ $reportTo }}"
                            class="form-control"
                        >

                    </div>

                    <div>

                        <label for="jobType">
                            Jenis Pendaftaran
                        </label>

                        <select
                            id="jobType"
                            name="job_type"
                            class="form-control"
                        >

                            <option value="">
                                Semua Jenis
                            </option>

                            <option
                                value="staff"
                                {{ $reportType === 'staff' ? 'selected' : '' }}
                            >
                                Staff
                            </option>

                            <option
                                value="internship"
                                {{ $reportType === 'internship' ? 'selected' : '' }}
                            >
                                Magang
                            </option>

                        </select>

                    </div>

                    <div class="filter-actions">

                        <button
                            type="submit"
                            class="button button-orange"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('hrd.reports.index') }}"
                            class="button"
                        >
                            Reset
                        </a>

                    </div>

                </form>

            </section>

            {{-- STATISTIK PENDAFTARAN --}}

            <section class="stats-grid">

                @foreach($statistics as $stat)

                    <article class="stat-card">

                        <div class="stat-label">
                            {{ $stat['label'] }}
                        </div>

                        <div
                            class="stat-number"
                            style="color:{{ $stat['color'] }}"
                        >
                            {{ number_format($stat['value'], 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            {{ $stat['description'] }}
                        </div>

                    </article>

                @endforeach

            </section>

            {{-- GRAFIK PENDAFTARAN BULANAN --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <h2 class="card-title">
                            Grafik Pendaftaran Bulanan
                        </h2>

                        <div class="card-description">
                            Perbandingan jumlah pendaftar setiap bulan.
                        </div>

                    </div>

                </div>

                @if($chartMonths->isNotEmpty())

                    <div class="monthly-chart">

                        @foreach($chartMonths as $month)

                            @php
                                $total = (int) ($month['total'] ?? 0);

                                $barWidth = max(
                                    0,
                                    min(100, ($total / $chartMax) * 100)
                                );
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
                            Grafik akan muncul setelah data
                            pendaftaran tersedia.
                        </p>

                    </div>

                @endif

            </section>

            {{-- REKAPITULASI BULANAN --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <h2 class="card-title">
                            Rekapitulasi Pendaftaran Bulanan
                        </h2>

                        <div class="card-description">
                            Rekap jumlah pendaftar, penerimaan,
                            penolakan, Staff, dan Magang.
                        </div>

                    </div>

                </div>

                <div class="table-wrap">

                    <table
                        class="applicant-table"
                        id="reportTable"
                    >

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

                                <tr data-empty-row="true">

                                    <td colspan="6">

                                        <div class="empty-state">

                                            <strong>
                                                Belum Ada Rekap Bulanan
                                            </strong>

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
                    Rekapitulasi menggunakan data pada tabel
                    job_applications berdasarkan tanggal pendaftaran.
                </div>

            </section>

            {{-- DETAIL DATA PELAMAR --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <h2 class="card-title">
                            Detail Data Pendaftaran
                        </h2>

                        <div class="card-description">
                            Data pelamar sesuai periode dan
                            jenis pendaftaran yang dipilih.
                        </div>

                    </div>

                </div>

                {{-- PENCARIAN DAN FILTER STATUS --}}

                <div
                    class="filter-grid"
                    id="detailFilterSection"
                    style="margin-bottom:18px"
                >

                    <div>

                        <label for="positionSearch">
                            Cari Posisi atau Nama
                        </label>

                        <input
                            type="search"
                            id="positionSearch"
                            class="form-control"
                            placeholder="Cari nama atau posisi pelamar..."
                        >

                    </div>

                    <div>

                        <label for="detailStatusFilter">
                            Filter Status
                        </label>

                        <select
                            id="detailStatusFilter"
                            class="form-control"
                        >

                            <option value="">
                                Semua Status
                            </option>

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

                    <div>

                        <button
                            type="button"
                            class="button"
                            id="resetDetailFilter"
                        >
                            Reset Pencarian
                        </button>

                    </div>

                </div>

                {{-- TABEL DATA PELAMAR --}}

                <div class="table-wrap">

                    <table
                        class="applicant-table"
                        id="reportDetailTable"
                    >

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

                            @forelse($reportRows as $row)

                                @php
                                    $rawStatus = strtolower(
                                        trim((string) ($row->status ?? ''))
                                    );

                                    $statusKey = 'other';

                                    foreach ($statusGroups as $key => $values) {
                                        if (in_array($rawStatus, $values, true)) {
                                            $statusKey = $key;
                                            break;
                                        }
                                    }

                                    $statusClass = 'info';

                                    $statusLabel = $rawStatus !== ''
                                        ? ucwords(str_replace('_', ' ', $rawStatus))
                                        : 'Menunggu';

                                    if ($statusKey === 'lolos') {
                                        $statusClass = 'success';
                                        $statusLabel = 'Diterima';
                                    } elseif ($statusKey === 'ditolak') {
                                        $statusClass = 'danger';
                                        $statusLabel = 'Ditolak';
                                    } elseif ($statusKey === 'pending') {
                                        $statusClass = 'warning';
                                        $statusLabel = 'Menunggu';
                                    } elseif ($statusKey === 'proses') {
                                        $statusClass = 'info';
                                        $statusLabel = 'Dalam Proses';
                                    }

                                    $jobType = strtolower(
                                        trim((string) ($row->job_type ?? ''))
                                    );

                                    $typeLabel = $jobType === 'internship'
                                        ? 'Magang'
                                        : ($jobType === 'staff' ? 'Staff' : '-');

                                    $applicantDate = '-';

                                    if (!empty($row->created_at)) {
                                        try {
                                            $applicantDate =
                                                \Illuminate\Support\Carbon::parse(
                                                    $row->created_at
                                                )->translatedFormat('d M Y');
                                        } catch (\Throwable $e) {
                                            $applicantDate = '-';
                                        }
                                    }
                                @endphp

                                <tr
                                    class="report-detail-row"
                                    data-status="{{ $statusKey }}"
                                    data-search="{{ $row->full_name ?? '' }} {{ $row->position ?? '' }} {{ $row->email ?? '' }}"
                                >

                                    <td>
                                        {{ $firstItem + $loop->index }}
                                    </td>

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
                                        {{ $applicantDate }}
                                    </td>

                                </tr>

                            @empty

                                <tr data-empty-row="true">

                                    <td colspan="7">

                                        <div class="empty-state">

                                            <strong>
                                                Data Pelamar Tidak Ditemukan
                                            </strong>

                                            <p>
                                                Belum ada data yang sesuai
                                                dengan filter laporan.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                            <tr
                                id="searchEmptyRow"
                                data-empty-row="true"
                                hidden
                            >

                                <td colspan="7">

                                    <div class="empty-state">

                                        <strong>
                                            Tidak Ada Data yang Cocok
                                        </strong>

                                        <p>
                                            Coba gunakan kata kunci atau
                                            status yang berbeda.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}

                @if(method_exists($reportRows, 'hasPages') && $reportRows->hasPages())

                    <div class="pagination-wrapper">

                        {{ $reportRows->appends(request()->only([
                            'from',
                            'to',
                            'job_type',
                            'status'
                        ]))->links('pagination::bootstrap-4') }}

                    </div>

                @endif

                <div class="note">
                    Pencarian nama, posisi, dan filter status
                    berlaku untuk data pada halaman yang sedang ditampilkan.
                </div>

            </section>

            {{-- EKSPOR LAPORAN --}}

            <section class="card" id="reportExportSection">

                <div class="card-header">

                    <div>

                        <h2 class="card-title">
                            Ekspor Laporan
                        </h2>

                        <div class="card-description">
                            Simpan laporan rekrutmen dalam format PDF dan CSV.
                        </div>

                    </div>

                </div>

                <div class="export-actions">

                    <button
                        type="button"
                        class="button button-orange"
                        onclick="exportReportPdf(
                            'reportTable',
                            'Rekapitulasi Pendaftaran Bulanan'
                        )"
                    >
                        Unduh Rekap Bulanan PDF
                    </button>

                    <button
                        type="button"
                        class="button"
                        onclick="exportReport(
                            'reportTable',
                            'rekap-bulanan-equityworld.csv'
                        )"
                    >
                        Unduh Rekap Bulanan CSV
                    </button>

                    <button
                        type="button"
                        class="button button-orange"
                        onclick="exportReportPdf(
                            'reportDetailTable',
                            'Detail Data Pelamar'
                        )"
                    >
                        Unduh Detail Pelamar PDF
                    </button>

                    @if(\Illuminate\Support\Facades\Route::has('hrd.reports.export'))

                        <a
                            href="{{ route('hrd.reports.export', request()->only([
                                'from',
                                'to',
                                'job_type',
                                'status'
                            ])) }}"
                            class="button"
                        >
                            Unduh Detail Pelamar CSV
                        </a>

                    @else

                        <button
                            type="button"
                            class="button"
                            onclick="exportReport(
                                'reportDetailTable',
                                'detail-pelamar-equityworld.csv'
                            )"
                        >
                            Unduh Detail Halaman CSV
                        </button>

                    @endif

                </div>

                <div class="note">

                    PDF dan CSV rekap menggunakan data tabel
                    yang sedang ditampilkan.

                    Untuk menyimpan PDF, pilih Save as PDF
                    pada jendela cetak browser.

                    @if(\Illuminate\Support\Facades\Route::has('hrd.reports.export'))
                        CSV detail dari server menggunakan filter
                        laporan utama dan tidak mengikuti pencarian lokal.
                    @else
                        CSV detail hanya mencakup halaman aktif.
                    @endif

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
    const toggle = document.getElementById('mobileToggle');
    const overlay = document.getElementById('sidebarOverlay');
    const sidebar = document.getElementById('hrdSidebar');

    const mobileQuery = window.matchMedia('(max-width: 760px)');

    // =====================================================
    // SIDEBAR
    // =====================================================

    function updateAccessibility() {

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

        updateAccessibility();
    }

    function toggleSidebar() {

        if (mobileQuery.matches) {

            shell.classList.toggle('sidebar-open');

        } else {

            shell.classList.toggle('sidebar-collapsed');

        }

        updateAccessibility();
    }

    toggle.addEventListener('click', toggleSidebar);

    overlay.addEventListener('click', closeMobileSidebar);

    sidebar.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobileQuery.matches) {

                closeMobileSidebar();

            }
        });
    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && mobileQuery.matches) {

            closeMobileSidebar();

        }
    });

    mobileQuery.addEventListener('change', function () {

        shell.classList.remove(
            'sidebar-open',
            'sidebar-collapsed'
        );

        updateAccessibility();
    });

    updateAccessibility();

    // =====================================================
    // VALIDASI FILTER TANGGAL
    // =====================================================

    const reportFilterForm =
        document.getElementById('reportFilterForm');

    const fromDate =
        document.getElementById('fromDate');

    const toDate =
        document.getElementById('toDate');

    function validateDates() {

        toDate.setCustomValidity('');

        if (
            fromDate.value &&
            toDate.value &&
            fromDate.value > toDate.value
        ) {

            toDate.setCustomValidity(
                'Tanggal akhir tidak boleh sebelum tanggal awal.'
            );

            return false;
        }

        return true;
    }

    fromDate.addEventListener('change', validateDates);
    toDate.addEventListener('change', validateDates);

    reportFilterForm.addEventListener('submit', function (event) {

        if (!validateDates()) {

            event.preventDefault();

            toDate.reportValidity();

        }
    });

    // =====================================================
    // PENCARIAN DAN FILTER STATUS
    // =====================================================

    const positionSearch =
        document.getElementById('positionSearch');

    const statusFilter =
        document.getElementById('detailStatusFilter');

    const resetFilter =
        document.getElementById('resetDetailFilter');

    const searchEmptyRow =
        document.getElementById('searchEmptyRow');

    function filterReportDetails() {

        const keyword = positionSearch.value
            .toLowerCase()
            .trim();

        const selectedStatus = statusFilter.value;

        const rows =
            document.querySelectorAll('.report-detail-row');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const rowText = (
                row.dataset.search || ''
            ).toLowerCase();

            const rowStatus =
                row.dataset.status || '';

            const matchesKeyword =
                rowText.includes(keyword);

            const matchesStatus =
                selectedStatus === '' ||
                rowStatus === selectedStatus;

            const visible =
                matchesKeyword && matchesStatus;

            row.hidden = !visible;

            if (visible) {
                visibleCount++;
            }

        });

        searchEmptyRow.hidden =
            rows.length === 0 || visibleCount > 0;
    }

    positionSearch.addEventListener(
        'input',
        filterReportDetails
    );

    statusFilter.addEventListener(
        'change',
        filterReportDetails
    );

    resetFilter.addEventListener('click', function () {

        positionSearch.value = '';
        statusFilter.value = '';

        filterReportDetails();
    });

    // =====================================================
    // MENGAMBIL DATA TABEL YANG TERLIHAT
    // =====================================================

    function getVisibleRows(tableId) {

        const table = document.getElementById(tableId);

        if (!table) {
            return [];
        }

        return Array.from(
            table.querySelectorAll('tr')
        ).filter(function (row) {

            return (
                !row.hidden &&
                row.dataset.emptyRow !== 'true' &&
                row.style.display !== 'none'
            );
        });
    }

    // =====================================================
    // EKSPOR CSV
    // =====================================================

    window.exportReport = function (tableId, filename) {

        const rows = getVisibleRows(tableId);

        if (rows.length <= 1) {

            alert('Belum ada data yang dapat diekspor.');

            return;
        }

        function escapeCsv(value) {

            let cell = String(value).trim();

            if (/^[=+\-@\t\r]/.test(cell)) {
                cell = "'" + cell;
            }

            return '"' + cell.replace(/"/g, '""') + '"';
        }

        const csvRows = rows.map(function (row) {

            const cells = Array.from(
                row.querySelectorAll('th, td')
            );

            return cells.map(function (cell) {

                return escapeCsv(cell.textContent);

            }).join(',');

        });

        const csvContent =
            '\uFEFF' + csvRows.join('\r\n');

        const blob = new Blob(
            [csvContent],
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

        link.remove();

        setTimeout(function () {

            URL.revokeObjectURL(url);

        }, 1000);
    };

    // =====================================================
    // ESCAPE HTML UNTUK CETAK
    // =====================================================

    function escapeHtml(value) {

        const element = document.createElement('div');

        element.textContent = String(value ?? '');

        return element.innerHTML;
    }

    // =====================================================
    // EKSPOR PDF
    // =====================================================

    window.exportReportPdf = function (tableId, title) {

        const table = document.getElementById(tableId);

        const rows = getVisibleRows(tableId);

        if (!table || rows.length <= 1) {

            alert('Belum ada data yang dapat dicetak.');

            return;
        }

        const clonedTable = table.cloneNode(true);

        clonedTable.querySelectorAll('tr').forEach(function (row) {

            if (
                row.hidden ||
                row.dataset.emptyRow === 'true' ||
                row.style.display === 'none'
            ) {

                row.remove();

            }
        });

        const reportFrom = @json($reportFrom);
        const reportTo = @json($reportTo);
        const reportType = @json($reportType);

        const typeLabel =
            reportType === 'staff'
                ? 'Staff'
                : reportType === 'internship'
                    ? 'Magang'
                    : 'Semua Jenis';

        const datePrinted = new Date().toLocaleString(
            'id-ID',
            {
                dateStyle: 'long',
                timeStyle: 'short'
            }
        );

        const printWindow = window.open(
            '',
            '_blank',
            'width=1100,height=750'
        );

        if (!printWindow) {

            alert(
                'Izinkan pop-up pada browser untuk mencetak laporan.'
            );

            return;
        }

        printWindow.document.open();

        printWindow.document.write(`
            <!DOCTYPE html>
            <html lang="id">

            <head>

                <meta charset="UTF-8">

                <title>${escapeHtml(title)}</title>

                <style>

                    @page {
                        size: A4 landscape;
                        margin: 15mm;
                    }

                    * {
                        box-sizing: border-box;
                    }

                    body {
                        font-family: Arial, sans-serif;
                        color: #172b45;
                        margin: 20px;
                        font-size: 12px;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }

                    .print-header {
                        text-align: center;
                        border-bottom: 3px solid #102b50;
                        padding-bottom: 16px;
                        margin-bottom: 20px;
                    }

                    .print-header h1 {
                        font-size: 21px;
                        color: #102b50;
                        margin-bottom: 5px;
                    }

                    .print-header p {
                        margin: 5px;
                        font-size: 11px;
                    }

                    .report-info {
                        margin-bottom: 18px;
                        color: #53657b;
                        line-height: 1.8;
                    }

                    h2 {
                        font-size: 16px;
                        color: #102b50;
                    }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    th, td {
                        border: 1px solid #dce3ed;
                        padding: 9px 7px;
                        font-size: 10px;
                        text-align: left;
                        overflow-wrap: anywhere;
                    }

                    th {
                        background: #102b50;
                        color: white;
                        font-weight: bold;
                    }

                    tbody tr:nth-child(even) {
                        background: #f5f7fb;
                    }

                    thead {
                        display: table-header-group;
                    }

                    tr {
                        break-inside: avoid;
                    }

                    .status.success {
                        color: #16865b;
                    }

                    .status.danger {
                        color: #c84c4c;
                    }

                    .status.warning {
                        color: #c47b16;
                    }

                    .status.info {
                        color: #3975c6;
                    }

                    .print-footer {
                        margin-top: 25px;
                        color: #64748b;
                        font-size: 10px;
                        text-align: right;
                    }

                </style>

            </head>

            <body>

                <div class="print-header">

                    <h1>PT. Equityworld Futures</h1>

                    <p>Human Resource Department</p>

                    <p>Laporan Rekrutmen</p>

                </div>

                <h2>${escapeHtml(title)}</h2>

                <div class="report-info">

                    <div>
                        Periode:
                        ${escapeHtml(reportFrom || 'Semua Tanggal')}
                        sampai
                        ${escapeHtml(reportTo || 'Semua Tanggal')}
                    </div>

                    <div>
                        Jenis Pendaftaran:
                        ${escapeHtml(typeLabel)}
                    </div>

                    <div>
                        Dicetak:
                        ${escapeHtml(datePrinted)}
                    </div>

                </div>

                ${clonedTable.outerHTML}

                <div class="print-footer">
                    Sistem Informasi Rekrutmen PT. Equityworld Futures
                </div>

            </body>

            </html>
        `);

        printWindow.document.close();

        printWindow.focus();

        setTimeout(function () {

            if (!printWindow.closed) {
                printWindow.print();
            }

        }, 400);
    };

})();
</script>

</body>
</html>