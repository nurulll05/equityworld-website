
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - MANAJEMEN LOWONGAN PEKERJAAN
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $user->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $hasVacancies = $hasVacancies ?? false;
    $totalVacancies = (int) ($totalVacancies ?? 0);
    $activeVacancies = (int) ($activeVacancies ?? 0);
    $draftVacancies = (int) ($draftVacancies ?? 0);
    $closedVacancies = (int) ($closedVacancies ?? 0);

    $vacancyRows = $vacancyRows ?? collect();

    $vacancyBaseUrl = url('/hrd/programs/vacancies');
@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* SIDEBAR */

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
            min-width: 0;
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

        .main {
            min-height: 100vh;
            margin-left: 245px;
        }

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
            background: transparent;
            color: var(--navy);
            font-size: 23px;
        }

        .page-content {
            max-width: 1600px;
            padding: 25px 29px 35px;
            margin: auto;
        }

        /* WELCOME */

        .welcome {
            min-height: 130px;
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .welcome-date {
            padding: 12px 16px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            background: rgba(255,255,255,.1);
            font-size: 10px;
            white-space: nowrap;
        }

        /* STATISTICS */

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
            transition: .2s;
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

        /* FILTER */

        .filter-row {
            display: flex;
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
            font-size: 10px;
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
            font-size: 10px;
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

            .welcome-date {
                display: none;
            }

            .filter-row {
                flex-direction: column;
            }

            .filter-row .form-control {
                max-width: none;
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
               class="nav-link active">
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
               class="nav-link">
                <span class="nav-icon">▥</span>
                Laporan Data Pelamar
            </a>

        </div>


        <div class="sidebar-footer">

            <details class="sidebar-profile-dropdown">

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
                    aria-label="Buka navigasi"
                    aria-controls="appShell"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div class="breadcrumb">
                    Portal HRD &nbsp;/&nbsp;
                    <strong>Lowongan Pekerjaan</strong>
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
                        Kelola informasi posisi pekerjaan, deskripsi,
                        persyaratan, jenis pekerjaan, batas pendaftaran,
                        dan status publikasi lowongan perusahaan.
                    </p>

                </div>

                <div class="welcome-date">
                    📅 {{ now()->translatedFormat('d F Y') }}
                </div>

            </section>


            {{-- STATISTIK --}}

            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-label">Total Lowongan</div>
                    <div class="stat-number">
                        {{ number_format($totalVacancies, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">
                        Seluruh lowongan tersimpan.
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-label">Published</div>
                    <div class="stat-number">
                        {{ number_format($activeVacancies, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">
                        Lowongan yang masih aktif.
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-label">Draft</div>
                    <div class="stat-number">
                        {{ number_format($draftVacancies, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">
                        Lowongan belum diterbitkan.
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-label">Closed</div>
                    <div class="stat-number">
                        {{ number_format($closedVacancies, 0, ',', '.') }}
                    </div>
                    <div class="stat-description">
                        Lowongan yang telah ditutup.
                    </div>
                </article>

            </section>


            {{-- DAFTAR LOWONGAN --}}

            <section class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">Daftar Lowongan Kerja</div>

                        <div class="card-description">
                            Data lowongan yang dikelola perusahaan.
                        </div>
                    </div>

                    <button
                        type="button"
                        class="button button-orange"
                        onclick="openCreateVacancy()"
                    >
                        + Tambah Lowongan
                    </button>

                </div>


                @if($hasVacancies)

                    <div class="filter-row">

                        <input
                            type="search"
                            id="vacancySearch"
                            class="form-control"
                            placeholder="Cari posisi atau jenis pekerjaan..."
                        >

                        <select
                            id="vacancyStatusFilter"
                            class="form-control"
                            style="max-width:200px"
                        >
                            <option value="">Semua Status</option>
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                            <option value="closed">Closed</option>
                            <option value="archived">Archived</option>
                        </select>

                    </div>


                    <div class="table-wrap">

                        <table class="applicant-table">

                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>POSISI</th>
                                    <th>JENIS PEKERJAAN</th>
                                    <th>BATAS PENDAFTARAN</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>


                            <tbody>

                                @forelse($vacancyRows as $index => $vacancy)

                                    @php

                                        $status = strtolower(
                                            trim((string) ($vacancy->status ?? 'draft'))
                                        );

                                        $statusClass = match($status) {
                                            'published' => 'success',
                                            'closed' => 'danger',
                                            'archived' => 'info',
                                            default => 'warning'
                                        };

                                        $deadline = $vacancy->deadline
                                            ? \Illuminate\Support\Carbon::parse(
                                                $vacancy->deadline
                                            )->format('d M Y')
                                            : 'Tidak ditentukan';

                                    @endphp


                                    <tr class="vacancy-row"
                                        data-status="{{ $status }}">

                                        <td>{{ $index + 1 }}</td>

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

                                        <td>{{ $deadline }}</td>

                                        <td>
                                            <span class="status {{ $statusClass }}">
                                                {{ strtoupper($status) }}
                                            </span>
                                        </td>

                                        <td>

                                            <div style="display:flex;gap:5px;flex-wrap:wrap">

                                                <button
                                                    type="button"
                                                    class="button"
                                                    onclick="showVacancy({{ $vacancy->id }})"
                                                >
                                                    Detail
                                                </button>


                                                @if($status !== 'archived')

                                                    <button
                                                        type="button"
                                                        class="button button-orange"
                                                        onclick="editVacancy({{ $vacancy->id }})"
                                                    >
                                                        Edit
                                                    </button>

                                                @endif


                                                @if($status === 'draft')

                                                    <form
                                                        method="POST"
                                                        action="{{ route('hrd.programs.vacancies.status', $vacancy->id) }}"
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
                                                            onclick="return confirm('Terbitkan lowongan ini?')"
                                                        >
                                                            Terbitkan
                                                        </button>
                                                    </form>


                                                @elseif($status === 'published')

                                                    <form
                                                        method="POST"
                                                        action="{{ route('hrd.programs.vacancies.status', $vacancy->id) }}"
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
                                                            onclick="return confirm('Tutup lowongan ini?')"
                                                        >
                                                            Tutup
                                                        </button>
                                                    </form>


                                                @elseif($status === 'closed')

                                                    <form
                                                        method="POST"
                                                        action="{{ route('hrd.programs.vacancies.status', $vacancy->id) }}"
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
                                                            onclick="return confirm('Arsipkan lowongan ini?')"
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
                                        <td colspan="6">

                                            <div class="empty-state">
                                                <strong>Belum Ada Lowongan</strong>
                                                <p>
                                                    Silakan tambahkan lowongan
                                                    melalui tombol Tambah Lowongan.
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
                        <strong>Tabel Lowongan Belum Tersedia</strong>
                        <p>
                            Periksa migration job_vacancies
                            dan koneksi database.
                        </p>
                    </div>

                @endif

            </section>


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


{{-- =====================================================
     MODAL TAMBAH DAN EDIT LOWONGAN
====================================================== --}}

<div class="modal-overlay" id="vacancyFormModal">

    <div class="modal-card">

        <div class="card-header">

            <div>
                <div class="card-title" id="vacancyFormTitle">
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
            >
                ✕
            </button>

        </div>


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


            <div class="form-grid">

                <div class="form-group form-full">

                    <label>Posisi Pekerjaan *</label>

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


                <div class="form-group">

                    <label>Jenis Pekerjaan *</label>

                    <input
                        type="text"
                        name="employment_type"
                        id="vacancy_employment_type"
                        class="form-control"
                        maxlength="50"
                        placeholder="Contoh: Full Time"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Batas Pendaftaran</label>

                    <input
                        type="date"
                        name="deadline"
                        id="vacancy_deadline"
                        class="form-control"
                    >

                </div>


                <div class="form-group form-full">

                    <label>Deskripsi Pekerjaan *</label>

                    <textarea
                        name="description"
                        id="vacancy_description"
                        class="form-control"
                        placeholder="Jelaskan tanggung jawab dan gambaran pekerjaan..."
                        required
                    ></textarea>

                </div>


                <div class="form-group form-full">

                    <label>Persyaratan Pekerjaan *</label>

                    <textarea
                        name="qualifications"
                        id="vacancy_qualifications"
                        class="form-control"
                        placeholder="Tuliskan kualifikasi dan persyaratan pelamar..."
                        required
                    ></textarea>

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


{{-- =====================================================
     MODAL DETAIL LOWONGAN
====================================================== --}}

<div class="modal-overlay" id="vacancyDetailModal">

    <div class="modal-card">

        <div class="card-header">

            <div>
                <div class="card-title">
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
            >
                ✕
            </button>

        </div>

        <div id="vacancyDetailContent">
            Memuat informasi lowongan...
        </div>

    </div>

</div>


{{-- =====================================================
     JAVASCRIPT
====================================================== --}}

<script>

(function () {

    'use strict';

    const baseUrl = @json($vacancyBaseUrl);


    function element(id) {
        return document.getElementById(id);
    }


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


    // =====================================================
    // SIDEBAR
    // =====================================================

    window.toggleSidebar = function () {

        const shell = element('appShell');

        shell?.classList.toggle('sidebar-open');

    };


    // =====================================================
    // TAMBAH LOWONGAN
    // =====================================================

    window.openCreateVacancy = function () {

        const form = element('vacancyForm');

        const modal = element('vacancyFormModal');

        const method = element('vacancyMethod');

        form.reset();

        form.action = baseUrl;

        method.disabled = true;

        element('vacancyFormTitle').textContent =
            'Tambah Lowongan Pekerjaan';

        element('vacancySubmitButton').textContent =
            'Simpan Lowongan';

        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

    };


    // =====================================================
    // TUTUP FORM
    // =====================================================

    window.closeVacancyForm = function () {

        const modal = element('vacancyFormModal');

        modal.style.display = 'none';

        document.body.style.overflow = '';

    };


    // =====================================================
    // AMBIL DETAIL DARI SERVER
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

            const form = element('vacancyForm');

            const modal = element('vacancyFormModal');

            form.reset();

            form.action =
                `${baseUrl}/${encodeURIComponent(id)}`;

            const method = element('vacancyMethod');

            method.disabled = false;

            method.value = 'PUT';


            element('vacancy_title').value =
                vacancy.title ?? '';

            element('vacancy_employment_type').value =
                vacancy.employment_type ?? '';

            element('vacancy_deadline').value =
                vacancy.deadline ?? '';

            element('vacancy_description').value =
                vacancy.description ?? '';

            element('vacancy_qualifications').value =
                vacancy.qualifications ?? '';


            element('vacancyFormTitle').textContent =
                'Edit Lowongan Pekerjaan';

            element('vacancySubmitButton').textContent =
                'Simpan Perubahan';


            modal.style.display = 'block';

            document.body.style.overflow = 'hidden';

        } catch (error) {

            alert(error.message);

        }

    };


    // =====================================================
    // DETAIL LOWONGAN
    // =====================================================

    window.showVacancy = async function (id) {

        const modal = element('vacancyDetailModal');

        const content = element('vacancyDetailContent');

        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

        content.textContent = 'Memuat informasi lowongan...';

        try {

            const vacancy = await fetchVacancy(id);

            const deadline = vacancy.deadline || 'Tidak ditentukan';

            const fields = [

                ['Posisi Pekerjaan', vacancy.title],

                ['Jenis Pekerjaan', vacancy.employment_type],

                ['Batas Pendaftaran', deadline],

                ['Status Publikasi', vacancy.status],

                ['Deskripsi Pekerjaan', vacancy.description],

                ['Persyaratan Pekerjaan', vacancy.qualifications]

            ];

            let html = '<div class="detail-grid">';

            fields.forEach(function (field) {

                const full = [
                    'Deskripsi Pekerjaan',
                    'Persyaratan Pekerjaan'
                ].includes(field[0]);

                html += `

                    <div class="detail-item ${full ? 'full' : ''}">

                        <strong>${escapeHtml(field[0])}</strong>

                        <p>${escapeHtml(field[1])}</p>

                    </div>

                `;

            });

            html += '</div>';

            content.innerHTML = html;

        } catch (error) {

            content.textContent = error.message;

        }

    };


    // =====================================================
    // TUTUP DETAIL
    // =====================================================

    window.closeVacancyDetail = function () {

        element('vacancyDetailModal').style.display = 'none';

        document.body.style.overflow = '';

    };


    // =====================================================
    // PENCARIAN DAN FILTER
    // =====================================================

    const search = element('vacancySearch');

    const statusFilter = element('vacancyStatusFilter');


    function filterVacancies() {

        const keyword = (
            search?.value || ''
        ).toLowerCase().trim();

        const selectedStatus = (
            statusFilter?.value || ''
        ).toLowerCase();


        document.querySelectorAll('.vacancy-row').forEach(
            function (row) {

                const rowText = row.innerText.toLowerCase();

                const matchesKeyword =
                    rowText.includes(keyword);

                const matchesStatus =
                    !selectedStatus ||
                    row.dataset.status === selectedStatus;


                row.style.display =
                    matchesKeyword && matchesStatus
                        ? ''
                        : 'none';

            }
        );

    }


    search?.addEventListener('input', filterVacancies);

    statusFilter?.addEventListener('change', filterVacancies);


    // =====================================================
    // SUBMIT FORM
    // =====================================================

    const vacancyForm = element('vacancyForm');

    vacancyForm?.addEventListener('submit', function () {

        const button = element('vacancySubmitButton');

        button.disabled = true;

        button.textContent = 'Menyimpan...';

    });


    // =====================================================
    // MODAL OVERLAY
    // =====================================================

    document.addEventListener('click', function (event) {

        if (event.target === element('vacancyFormModal')) {
            window.closeVacancyForm();
        }

        if (event.target === element('vacancyDetailModal')) {
            window.closeVacancyDetail();
        }

    });


    // =====================================================
    // ESCAPE KEY
    // =====================================================

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            window.closeVacancyForm();

            window.closeVacancyDetail();

            element('appShell')?.classList.remove('sidebar-open');

        }

    });


    // =====================================================
    // MOBILE SIDEBAR
    // =====================================================

    document.addEventListener('click', function (event) {

        const shell = element('appShell');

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

})();

</script>

</body>
</html>