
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
    <script src="https://cdn.tailwindcss.com"></script>

    <title>Lowongan Pekerjaan | Equityworld Futures</title>

    <style>
        .sidebar-content { scrollbar-width: none; -ms-overflow-style: none; }
        .sidebar-content::-webkit-scrollbar { display: none; width: 0; height: 0; }
        .sidebar-profile-trigger::-webkit-details-marker { display: none; }
        .sidebar-profile-trigger::marker { content: ""; }
        .sidebar-profile-dropdown[open] .sidebar-profile-chevron { transform: rotate(180deg); }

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

<body class="min-h-screen overflow-x-hidden bg-[#f5f7fb] text-[#172b45]">

<div class="app-shell min-h-screen bg-slate-50" id="appShell">

    {{-- SIDEBAR --}}

    <aside class="sidebar fixed inset-y-0 left-0 z-[100] flex h-screen w-[250px] min-w-[250px] -translate-x-full flex-col bg-[#0b203c] text-[#dce6f4] shadow-[4px_0_18px_rgba(11,32,60,0.08)] transition-transform duration-300 ease-in-out lg:translate-x-0" id="hrdSidebar">

        {{-- BRAND PERUSAHAAN --}}

        <div class="flex min-h-[88px] items-center gap-3 border-b border-[#e8edf4] bg-white px-5">

            <img
                src="{{ asset('images/logo-ewf-transparent.png') }}"
                alt="Logo Equityworld Futures"
                class="block h-12 w-12 shrink-0 object-contain"
            >

            <div>

                <div class="text-[13px] font-extrabold leading-[1.5] text-[#102b50]">
                    PT. Equityworld Futures
                </div>

                <div class="mt-1 text-[9px] text-[#8793a5]">
                    HRD & Recruitment Portal
                </div>

            </div>

        </div>


        {{-- MENU NAVIGASI --}}

        <nav class="sidebar-content min-h-0 flex-1 overflow-y-auto px-3 py-[19px]" aria-label="Navigasi HRD">

            {{-- MENU UTAMA --}}

            <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
                MENU UTAMA
            </div>

            <a
                href="{{ route('hrd.dashboard') }}"
                class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs('hrd.dashboard') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
                @if(request()->routeIs('hrd.dashboard'))
                    aria-current="page"
                @endif
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></svg></span>
                <span>Dashboard</span>
            </a>


            {{-- MANAJEMEN PROGRAM --}}

            <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
                MANAJEMEN PROGRAM
            </div>

            <a
                href="{{ route('hrd.programs.internship.index') }}"
                class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs('hrd.programs.internship.*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/><path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"/></svg></span>
                <span>Program Magang</span>
            </a>

            <a
                href="{{ route('hrd.programs.vacancies.index') }}"
                class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs('hrd.programs.vacancies.*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4V2m8 2V2M3 9h18M7 13h4m-4 3h7"/></svg></span>
                <span>Lowongan Pekerjaan</span>
            </a>


            {{-- DATA PENDAFTARAN --}}

            <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
                DATA PENDAFTARAN
            </div>

            <a
                href="{{ route('hrd.applicants.internship.index') }}"
                class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs('hrd.applicants.internship.*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><circle cx="9" cy="7" r="3"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1a5.5 5.5 0 0 1 5.5 5.5V20z"/><path d="M16 4.5a3 3 0 0 1 0 5.8M17 13a5 5 0 0 1 3.5 4.8V20"/></svg></span>
                <span>Pendaftar Magang</span>

                @if(isset($internshipCount) && $internshipCount !== null)
                    <span class="ml-auto rounded-[5px] bg-[#f7941d]/20 px-[7px] py-1 text-[9px] font-bold text-[#ffc77d]">
                        {{ number_format($internshipCount, 0, ',', '.') }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('hrd.applicants.staff.index') }}"
                class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs('hrd.applicants.staff.*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><circle cx="9" cy="7" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1z"/><path d="m16 11 2 2 4-4"/></svg></span>
                <span>Pelamar Kerja</span>

                @if(isset($staffCount) && $staffCount !== null)
                    <span class="ml-auto rounded-[5px] bg-[#f7941d]/20 px-[7px] py-1 text-[9px] font-bold text-[#ffc77d]">
                        {{ number_format($staffCount, 0, ',', '.') }}
                    </span>
                @endif
            </a>


            {{-- PROSES SELEKSI --}}

            <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
                PROSES SELEKSI
            </div>

            {{-- Diaktifkan setelah SelectionController dan route tersedia. --}}

            <div
                class="nav-disabled flex min-h-[43px] cursor-not-allowed items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#71839d] opacity-55"
                title="Modul seleksi sedang dalam tahap integrasi"
                aria-disabled="true"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18M8 13h3m-3 4h7"/></svg></span>
                <span>Jadwal dan Hasil Seleksi</span>
            </div>


            {{-- PELAPORAN --}}

            <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
                PELAPORAN
            </div>

            {{-- Diaktifkan setelah ReportController dan route tersedia. --}}

            <div
                class="nav-disabled flex min-h-[43px] cursor-not-allowed items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#71839d] opacity-55"
                title="Modul laporan sedang dalam tahap integrasi"
                aria-disabled="true"
            >
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M4 19V5m0 14h17"/><rect x="7" y="11" width="3" height="5" rx=".5"/><rect x="13" y="7" width="3" height="9" rx=".5"/><rect x="19" y="3" width="2" height="13" rx=".5"/></svg></span>
                <span>Laporan Data Pelamar</span>
            </div>

        </nav>


        {{-- PROFIL DAN LOGOUT --}}

        <div class="shrink-0 border-t border-[#e8edf4] bg-white p-[15px]">

            <details class="sidebar-profile-dropdown relative w-full">

                <summary class="sidebar-profile-trigger flex w-full cursor-pointer list-none items-center gap-[9px]">

                    <div class="grid h-[35px] w-[35px] shrink-0 place-items-center rounded-full bg-[#f7941d] font-extrabold text-white">
                        {{ $avatar }}
                    </div>

                    <div class="min-w-0 flex-1">

                        <div class="profile-name overflow-hidden text-ellipsis whitespace-nowrap text-[11px] font-bold text-[#102b50]">
                            {{ $displayName }}
                        </div>

                        <div class="profile-role mt-1 text-[9px] text-[#8793a5]">
                            Human Resource Department
                        </div>

                    </div>

                    <span class="sidebar-profile-chevron ml-auto flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-50 text-orange-600 transition-colors duration-200 hover:bg-orange-100">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </span>

                </summary>

                <div class="absolute bottom-[calc(100%+10px)] left-0 right-0 z-[110] rounded-xl border border-slate-200 bg-white p-3 shadow-[0_12px_30px_rgba(15,23,42,0.16)]">
                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="m-0"
                    >
                        @csrf

                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border-0 bg-[#fff1f0] p-[10px] text-[11px] font-bold text-[#c0392b] transition-colors hover:bg-red-100">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <path d="M16 17l5-5-5-5"/>
                                <path d="M21 12H9"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </details>

        </div>

    </aside>

    <button type="button" id="sidebarBackdrop"
        class="hidden fixed inset-0 z-[90] bg-[#0b203c]/55 backdrop-blur-[1px] lg:hidden"
        aria-label="Tutup navigasi" onclick="toggleSidebar()"></button>

    {{-- MAIN CONTENT --}}

    <main id="hrdMain"
    class="main min-h-screen min-w-0 w-full transition-all duration-300
           lg:ml-[250px] lg:w-[calc(100%-250px)]">

        <header class="topbar sticky top-0 z-50 flex min-h-[72px] items-center justify-between gap-3 border-b border-[#e8edf4] bg-white px-4 sm:px-6 lg:px-[30px]">

            <div class="topbar-left flex min-w-0 items-center gap-3">

                <button
                    type="button"
                    class="mobile-toggle inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-transparent text-[#102b50] transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#f7941d]"
                    onclick="toggleSidebar()"
                    aria-label="Buka navigasi"
                    aria-controls="appShell"
                    aria-expanded="false"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="breadcrumb truncate text-xs text-slate-500">
                    Portal HRD &nbsp;/&nbsp;
                    <strong>Lowongan Pekerjaan</strong>
                </div>

            </div>


            <div class="profile flex shrink-0 items-center gap-2 border-l border-slate-200 pl-3 sm:gap-3 sm:pl-4">

                <div class="profile-avatar grid h-[34px] w-[34px] place-items-center rounded-lg bg-[#102b50] font-extrabold text-white">{{ $avatar }}</div>

                <div class="hidden min-w-0 sm:block">
                    <div class="max-w-[150px] truncate text-[11px] font-semibold text-[#102b50]">{{ $displayName }}</div>
                    <div class="mt-1 text-[10px] text-slate-500">Human Resources</div>
                </div>

            </div>

        </header>


        <div class="page-content mx-auto w-full max-w-[1650px] px-3 pb-7 pt-5 sm:px-5 lg:px-[30px] lg:pt-[27px]">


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

                <div class="card-header flex-wrap">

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

    function closeMobileSidebar() {
        const shell = element('appShell');
        const sidebar = element('hrdSidebar');
        const backdrop = element('sidebarBackdrop');
        const toggle = document.querySelector('.mobile-toggle');
        shell?.classList.remove('sidebar-open');
        sidebar?.classList.add('-translate-x-full');
        sidebar?.classList.remove('translate-x-0');
        backdrop?.classList.add('hidden');
        toggle?.setAttribute('aria-expanded', 'false');
    }

    window.toggleSidebar = function () {
        const shell = element('appShell');
        const sidebar = element('hrdSidebar');
        const main = element('hrdMain');
        const backdrop = element('sidebarBackdrop');
        const toggle = document.querySelector('.mobile-toggle');

        if (!shell || !sidebar || !main) return;

        if (window.innerWidth < 1024) {
            const opening = !shell.classList.contains('sidebar-open');

            shell.classList.toggle('sidebar-open', opening);
            sidebar.classList.toggle('-translate-x-full', !opening);
            sidebar.classList.toggle('translate-x-0', opening);

            backdrop?.classList.toggle('hidden', !opening);
            toggle?.setAttribute('aria-expanded', opening ? 'true' : 'false');

        } else {
            const collapsing = !shell.classList.contains('sidebar-collapsed');

            shell.classList.toggle('sidebar-collapsed', collapsing);

            sidebar.classList.toggle('lg:translate-x-0', !collapsing);
            sidebar.classList.toggle('lg:-translate-x-full', collapsing);

            main.classList.toggle('lg:ml-0', collapsing);
            main.classList.toggle('lg:ml-[250px]', !collapsing);

            main.classList.toggle('lg:w-full', collapsing);
            main.classList.toggle('lg:w-[calc(100%-250px)]', !collapsing);

            toggle?.setAttribute('aria-expanded', collapsing ? 'false' : 'true');
        }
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

            closeMobileSidebar();
        }

    });


    // =====================================================
    // MOBILE SIDEBAR
    // =====================================================

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024) {
            closeMobileSidebar();
            const collapsed = element('appShell')?.classList.contains('sidebar-collapsed');
            const sidebar = element('hrdSidebar');
            const main = element('hrdMain');
            sidebar?.classList.toggle('lg:translate-x-0', !collapsed);
            sidebar?.classList.toggle('lg:-translate-x-full', !!collapsed);
            main?.classList.toggle('lg:ml-0', !!collapsed);
            main?.classList.toggle('lg:ml-[250px]', !collapsed);
        } else {
            const isOpen = element('appShell')?.classList.contains('sidebar-open');
            if (!isOpen) {
                element('hrdSidebar')?.classList.add('-translate-x-full');
                element('hrdSidebar')?.classList.remove('translate-x-0');
            }
        }
    });

    document.addEventListener('click', function (event) {

        const shell = element('appShell');

        if (
            shell &&
            window.innerWidth < 1024 &&
            shell.classList.contains('sidebar-open') &&
            !event.target.closest('.sidebar') &&
            !event.target.closest('.mobile-toggle')
        ) {

            closeMobileSidebar();
        }

    });

})();

</script>

</body>
</html>