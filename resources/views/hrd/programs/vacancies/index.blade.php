@php
    $user = auth()->user();
    $displayName = $user->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $hasVacancies = $hasVacancies ?? false;
    $totalVacancies = (int) ($totalVacancies ?? 0);
    $activeVacancies = (int) ($activeVacancies ?? 0);
    $draftVacancies = (int) ($draftVacancies ?? 0);
    $closedVacancies = (int) ($closedVacancies ?? 0);

    $inactiveVacancies = (int) (
        $inactiveVacancies ??
        max(0, $totalVacancies - $activeVacancies)
    );

    $vacancyRows = $vacancyRows ?? collect();

    $vacancyBaseUrl = route('hrd.programs.vacancies.store');

    $menus = [
        'MENU UTAMA' => [
            [
                'route' => 'hrd.dashboard',
                'pattern' => 'hrd.dashboard',
                'icon' => 'dashboard',
                'label' => 'Dashboard',
            ],
        ],

        'MANAJEMEN PROGRAM' => [
            [
                'route' => 'hrd.programs.internship.index',
                'pattern' => 'hrd.programs.internship.*',
                'icon' => 'book',
                'label' => 'Program Magang',
            ],
            [
                'route' => 'hrd.programs.vacancies.index',
                'pattern' => 'hrd.programs.vacancies.*',
                'icon' => 'vacancy',
                'label' => 'Lowongan Pekerjaan',
            ],
        ],

        'DATA PENDAFTARAN' => [
            [
                'route' => 'hrd.applicants.internship.index',
                'pattern' => 'hrd.applicants.internship.*',
                'icon' => 'users',
                'label' => 'Pendaftar Magang',
                'count' => $internshipCount ?? null,
            ],
            [
                'route' => 'hrd.applicants.staff.index',
                'pattern' => 'hrd.applicants.staff.*',
                'icon' => 'user-check',
                'label' => 'Pelamar Kerja',
                'count' => $staffCount ?? null,
            ],
        ],

        'PROSES SELEKSI' => [
            [
                'route' => 'hrd.selection.schedule',
                'pattern' => 'hrd.selection.schedule*',
                'icon' => 'calendar',
                'label' => 'Jadwal Seleksi',
            ],
        ],

        'PELAPORAN' => [
            [
                'route' => 'hrd.reports.index',
                'pattern' => 'hrd.reports.*',
                'icon' => 'report',
                'label' => 'Laporan Data Pelamar',
            ],
        ],
    ];

    $restoreForm = null;

    if (
        $errors->any() &&
        in_array(old('vacancy_form_mode'), ['create', 'edit'], true)
    ) {
        $restoreForm = [
            'mode' => old('vacancy_form_mode'),
            'id' => old('vacancy_form_id'),
            'title' => old('title', ''),
            'employment_type' => old('employment_type', ''),
            'deadline' => old('deadline', ''),
            'description' => old('description', ''),
            'qualifications' => old('qualifications', ''),
        ];
    }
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

    <title>Lowongan Pekerjaan | Equityworld Futures</title>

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
            --sidebar-width: 250px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
            opacity: .55;
        }

        [hidden] {
            display: none !important;
        }

        /* LAYOUT UTAMA */

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            width: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            background: var(--navy-dark);
            color: #dce6f4;
            box-shadow: 4px 0 18px rgba(11,32,60,.08);
            transition: transform .3s ease;
        }

        .main {
            min-height: 100vh;
            min-width: 0;
            margin-left: var(--sidebar-width);
            transition: margin-left .3s ease;
        }

        .app-shell.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        .app-shell.sidebar-collapsed .main {
            margin-left: 0;
        }

        .page-content {
            width: 100%;
            max-width: 1650px;
            margin: 0 auto;
            padding: 27px 30px 28px;
        }

        /* BRAND PERUSAHAAN */

        .brand {
            display: flex;
            min-height: 88px;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            display: block;
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand-name {
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
        }

        .brand-sub {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        /* MENU SIDEBAR */

        .sidebar-content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 19px 12px;
            scrollbar-width: none;
        }

        .sidebar-content::-webkit-scrollbar {
            display: none;
        }

        .menu-heading {
            padding: 17px 11px 9px;
            color: #8296b2;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .nav-link {
            display: flex;
            min-height: 43px;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            margin-bottom: 5px;
            border-radius: 8px;
            color: #c2d0e2;
            font-size: 11px;
            transition: .2s;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255,255,255,.10);
        }

        .nav-link.active {
            background: var(--orange);
            color: white;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(247,148,29,.2);
        }

        .nav-icon {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .nav-icon svg {
            width: 20px;
            height: 20px;
        }

        .nav-counter {
            margin-left: auto;
            padding: 4px 7px;
            border-radius: 5px;
            background: rgba(247,148,29,.2);
            color: #ffc77d;
            font-size: 9px;
            font-weight: 700;
        }

        /* PROFIL SIDEBAR */

        .sidebar-footer {
            flex-shrink: 0;
            padding: 15px;
            background: white;
            border-top: 1px solid var(--border);
        }

        .sidebar-profile-dropdown {
            position: relative;
            width: 100%;
        }

        .sidebar-profile-trigger {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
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
            color: var(--navy);
            font-size: 11px;
            font-weight: 700;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            margin-top: 4px;
            color: var(--muted);
            font-size: 9px;
        }

        .sidebar-profile-chevron {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: #fff7ed;
            color: #ea580c;
            transition: transform .2s;
        }

        .sidebar-profile-dropdown[open]
        .sidebar-profile-chevron {
            transform: rotate(180deg);
        }

        .sidebar-profile-panel {
            position: absolute;
            bottom: calc(100% + 10px);
            left: 0;
            right: 0;
            z-index: 110;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            box-shadow: 0 12px 30px rgba(15,23,42,.16);
        }

        .logout-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 8px;
            background: #fff1f0;
            color: #c0392b;
            font-size: 11px;
            font-weight: 700;
        }

        .logout-button:hover {
            background: #fee2e2;
        }

        .sidebar-backdrop {
            display: none;
        }

        /* TOPBAR */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            min-height: 72px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .mobile-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--navy);
        }

        .mobile-toggle:hover {
            background: #f1f5f9;
        }

        .breadcrumb {
            overflow: hidden;
            color: #64748b;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            padding-left: 16px;
            border-left: 1px solid var(--border);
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
            font-size: 11px;
            font-weight: 600;
        }

        .profile-role {
            margin-top: 4px;
            color: #64748b;
            font-size: 10px;
        }

        /* WELCOME */

        .welcome {
            min-height: 130px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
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
            font-weight: 700;
            letter-spacing: 1px;
        }

        .welcome h1 {
            margin-bottom: 9px;
            font-size: 24px;
            font-weight: 500;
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

        /* STATISTIK */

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

        .stat-number.green {
            color: var(--green);
        }

        .stat-number.red {
            color: var(--red);
        }

        .stat-description {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* CARD */

        .card {
            min-width: 0;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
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
            font-size: 10px;
            font-weight: 700;
            transition: .2s;
            white-space: nowrap;
        }

        .button:hover {
            background: #f7f9fc;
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

        .button-group {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        /* FILTER */

        .filter-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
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

        .filter-row .form-control {
            max-width: 420px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344861;
            font-size: 11px;
            font-weight: 700;
        }

        .form-group {
            min-width: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
        }

        .form-full {
            grid-column: 1 / -1;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-hint {
            margin-top: 6px;
            color: var(--muted);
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
            min-width: 900px;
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

        .muted {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.5;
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

        /* TOGGLE ON DAN OFF */

        .toggle-container {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 25px;
            flex-shrink: 0;
            border: 0;
            border-radius: 30px;
            background: #b8c2cf;
            transition: background .2s ease;
        }

        .toggle-switch::after {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,.16);
            transition: transform .2s ease;
        }

        .toggle-switch.on {
            background: var(--green);
        }

        .toggle-switch.on::after {
            transform: translateX(21px);
        }

        .toggle-switch:focus-visible {
            outline: 2px solid var(--orange);
            outline-offset: 3px;
        }

        .toggle-label {
            font-size: 10px;
            font-weight: 800;
        }

        .toggle-label.on {
            color: var(--green);
        }

        .toggle-label.off {
            color: #8793a5;
        }

        .toggle-note {
            margin-top: 5px;
            color: #8793a5;
            font-size: 9px;
        }

        /* INFORMASI PUBLIKASI */

        .publication-note {
            margin-top: 17px;
            padding: 12px 14px;
            border-radius: 7px;
            background: #eff6ff;
            color: #526f99;
            font-size: 11px;
            line-height: 1.7;
        }

        /* EMPTY STATE */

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

        /* MODAL */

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
            max-width: 760px;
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
            font-size: 17px;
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
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-item strong {
            display: block;
            margin-bottom: 7px;
            color: var(--navy);
            font-size: 11px;
        }

        .detail-item p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.8;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        /* ALERT */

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
            line-height: 1.6;
        }

        .footer strong {
            color: var(--navy);
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
            }
        }

        @media (max-width: 1023px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .main {
                margin-left: 0;
            }

            .app-shell.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .app-shell.sidebar-open .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 90;
                display: block;
                width: 100%;
                height: 100%;
                border: 0;
                background: rgba(11,32,60,.55);
            }

            .page-content {
                padding: 20px;
            }

            .topbar {
                padding: 0 20px;
            }
        }

        @media (max-width: 760px) {

            .page-content {
                padding: 17px 13px 25px;
            }

            .topbar {
                min-height: 62px;
                padding: 0 13px;
            }

            .profile-info {
                display: none;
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

            .filter-row {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-row .form-control {
                max-width: none !important;
            }

            .filter-row .button {
                width: 100%;
            }

            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .form-full,
            .detail-item.full {
                grid-column: auto;
            }

            .modal-card {
                padding: 17px;
                margin: 10px auto;
            }

            .footer {
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {

            .stat-card {
                padding: 13px;
            }

            .stat-number {
                font-size: 23px;
            }

            .stat-label {
                font-size: 10px;
            }

            .breadcrumb {
                font-size: 10px;
            }

            .card {
                padding: 14px;
            }
        }
    </style>

</head>

<body>

<div class="app-shell" id="appShell">

    {{-- SIDEBAR --}}

    <aside class="sidebar" id="hrdSidebar">

        {{-- BRAND PERUSAHAAN --}}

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

        {{-- MENU NAVIGASI --}}

        <nav
            class="sidebar-content"
            aria-label="Navigasi HRD"
        >

            @foreach($menus as $heading => $items)

                <div class="menu-heading">
                    {{ $heading }}
                </div>

                @foreach($items as $item)

                    <a
                        href="{{ route($item['route']) }}"
                        class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}"
                        @if(request()->routeIs($item['pattern']))
                            aria-current="page"
                        @endif
                    >

                        <span class="nav-icon">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >

                                @switch($item['icon'])

                                    @case('dashboard')
                                        <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                        <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                                        <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                                        <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                        @break

                                    @case('book')
                                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                                        <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"/>
                                        @break

                                    @case('vacancy')
                                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                                        <path d="M8 4V2m8 2V2M3 9h18M7 13h4m-4 3h7"/>
                                        @break

                                    @case('users')
                                        <circle cx="9" cy="7" r="3"/>
                                        <path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1a5.5 5.5 0 0 1 5.5 5.5V20z"/>
                                        <path d="M16 4.5a3 3 0 0 1 0 5.8M17 13a5 5 0 0 1 3.5 4.8V20"/>
                                        @break

                                    @case('user-check')
                                        <circle cx="9" cy="7" r="3"/>
                                        <path d="M3 20v-1a6 6 0 0 1 12 0v1z"/>
                                        <path d="m16 11 2 2 4-4"/>
                                        @break

                                    @case('calendar')
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path d="M16 2v4M8 2v4M3 9h18M8 13h3m-3 4h7"/>
                                        @break

                                    @case('report')
                                        <path d="M4 19V5m0 14h17"/>
                                        <rect x="7" y="11" width="3" height="5" rx=".5"/>
                                        <rect x="13" y="7" width="3" height="9" rx=".5"/>
                                        <rect x="19" y="3" width="2" height="13" rx=".5"/>
                                        @break

                                @endswitch

                            </svg>

                        </span>

                        <span>{{ $item['label'] }}</span>

                        @if(isset($item['count']))

                            <span class="nav-counter">
                                {{ number_format($item['count'], 0, ',', '.') }}
                            </span>

                        @endif

                    </a>

                @endforeach

            @endforeach

        </nav>

        {{-- PROFIL DAN LOGOUT --}}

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
                        <svg
                            width="18"
                            height="18"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </span>

                </summary>

                <div class="sidebar-profile-panel">

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="logout-button"
                        >

                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <path d="m16 17 5-5-5-5M21 12H9"/>
                            </svg>

                            Keluar
                        </button>

                    </form>

                </div>

            </details>

        </div>

    </aside>

    {{-- OVERLAY SIDEBAR --}}

    <button
        type="button"
        id="sidebarBackdrop"
        class="sidebar-backdrop"
        aria-label="Tutup navigasi"
        onclick="toggleSidebar()"
    ></button>

    {{-- MAIN CONTENT --}}

    <main class="main" id="hrdMain">

        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    id="mobileToggle"
                    class="mobile-toggle"
                    onclick="toggleSidebar()"
                    aria-label="Buka atau tutup navigasi"
                    aria-controls="hrdSidebar"
                    aria-expanded="true"
                >

                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        aria-hidden="true"
                    >
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <div class="breadcrumb">
                    Portal HRD &nbsp;/&nbsp;
                    <strong>Lowongan Pekerjaan</strong>
                </div>

            </div>

            <div class="profile">

                <div class="profile-avatar">
                    {{ $avatar }}
                </div>

                <div class="profile-info">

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

                <div
                    class="alert alert-success"
                    role="status"
                >
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div
                    class="alert alert-error"
                    role="alert"
                >
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="alert alert-error" role="alert">

                    <strong>Terjadi kesalahan:</strong>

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
                        RECRUITMENT MANAGEMENT
                    </div>

                    <h1>Lowongan Pekerjaan</h1>

                    <p>
                        Kelola informasi posisi pekerjaan,
                        deskripsi, kualifikasi, jenis pekerjaan,
                        batas pendaftaran, serta publikasi lowongan
                        pada halaman Beranda dan Karier website.
                    </p>

                </div>

                <div class="welcome-date">
                    📅 {{ now()->translatedFormat('d F Y') }}
                </div>

            </section>

            {{-- STATISTIK LOWONGAN --}}

            <section class="stats-grid">

                <article class="stat-card">

                    <div class="stat-label">
                        Total Lowongan
                    </div>

                    <div class="stat-number">
                        {{ number_format($totalVacancies, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Seluruh lowongan tersimpan.
                    </div>

                </article>

                <article class="stat-card">

                    <div class="stat-label">
                        Lowongan Aktif (ON)
                    </div>

                    <div class="stat-number green">
                        {{ number_format($activeVacancies, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Lowongan yang tampil di website.
                    </div>

                </article>

                <article class="stat-card">

                    <div class="stat-label">
                        Lowongan Nonaktif (OFF)
                    </div>

                    <div class="stat-number red">
                        {{ number_format($inactiveVacancies, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Semua lowongan yang tidak dipublikasikan
                        atau telah kedaluwarsa.
                    </div>

                </article>

                <article class="stat-card">

                    <div class="stat-label">
                        Draft
                    </div>

                    <div class="stat-number">
                        {{ number_format($draftVacancies, 0, ',', '.') }}
                    </div>

                    <div class="stat-description">
                        Bagian dari lowongan nonaktif
                        yang belum diterbitkan.
                    </div>

                </article>

            </section>

            {{-- DAFTAR LOWONGAN --}}

            <section class="card">

                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Daftar Lowongan Kerja
                        </div>

                        <div class="card-description">
                            Atur lowongan yang tersedia dan
                            ditampilkan pada website perusahaan.
                        </div>

                    </div>

                    <div class="button-group">

                        <a
                            href="{{ route('careers') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="button"
                        >
                            Lihat Halaman Karier ↗
                        </a>

                        <button
                            type="button"
                            class="button button-orange"
                            onclick="openCreateVacancy()"
                            @if(!$hasVacancies) disabled @endif
                        >
                            + Tambah Lowongan
                        </button>

                    </div>

                </div>

                @if($hasVacancies)

                    {{-- PENCARIAN DAN FILTER --}}

                    <div class="filter-row">

                        <input
                            type="search"
                            id="vacancySearch"
                            class="form-control"
                            placeholder="Cari posisi atau jenis pekerjaan..."
                            aria-label="Cari lowongan"
                        >

                        <select
                            id="vacancyStatusFilter"
                            class="form-control"
                            style="max-width:200px"
                            aria-label="Filter status lowongan"
                        >

                            <option value="">
                                Semua Status
                            </option>

                            <option value="active">
                                Aktif (ON)
                            </option>

                            <option value="inactive">
                                Nonaktif (OFF)
                            </option>

                            <option value="draft">
                                Draft
                            </option>

                            <option value="closed">
                                Ditutup
                            </option>

                            <option value="expired">
                                Kedaluwarsa
                            </option>

                            <option value="archived">
                                Diarsipkan
                            </option>

                        </select>

                        <button
                            type="button"
                            id="resetFilterButton"
                            class="button"
                        >
                            Reset
                        </button>

                    </div>

                    {{-- TABEL LOWONGAN --}}

                    <div class="table-wrap">

                        <table class="applicant-table">

                            <thead>

                                <tr>
                                    <th>NO.</th>
                                    <th>POSISI</th>
                                    <th>JENIS PEKERJAAN</th>
                                    <th>BATAS PENDAFTARAN</th>
                                    <th>STATUS</th>
                                    <th>PUBLIKASI WEBSITE</th>
                                    <th>AKSI</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($vacancyRows as $vacancy)

                                    @php
                                        $status = strtolower(
                                            trim((string) (
                                                $vacancy->status ?? 'draft'
                                            ))
                                        );

                                        $deadlineDate = !empty($vacancy->deadline)
                                            ? \Illuminate\Support\Carbon::parse(
                                                $vacancy->deadline
                                            )->startOfDay()
                                            : null;

                                        $isExpired = $deadlineDate
                                            && $deadlineDate->lt(today());

                                        $isActive =
                                            $status === 'published'
                                            && !$isExpired;

                                        $effectiveStatus =
                                            $status === 'published'
                                            && $isExpired
                                                ? 'expired'
                                                : $status;

                                        $statusClass = match($effectiveStatus) {
                                            'published' => 'success',
                                            'closed' => 'danger',
                                            'expired' => 'danger',
                                            'archived' => 'neutral',
                                            default => 'warning',
                                        };

                                        $statusLabel = match($effectiveStatus) {
                                            'published' => 'Aktif',
                                            'closed' => 'Nonaktif',
                                            'expired' => 'Kedaluwarsa',
                                            'archived' => 'Diarsipkan',
                                            'draft' => 'Draft',
                                            default => 'Nonaktif',
                                        };

                                        $deadline = $deadlineDate
                                            ? $deadlineDate->translatedFormat('d M Y')
                                            : 'Tidak ditentukan';
                                    @endphp

                                    <tr
                                        class="vacancy-row"
                                        data-status="{{ $effectiveStatus }}"
                                        data-active="{{ $isActive ? '1' : '0' }}"
                                        data-search="{{ $vacancy->title }} {{ $vacancy->employment_type }}"
                                    >

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>

                                            <div class="applicant-name">
                                                {{ $vacancy->title }}
                                            </div>

                                            <span class="muted">

                                                {{ \Illuminate\Support\Str::limit(
                                                    $vacancy->description,
                                                    65
                                                ) }}

                                            </span>

                                        </td>

                                        <td>
                                            {{ $vacancy->employment_type ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $deadline }}
                                        </td>

                                        <td>

                                            <span class="status {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>

                                        </td>

                                        {{-- TOGGLE PUBLIKASI ON/OFF --}}

                                        <td>

                                            @if($status === 'archived')

                                                <div class="toggle-container">

                                                    <button
                                                        type="button"
                                                        class="toggle-switch"
                                                        role="switch"
                                                        aria-checked="false"
                                                        aria-label="Lowongan diarsipkan"
                                                        disabled
                                                    ></button>

                                                    <span class="toggle-label off">
                                                        OFF
                                                    </span>

                                                </div>

                                                <div class="toggle-note">
                                                    Lowongan diarsipkan
                                                </div>

                                            @elseif($isExpired)

                                                <div class="toggle-container">

                                                    <button
                                                        type="button"
                                                        class="toggle-switch"
                                                        role="switch"
                                                        aria-checked="false"
                                                        aria-label="Lowongan kedaluwarsa"
                                                        title="Perbarui batas pendaftaran terlebih dahulu"
                                                        disabled
                                                    ></button>

                                                    <span class="toggle-label off">
                                                        OFF
                                                    </span>

                                                </div>

                                                <div class="toggle-note">
                                                    Perbarui deadline
                                                </div>

                                            @else

                                                <form
                                                    method="POST"
                                                    action="{{ route(
                                                        'hrd.programs.vacancies.status',
                                                        $vacancy->id
                                                    ) }}"
                                                    class="publication-form"
                                                    data-confirm="{{ $isActive
                                                        ? 'Nonaktifkan lowongan ini dari website?'
                                                        : 'Aktifkan lowongan ini pada website?' }}"
                                                >

                                                    @csrf
                                                    @method('PATCH')

                                                    <input
                                                        type="hidden"
                                                        name="status"
                                                        value="{{ $isActive
                                                            ? 'closed'
                                                            : 'published' }}"
                                                    >

                                                    <div class="toggle-container">

                                                        <button
                                                            type="submit"
                                                            class="toggle-switch {{ $isActive ? 'on' : '' }}"
                                                            role="switch"
                                                            aria-checked="{{ $isActive ? 'true' : 'false' }}"
                                                            aria-label="{{ $isActive
                                                                ? 'Nonaktifkan lowongan'
                                                                : 'Aktifkan lowongan' }} {{ $vacancy->title }}"
                                                        ></button>

                                                        <span class="toggle-label {{ $isActive ? 'on' : 'off' }}">
                                                            {{ $isActive ? 'ON' : 'OFF' }}
                                                        </span>

                                                    </div>

                                                </form>

                                                <div class="toggle-note">

                                                    {{ $isActive
                                                        ? 'Tampil di website'
                                                        : 'Tidak tampil di website' }}

                                                </div>

                                            @endif

                                        </td>

                                        {{-- AKSI LOWONGAN --}}

                                        <td>

                                            <div class="button-group">

                                                <button
                                                    type="button"
                                                    class="button"
                                                    onclick="showVacancy({{ (int) $vacancy->id }})"
                                                >
                                                    Detail
                                                </button>

                                                @if($status !== 'archived')

                                                    <button
                                                        type="button"
                                                        class="button button-orange"
                                                        onclick="editVacancy({{ (int) $vacancy->id }})"
                                                    >
                                                        Edit
                                                    </button>

                                                @endif

                                                @if($status === 'published' && $isExpired)

                                                    <form
                                                        method="POST"
                                                        action="{{ route(
                                                            'hrd.programs.vacancies.status',
                                                            $vacancy->id
                                                        ) }}"
                                                        class="publication-form"
                                                        data-confirm="Tutup lowongan ini?"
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
                                                            class="button"
                                                        >
                                                            Tutup
                                                        </button>

                                                    </form>

                                                @endif

                                                @if($status === 'closed')

                                                    <form
                                                        method="POST"
                                                        action="{{ route(
                                                            'hrd.programs.vacancies.status',
                                                            $vacancy->id
                                                        ) }}"
                                                        class="publication-form"
                                                        data-confirm="Arsipkan lowongan ini? Lowongan yang diarsipkan tidak dapat diaktifkan kembali."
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
                                                    Belum Ada Lowongan
                                                </strong>

                                                <p>
                                                    Silakan tambahkan lowongan
                                                    melalui tombol Tambah Lowongan.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                                <tr
                                    id="filterEmptyRow"
                                    hidden
                                >

                                    <td colspan="7">

                                        <div class="empty-state">

                                            <strong>
                                                Lowongan Tidak Ditemukan
                                            </strong>

                                            <p>
                                                Gunakan kata kunci
                                                atau filter yang berbeda.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <div class="publication-note">

                        <strong>Pengaturan Publikasi:</strong>

                        Status ON menampilkan lowongan
                        pada Beranda dan halaman Karier website.
                        Status OFF menyembunyikan lowongan
                        tanpa menghapus data yang tersimpan.
                        Lowongan baru disimpan sebagai draft.

                    </div>

                @else

                    <div class="empty-state">

                        <strong>
                            Tabel Lowongan Belum Tersedia
                        </strong>

                        <p>
                            Periksa migration job_vacancies
                            dan koneksi database.
                        </p>

                    </div>

                @endif

            </section>

            {{-- FOOTER --}}

            <footer class="footer">

                <div>

                    <strong>PT. Equityworld Futures</strong>

                    <br>

                    Human Resource & Recruitment Management

                </div>

                <div>

                    Modul Lowongan Pekerjaan

                    <br>

                    Sistem Informasi Rekrutmen

                </div>

            </footer>

        </div>

    </main>

</div>

{{-- MODAL TAMBAH DAN EDIT LOWONGAN --}}

<div
    class="modal-overlay"
    id="vacancyFormModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="vacancyFormTitle"
    aria-hidden="true"
>

    <div class="modal-card">

        <div class="card-header">

            <div>

                <div
                    class="card-title"
                    id="vacancyFormTitle"
                >
                    Tambah Lowongan Pekerjaan
                </div>

                <div class="card-description">
                    Lengkapi informasi lowongan pekerjaan.
                </div>

            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeVacancyForm()"
                aria-label="Tutup formulir"
            >
                ✕
            </button>

        </div>

        @if($errors->any() && $restoreForm)

            <div class="alert alert-error">

                <ul style="margin-left:18px">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            id="vacancyForm"
            method="POST"
            action="{{ route('hrd.programs.vacancies.store') }}"
        >

            @csrf

            <input
                type="hidden"
                name="_method"
                id="vacancyMethod"
                value="PUT"
                disabled
            >

            <input
                type="hidden"
                name="vacancy_form_mode"
                id="vacancyFormMode"
                value="create"
            >

            <input
                type="hidden"
                name="vacancy_form_id"
                id="vacancyFormId"
                value=""
            >

            <div class="form-grid">

                {{-- POSISI --}}

                <div class="form-group form-full">

                    <label for="vacancy_title">
                        Posisi Pekerjaan *
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="vacancy_title"
                        class="form-control"
                        maxlength="150"
                        placeholder="Contoh: Marketing Executive"
                        required
                    >

                </div>

                {{-- JENIS PEKERJAAN --}}

                <div class="form-group">

                    <label for="vacancy_employment_type">
                        Jenis Pekerjaan *
                    </label>

                    <input
                        type="text"
                        name="employment_type"
                        id="vacancy_employment_type"
                        class="form-control"
                        maxlength="50"
                        placeholder="Contoh: Full-time"
                        value="Full-time"
                        required
                    >

                </div>

                {{-- BATAS PENDAFTARAN --}}

                <div class="form-group">

                    <label for="vacancy_deadline">
                        Batas Pendaftaran
                    </label>

                    <input
                        type="date"
                        name="deadline"
                        id="vacancy_deadline"
                        class="form-control"
                    >

                    <p class="form-hint">
                        Kosongkan jika tidak ada
                        batas pendaftaran.
                    </p>

                </div>

                {{-- DESKRIPSI --}}

                <div class="form-group form-full">

                    <label for="vacancy_description">
                        Deskripsi Pekerjaan *
                    </label>

                    <textarea
                        name="description"
                        id="vacancy_description"
                        class="form-control"
                        placeholder="Jelaskan tanggung jawab dan gambaran pekerjaan..."
                        required
                    ></textarea>

                </div>

                {{-- KUALIFIKASI --}}

                <div class="form-group form-full">

                    <label for="vacancy_qualifications">
                        Kualifikasi Pekerjaan *
                    </label>

                    <textarea
                        name="qualifications"
                        id="vacancy_qualifications"
                        class="form-control"
                        placeholder="Pendidikan minimal SMA/SMK"
                        required
                    ></textarea>

                    <p class="form-hint">
                        Tulis setiap persyaratan pada baris baru
                        agar muncul sebagai daftar kualifikasi
                        pada website.
                    </p>

                </div>

            </div>

            <div class="modal-actions">

                <button
                    type="button"
                    class="button"
                    onclick="closeVacancyForm()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="button button-orange"
                    id="vacancySubmitButton"
                >
                    Simpan Lowongan
                </button>

            </div>

        </form>

    </div>

</div>

{{-- MODAL DETAIL LOWONGAN --}}

<div
    class="modal-overlay"
    id="vacancyDetailModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="vacancyDetailTitle"
    aria-hidden="true"
>

    <div class="modal-card">

        <div class="card-header">

            <div>

                <div
                    class="card-title"
                    id="vacancyDetailTitle"
                >
                    Detail Lowongan Pekerjaan
                </div>

                <div class="card-description">
                    Informasi lengkap lowongan.
                </div>

            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeVacancyDetail()"
                aria-label="Tutup detail"
            >
                ✕
            </button>

        </div>

        <div id="vacancyDetailContent">
            Memuat informasi lowongan...
        </div>

    </div>

</div>

<script>
(function () {

    'use strict';

    const baseUrl = @json($vacancyBaseUrl);

    const restoreForm = @json($restoreForm);

    function element(id) {
        return document.getElementById(id);
    }

    // =====================================================
    // SIDEBAR HRD
    // =====================================================

    const shell = element('appShell');

    const mobileToggle = element('mobileToggle');

    const mobileQuery = window.matchMedia(
        '(max-width: 1023px)'
    );

    function updateSidebarAccessibility() {

        const expanded = mobileQuery.matches

            ? shell.classList.contains('sidebar-open')

            : !shell.classList.contains('sidebar-collapsed');

        mobileToggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );
    }

    function closeMobileSidebar() {

        shell.classList.remove('sidebar-open');

        updateSidebarAccessibility();
    }

    window.toggleSidebar = function () {

        if (mobileQuery.matches) {

            shell.classList.toggle('sidebar-open');

        } else {

            shell.classList.toggle('sidebar-collapsed');

        }

        updateSidebarAccessibility();
    };

    mobileQuery.addEventListener('change', function () {

        shell.classList.remove(
            'sidebar-open',
            'sidebar-collapsed'
        );

        updateSidebarAccessibility();

    });

    document.querySelectorAll('.nav-link')
        .forEach(function (link) {

            link.addEventListener('click', function () {

                if (mobileQuery.matches) {

                    closeMobileSidebar();

                }

            });

        });

    updateSidebarAccessibility();

    // =====================================================
    // MODAL
    // =====================================================

    function openModal(id) {

        const modal = element(id);

        modal.style.display = 'block';

        modal.setAttribute('aria-hidden', 'false');

        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {

        const modal = element(id);

        modal.style.display = 'none';

        modal.setAttribute('aria-hidden', 'true');

        const formOpened =
            element('vacancyFormModal').style.display === 'block';

        const detailOpened =
            element('vacancyDetailModal').style.display === 'block';

        if (!formOpened && !detailOpened) {

            document.body.style.overflow = '';

        }
    }

    // =====================================================
    // FORMAT KUALIFIKASI
    // =====================================================

    function formatQualifications(value) {

        if (Array.isArray(value)) {

            return value.join('\n');

        }

        if (typeof value !== 'string') {

            return '';

        }

        try {

            const decoded = JSON.parse(value);

            if (Array.isArray(decoded)) {

                return decoded.join('\n');

            }

        } catch (error) {

            // Kualifikasi juga dapat disimpan sebagai teks biasa.

        }

        return value;
    }

    // =====================================================
    // PENGATURAN FORM TAMBAH DAN EDIT
    // =====================================================

    function configureForm(mode, vacancy = {}) {

        const form = element('vacancyForm');

        const method = element('vacancyMethod');

        form.reset();

        const editing = (
            mode === 'edit' &&
            /^\d+$/.test(String(vacancy.id ?? ''))
        );

        element('vacancyFormMode').value =
            editing ? 'edit' : 'create';

        element('vacancyFormId').value =
            editing ? vacancy.id : '';

        form.action = editing

            ? `${baseUrl}/${encodeURIComponent(vacancy.id)}`

            : baseUrl;

        method.disabled = !editing;

        method.value = 'PUT';

        element('vacancy_title').value =
            vacancy.title ?? '';

        element('vacancy_employment_type').value =
            vacancy.employment_type ?? 'Full-time';

        element('vacancy_deadline').value =
            vacancy.deadline
                ? String(vacancy.deadline).slice(0, 10)
                : '';

        element('vacancy_description').value =
            vacancy.description ?? '';

        element('vacancy_qualifications').value =
            formatQualifications(vacancy.qualifications);

        element('vacancyFormTitle').textContent =
            editing
                ? 'Edit Lowongan Pekerjaan'
                : 'Tambah Lowongan Pekerjaan';

        const submitButton = element('vacancySubmitButton');

        submitButton.disabled = false;

        submitButton.textContent =
            editing
                ? 'Simpan Perubahan'
                : 'Simpan Lowongan';

        openModal('vacancyFormModal');

        element('vacancy_title').focus();
    }

    // =====================================================
    // TAMBAH LOWONGAN
    // =====================================================

    window.openCreateVacancy = function () {

        configureForm('create');

    };

    // =====================================================
    // TUTUP FORM
    // =====================================================

    window.closeVacancyForm = function () {

        closeModal('vacancyFormModal');

    };

    // =====================================================
    // AMBIL DETAIL LOWONGAN DARI DATABASE
    // =====================================================

    async function fetchVacancy(id) {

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
                'Gagal mengambil data lowongan. Status: ' +
                response.status
            );

        }

        const contentType =
            response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {

            throw new Error(
                'Sesi login mungkin telah berakhir. Muat ulang halaman.'
            );

        }

        const result = await response.json();

        const vacancy = result.data || result.vacancy;

        if (!result.success || !vacancy) {

            throw new Error(
                result.message || 'Data lowongan tidak ditemukan.'
            );

        }

        return vacancy;
    }

    // =====================================================
    // EDIT LOWONGAN
    // =====================================================

    window.editVacancy = async function (id) {

        try {

            const vacancy = await fetchVacancy(id);

            if (vacancy.status === 'archived') {

                alert(
                    'Lowongan yang diarsipkan tidak dapat diedit.'
                );

                return;
            }

            configureForm('edit', vacancy);

        } catch (error) {

            alert(error.message);

        }
    };

    // =====================================================
    // LABEL STATUS
    // =====================================================

    function getStatusLabel(vacancy) {

        if (
            vacancy.status === 'published' &&
            vacancy.is_active === false
        ) {

            return 'Kedaluwarsa (OFF)';

        }

        const labels = {

            published: 'Aktif (ON)',

            draft: 'Draft (OFF)',

            closed: 'Nonaktif (OFF)',

            archived: 'Diarsipkan (OFF)'

        };

        return labels[vacancy.status] || 'Nonaktif';
    }

    // =====================================================
    // DETAIL LOWONGAN
    // =====================================================

    window.showVacancy = async function (id) {

        const content = element('vacancyDetailContent');

        openModal('vacancyDetailModal');

        content.textContent =
            'Memuat informasi lowongan...';

        try {

            const vacancy = await fetchVacancy(id);

            const fields = [

                [
                    'Posisi Pekerjaan',
                    vacancy.title
                ],

                [
                    'Jenis Pekerjaan',
                    vacancy.employment_type
                ],

                [
                    'Batas Pendaftaran',
                    vacancy.deadline || 'Tidak ditentukan'
                ],

                [
                    'Status Publikasi',
                    getStatusLabel(vacancy)
                ],

                [
                    'Deskripsi Pekerjaan',
                    vacancy.description,
                    true
                ],

                [
                    'Kualifikasi Pekerjaan',
                    formatQualifications(vacancy.qualifications),
                    true
                ]

            ];

            const grid = document.createElement('div');

            grid.className = 'detail-grid';

            fields.forEach(function (field) {

                const item = document.createElement('div');

                item.className =
                    field[2]
                        ? 'detail-item full'
                        : 'detail-item';

                const label = document.createElement('strong');

                label.textContent = field[0];

                const value = document.createElement('p');

                value.textContent =
                    field[1] || '-';

                item.appendChild(label);

                item.appendChild(value);

                grid.appendChild(item);

            });

            content.replaceChildren(grid);

        } catch (error) {

            content.textContent = error.message;

        }

    };

    // =====================================================
    // TUTUP DETAIL
    // =====================================================

    window.closeVacancyDetail = function () {

        closeModal('vacancyDetailModal');

    };

    // =====================================================
    // PENCARIAN DAN FILTER LOWONGAN
    // =====================================================

    const search = element('vacancySearch');

    const statusFilter = element('vacancyStatusFilter');

    const resetButton = element('resetFilterButton');

    function filterVacancies() {

        const keyword = (
            search?.value || ''
        ).toLowerCase().trim();

        const selectedStatus = (
            statusFilter?.value || ''
        ).toLowerCase();

        const rows =
            document.querySelectorAll('.vacancy-row');

        let visibleCount = 0;

        rows.forEach(function (row) {

            const rowText = (
                row.dataset.search || ''
            ).toLowerCase();

            const matchesKeyword =
                rowText.includes(keyword);

            let matchesStatus = true;

            if (selectedStatus === 'active') {

                matchesStatus =
                    row.dataset.active === '1';

            } else if (selectedStatus === 'inactive') {

                matchesStatus =
                    row.dataset.active === '0';

            } else if (selectedStatus !== '') {

                matchesStatus =
                    row.dataset.status === selectedStatus;

            }

            const visible =
                matchesKeyword && matchesStatus;

            row.hidden = !visible;

            if (visible) {

                visibleCount++;

            }

        });

        const emptyRow = element('filterEmptyRow');

        if (emptyRow) {

            emptyRow.hidden =
                rows.length === 0 || visibleCount > 0;

        }
    }

    search?.addEventListener(
        'input',
        filterVacancies
    );

    statusFilter?.addEventListener(
        'change',
        filterVacancies
    );

    resetButton?.addEventListener('click', function () {

        search.value = '';

        statusFilter.value = '';

        filterVacancies();

    });

    // =====================================================
    // KONFIRMASI ON/OFF DAN ARSIP
    // =====================================================

    document.querySelectorAll('.publication-form')
        .forEach(function (form) {

            form.addEventListener('submit', function (event) {

                const message =
                    form.dataset.confirm ||
                    'Simpan perubahan status lowongan?';

                if (!window.confirm(message)) {

                    event.preventDefault();

                    return;
                }

                form.querySelectorAll(
                    'button[type="submit"]'
                ).forEach(function (button) {

                    button.disabled = true;

                });

            });

        });

    // =====================================================
    // SUBMIT FORM TAMBAH DAN EDIT
    // =====================================================

    const vacancyForm = element('vacancyForm');

    vacancyForm.addEventListener('submit', function () {

        const button = element('vacancySubmitButton');

        button.disabled = true;

        button.textContent = 'Menyimpan...';

    });

    // =====================================================
    // TUTUP MODAL DENGAN KLIK OVERLAY
    // =====================================================

    element('vacancyFormModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {

                window.closeVacancyForm();

            }

        });

    element('vacancyDetailModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {

                window.closeVacancyDetail();

            }

        });

    // =====================================================
    // TOMBOL ESCAPE
    // =====================================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            if (
                element('vacancyFormModal').style.display === 'block'
            ) {

                window.closeVacancyForm();

            } else if (
                element('vacancyDetailModal').style.display === 'block'
            ) {

                window.closeVacancyDetail();

            } else if (mobileQuery.matches) {

                closeMobileSidebar();

            }

        }

    });

    // =====================================================
    // BUKA KEMBALI FORM JIKA VALIDASI GAGAL
    // =====================================================

    if (restoreForm) {

        configureForm(
            restoreForm.mode,
            restoreForm
        );

    }

})();
</script>

</body>

</html>