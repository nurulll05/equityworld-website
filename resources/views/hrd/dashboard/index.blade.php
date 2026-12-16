
@php
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD HRD - EQUITYWORLD FUTURES
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $displayName ?? ($user->name ?? 'HRD');

    $avatar = $avatar ?? strtoupper(substr($displayName, 0, 1));

    $today = $today ?? now()->translatedFormat('d F Y');

    /*
    |--------------------------------------------------------------------------
    | DATA KPI
    |--------------------------------------------------------------------------
    */

    $homeTotal = max(0, (int) ($totalApplications ?? 0));

    $homeAccepted = min(
        $homeTotal,
        max(0, (int) ($passedApplications ?? 0))
    );

    $homeRemaining = max(0, $homeTotal - $homeAccepted);

    $homeRejected = min(
        $homeRemaining,
        max(0, (int) ($totalRejected ?? $rejectedApplications ?? 0))
    );

    $homeRemaining -= $homeRejected;

    $homeProcess = min(
        $homeRemaining,
        max(0, (int) ($totalInProcess ?? $inProcessApplications ?? 0))
    );

    $homeOther = max(0, $homeRemaining - $homeProcess);

    $homeDenominator = max(1, $homeTotal);

    /*
    |--------------------------------------------------------------------------
    | RINGKASAN HRD
    |--------------------------------------------------------------------------
    */

    $programCount = isset($totalInternshipPrograms)
        ? (int) $totalInternshipPrograms
        : (isset($totalPrograms) ? (int) $totalPrograms : null);

    $vacancyCount = isset($totalVacancies)
        ? (int) $totalVacancies
        : (isset($activeVacancies) ? (int) $activeVacancies : null);

    $internshipCount = isset($totalInternshipApplications)
        ? (int) $totalInternshipApplications
        : (isset($totalInternship) ? (int) $totalInternship : null);

    $staffCount = isset($totalStaffApplications)
        ? (int) $totalStaffApplications
        : (isset($totalStaff) ? (int) $totalStaff : null);

    /*
    |--------------------------------------------------------------------------
    | DONUT CHART
    |--------------------------------------------------------------------------
    */

    $homeAcceptedEnd = ($homeAccepted / $homeDenominator) * 360;

    $homeProcessEnd = $homeAcceptedEnd
        + (($homeProcess / $homeDenominator) * 360);

    $homeRejectedEnd = $homeProcessEnd
        + (($homeRejected / $homeDenominator) * 360);

    $homeDonut = $homeTotal > 0
        ? "conic-gradient(
            #16865b 0deg {$homeAcceptedEnd}deg,
            #f7941d {$homeAcceptedEnd}deg {$homeProcessEnd}deg,
            #dc3545 {$homeProcessEnd}deg {$homeRejectedEnd}deg,
            #dbe3ed {$homeRejectedEnd}deg 360deg
        )"
        : "#e8edf4";

    $homeAcceptedRate = round(
        ($homeAccepted / $homeDenominator) * 100,
        1
    );

    $homeProcessRate = round(
        ($homeProcess / $homeDenominator) * 100,
        1
    );

    $homeRejectedRate = round(
        ($homeRejected / $homeDenominator) * 100,
        1
    );

    $homeOtherRate = round(
        ($homeOther / $homeDenominator) * 100,
        1
    );

    /*
    |--------------------------------------------------------------------------
    | PERBANDINGAN STAFF DAN MAGANG
    |--------------------------------------------------------------------------
    */

    $homeComparison = collect($recruitmentTypeComparison ?? []);

    $homeComparisonMax = max(
        1,
        (int) $homeComparison->max(function ($item) {
            return (int) ($item['applicants'] ?? 0);
        })
    );

    /*
    |--------------------------------------------------------------------------
    | DATA PELAMAR TERBARU
    |--------------------------------------------------------------------------
    */

    $homeApplicants = collect($applicantRows ?? []);

    $homeInsights = collect($executiveInsights ?? []);

/*
|--------------------------------------------------------------------------
| PERHITUNGAN GRAFIK DASHBOARD
|--------------------------------------------------------------------------
*/

$homeMonths = collect($chartMonths ?? [])->values();

// Cari nilai tertinggi dari seluruh data
$homeMaxValue = (int) $homeMonths->max(function ($month) {
    return max(
        (int) ($month['total'] ?? 0),
        (int) ($month['passed'] ?? 0)
    );
});

// Skala grafik
$homeChartScale = max(
    4,
    (int) (ceil($homeMaxValue / 4) * 4)
);

// Area grafik
$plotLeft = 70;
$plotRight = 720;
$plotTop = 40;
$plotBottom = 235;
$plotHeight = $plotBottom - $plotTop;

$homeMonthCount = max(
    1,
    $homeMonths->count() - 1
);

// Hitung posisi setiap titik
$homeChartPoints = $homeMonths->map(
    function ($month, $index) use (
        $homeChartScale,
        $homeMonthCount,
        $homeMonths,
        $plotLeft,
        $plotRight,
        $plotBottom,
        $plotHeight
    ) {

        $x = $homeMonths->count() <= 1
            ? ($plotLeft + $plotRight) / 2
            : $plotLeft + (
                $index * ($plotRight - $plotLeft)
                / $homeMonthCount
            );

        $total = max(
            0,
            (int) ($month['total'] ?? 0)
        );

        $passed = max(
            0,
            (int) ($month['passed'] ?? 0)
        );

        $totalY = $plotBottom -
            (($total / $homeChartScale) * $plotHeight);

        $passedY = $plotBottom -
            (($passed / $homeChartScale) * $plotHeight);

        return [
            'x' => round($x, 1),
            'totalY' => round($totalY, 1),
            'passedY' => round($passedY, 1),
            'label' => $month['label'] ?? '-',
            'total' => $total,
            'passed' => $passed,
        ];
    }
);

// Garis total pendaftar
$homeTotalPoints = $homeChartPoints
    ->map(fn ($point) => $point['x'] . ',' . $point['totalY'])
    ->implode(' ');

// Garis pelamar diterima
$homePassedPoints = $homeChartPoints
    ->map(fn ($point) => $point['x'] . ',' . $point['passedY'])
    ->implode(' ');

// Angka pada sumbu vertikal
$homeYAxisTicks = collect(range(0, 4))->map(
    function ($step) use (
        $homeChartScale,
        $plotBottom,
        $plotHeight
    ) {

        $ratio = $step / 4;

        return [
            'value' => (int) round(
                $homeChartScale * $ratio
            ),
            'y' => round(
                $plotBottom - ($ratio * $plotHeight),
                1
            ),
        ];
    }
);

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta
        name="description"
        content="Dashboard HRD Equityworld Futures"
    >

    <meta name="robots" content="noindex, nofollow">

    <title>Dashboard HRD | Equityworld Futures</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* CSS minimal untuk perilaku state, pseudo-element, dan scrollbar yang tidak praktis diganti utility class. */
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .welcome h1 { margin-bottom: 10px; font-size: clamp(21px,2vw,27px); font-weight: 800; }
        .welcome p { max-width: 650px; color: #d0dced; font-size: 11px; line-height: 1.8; }
        .donut-hole strong { color: #102b50; font-size: 29px; }
        .donut-hole span { margin-top: 4px; color: #64748b; font-size: 10px; }
        .status-row strong { color: #102b50; white-space: nowrap; }
        .applicant-table th { padding: 12px; background: #f7f9fc; color: #64748b; text-align: left; font-size: 9px; font-weight: 800; white-space: nowrap; }
        .applicant-table td { padding: 13px 12px; border-bottom: 1px solid #e8edf4; color: #53647a; font-size: 10px; }
        .applicant-table tr:last-child td { border-bottom: 0; }
        .footer strong { color: #102b50; }
        html { scroll-behavior: smooth; }
        body { font-family: Inter, "Segoe UI", Arial, sans-serif; }
        .sidebar-content { scrollbar-width: none; -ms-overflow-style: none; }
        .sidebar-content::-webkit-scrollbar { display: none; }
        .sidebar-profile-trigger::-webkit-details-marker { display: none; }
        .sidebar-profile-trigger::marker { content: ""; }
        .sidebar-profile-dropdown[open] .sidebar-profile-chevron { transform: rotate(180deg); }
        .welcome::before, .welcome::after {
            content: ""; position: absolute; border: 1px solid rgba(255,255,255,.09); border-radius: 9999px;
        }
        .welcome::after { width: 250px; height: 250px; right: 50px; top: -130px; }
        .welcome::before { width: 170px; height: 170px; right: 10px; bottom: -110px; }
        
            /* =====================================================
            SIDEBAR RESPONSIVE
            ===================================================== */

            /* DESKTOP: SIDEBAR TERBUKA SECARA DEFAULT */

            .sidebar {
                transform: translateX(0);
            }

            .app-shell.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            .app-shell.sidebar-collapsed .main {
                width: 100%;
                margin-left: 0;
            }

            /* OVERLAY */

            .sidebar-overlay {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            .app-shell.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .app-shell.sidebar-open .sidebar-overlay {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            /* RESPONSIVE */

            @media (max-width: 1350px) {
                .stats-grid {
                    grid-template-columns: repeat(3,minmax(0,1fr));
                }
            }

            @media (max-width: 1100px) {
                .content-grid {
                    grid-template-columns: 1fr;
                }
            }

            /* MOBILE */

            @media (max-width: 760px) {

                .sidebar {
                    transform: translateX(-100%);
                }

                .app-shell.sidebar-open .sidebar {
                    transform: translateX(0);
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
                    min-height: 64px;
                    padding-left: 15px;
                    padding-right: 15px;
                }

                .agenda-button,
                .profile-name,
                .profile-role,
                .welcome-date {
                    display: none;
                }

                .page-content {
                    padding: 18px 14px 26px;
                }

                .welcome {
                    min-height: 150px;
                    padding: 22px;
                }

                .welcome h1 {
                    font-size: 20px;
                }

                .stats-grid {
                    grid-template-columns: repeat(2,minmax(0,1fr));
                    gap: 10px;
                }

                .stat-card {
                    min-height: 145px;
                    padding: 14px;
                }

                .stat-number {
                    font-size: 24px;
                }

                .footer {
                    flex-direction: column;
                }

            }
        @media (max-width: 420px) {
            .stats-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .stat-label { font-size: 9px; }
            .card { padding: 15px; }
            .section-heading { align-items: flex-start; }
            .breadcrumb { font-size: 10px; }
        }
    </style>

</head>

<body class="min-h-screen overflow-x-hidden bg-[#f5f7fb] text-[#172b45] text-[13px]">

<div class="app-shell relative min-h-screen w-full" id="appShell">

    {{-- =====================================================
         SIDEBAR HRD
    ====================================================== --}}

    <aside class="sidebar fixed inset-y-0 left-0 z-[100] flex h-screen w-[250px] min-w-[250px] flex-col bg-[#0b203c] text-[#dce6f4] shadow-[4px_0_18px_rgba(11,32,60,0.08)] transition-transform duration-300 ease-in-out" id="hrdSidebar">

        {{-- BRAND PERUSAHAAN --}}

        <div class="flex min-h-[88px] items-center gap-3 border-b border-white/10 bg-[#0b203c] px-5">

            <img
                src="{{ asset('images/logo-ewf-transparent.png') }}"
                alt="Logo Equityworld Futures"
                class="block h-12 w-12 shrink-0 object-contain"
            >

            <div>

                <div class="text-[13px] font-extrabold leading-[1.5] text-white">
                    PT. Equityworld Futures
                </div>

                <div class="mt-1 text-[9px] text-[#aabbd0]">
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

                @if($internshipCount !== null)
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

                @if($staffCount !== null)
                    <span class="ml-auto rounded-[5px] bg-[#f7941d]/20 px-[7px] py-1 text-[9px] font-bold text-[#ffc77d]">
                        {{ number_format($staffCount, 0, ',', '.') }}
                    </span>
                @endif
            </a>
            
        {{-- PROSES SELEKSI --}}

        <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
            PROSES SELEKSI
        </div>

        <a
            href="{{ route('hrd.selection.schedule') }}"
            class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('hrd.selection.schedule*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
        >
            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center">
                ▦
            </span>

            <span>Jadwal Seleksi</span>
        </a>

        {{-- PELAPORAN --}}

        <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">
            PELAPORAN
        </div>

        <a
            href="{{ route('hrd.reports.index') }}"
            class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] text-[#c2d0e2] transition-all duration-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('hrd.reports.*') ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : '' }}"
        >
            <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center">
                ▥
            </span>

            <span>Laporan Data Pelamar</span>
        </a>

        {{-- PROFIL DAN LOGOUT --}}

        <div class="shrink-0 border-t border-white/10 bg-[#0b203c] p-[15px]">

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


    {{-- OVERLAY MOBILE --}}

    <div
        class="sidebar-overlay invisible fixed inset-0 z-[90] block bg-[rgba(11,32,60,0.55)] opacity-0 transition-all duration-200"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="main ml-[250px] min-w-0 w-[calc(100%-250px)]" id="mainContent">


        {{-- TOPBAR --}}

        <header class="topbar sticky top-0 z-50 flex min-h-[72px] items-center justify-between border-b border-[#e8edf4] bg-white px-[30px]">

            <div class="flex min-w-0 items-center gap-[14px]">

                <button
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-transparent text-[23px] text-[#102b50] transition-colors hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#f7941d]"
                    type="button"
                    id="mobileToggle"
                    aria-label="Buka navigasi"
                    aria-controls="hrdSidebar"
                    aria-expanded="false"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-6 w-6" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="breadcrumb text-[11px] text-[#8793a5]">

                    Portal HRD &nbsp;/&nbsp;

                    <strong>Dashboard</strong>

                </div>

            </div>


            <div class="flex items-center gap-[10px]">
                
                <div class="ml-2 flex items-center gap-[9px] border-l border-[#e8edf4] pl-4">

                    <div class="grid h-9 w-9 place-items-center rounded-[9px] bg-[#102b50] font-extrabold text-white">
                        {{ $avatar }}
                    </div>

                    <div class="profile-info">

                        <div class="text-[10px] font-bold">
                            {{ $displayName }}
                        </div>

                        <div class="mt-[3px] text-[9px] text-[#8793a5]">
                            Human Resources
                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- =================================================
             KONTEN DASHBOARD
        ================================================== --}}

        <div class="page-content mx-auto w-full max-w-[1650px] px-[30px] pb-[35px] pt-[27px]">


            {{-- NOTIFIKASI --}}

            @if(session('success'))

                <div class="mb-[18px] rounded-lg px-4 py-[13px] text-[11px] leading-[1.6] border border-green-200 bg-[#e9f8ef] text-green-800">
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="mb-[18px] rounded-lg px-4 py-[13px] text-[11px] leading-[1.6] border border-red-200 bg-[#fff1f0] text-[#b42318]">
                    {{ session('error') }}
                </div>

            @endif


            {{-- WELCOME --}}

            <section class="welcome relative mb-[27px] flex min-h-[145px] items-center justify-between gap-5 overflow-hidden rounded-[13px] bg-gradient-to-r from-[#102b50] to-[#183c68] px-[30px] py-[27px] text-white">

                <div class="relative z-[1]">

                    <div class="mb-3 text-[10px] font-extrabold uppercase tracking-[1px] text-[#ffbd70]">
                        HUMAN RESOURCE & RECRUITMENT MANAGEMENT
                    </div>

                    <h1 class="welcome-title">
                        Selamat Datang, {{ $displayName }}.
                    </h1>

                    <p class="welcome-description">
                        Pantau program magang, lowongan pekerjaan,
                        pendaftaran, dan proses seleksi melalui
                        Dashboard HRD Equityworld Futures.
                    </p>

                </div>

                <div class="welcome-date relative z-[1] whitespace-nowrap rounded-[9px] border border-white/15 bg-white/10 px-[17px] py-[13px] text-[10px] text-white">
                    📅 &nbsp; {{ $today }}
                </div>

            </section>


            {{-- =================================================
                 A. RINGKASAN KPI
            ================================================== --}}

            <section id="ringkasan">

                <div class="mb-[15px] flex items-center justify-between gap-3">

                    <div>

                        <div class="text-[14px] font-extrabold text-[#102b50]">
                            Ringkasan Aktivitas HRD
                        </div>

                        <div class="mt-[5px] text-[10px] leading-[1.6] text-[#8793a5]">
                            Informasi program dan proses rekrutmen perusahaan.
                        </div>

                    </div>

                    <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                        HRD OVERVIEW
                    </span>

                </div>


                <div class="stats-grid mb-[25px] grid grid-cols-5 gap-[15px]">


                    {{-- PROGRAM MAGANG --}}

                    <a
                        href="{{ route('hrd.programs.internship.index') }}"
                        class="stat-card block min-h-[160px] min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[19px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] transition-all duration-200 hover:-translate-y-[3px] hover:border-[#d4dfed] hover:shadow-[0_8px_22px_rgba(16,43,80,0.08)]"
                    >

                        <div class="mb-[17px] flex items-center justify-between gap-2">

                            <span class="stat-label text-[10px] font-semibold leading-[1.5] text-[#78879a]">
                                Program Magang
                            </span>

                            <div class="grid h-[37px] w-[37px] shrink-0 place-items-center rounded-[10px] text-[17px] bg-[#f0eaff] text-[#7957bd]">
                                ▤
                            </div>

                        </div>

                        <div class="stat-number my-[7px] overflow-wrap-anywhere text-[29px] font-extrabold text-[#102b50]">
                            {{ $programCount !== null
                                ? number_format($programCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="text-[9px] leading-[1.6] text-[#9aa4b2]">
                            Total program magang yang dikelola HRD.
                        </div>

                    </a>


                    {{-- LOWONGAN PEKERJAAN --}}

                    <a
                        href="{{ route('hrd.programs.vacancies.index') }}"
                        class="stat-card block min-h-[160px] min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[19px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] transition-all duration-200 hover:-translate-y-[3px] hover:border-[#d4dfed] hover:shadow-[0_8px_22px_rgba(16,43,80,0.08)]"
                    >

                        <div class="mb-[17px] flex items-center justify-between gap-2">

                            <span class="stat-label text-[10px] font-semibold leading-[1.5] text-[#78879a]">
                                Lowongan Pekerjaan
                            </span>

                            <div class="grid h-[37px] w-[37px] shrink-0 place-items-center rounded-[10px] text-[17px] bg-[#eaf2ff] text-[#3975c6]">
                                ▣
                            </div>

                        </div>

                        <div class="stat-number my-[7px] overflow-wrap-anywhere text-[29px] font-extrabold text-[#102b50]">
                            {{ $vacancyCount !== null
                                ? number_format($vacancyCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="text-[9px] leading-[1.6] text-[#9aa4b2]">
                            Total lowongan pekerjaan yang tersimpan.
                        </div>

                    </a>


                    {{-- PENDAFTAR MAGANG --}}

                    <a
                        href="{{ route('hrd.applicants.internship.index') }}"
                        class="stat-card block min-h-[160px] min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[19px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] transition-all duration-200 hover:-translate-y-[3px] hover:border-[#d4dfed] hover:shadow-[0_8px_22px_rgba(16,43,80,0.08)]"
                    >

                        <div class="mb-[17px] flex items-center justify-between gap-2">

                            <span class="stat-label text-[10px] font-semibold leading-[1.5] text-[#78879a]">
                                Pendaftar Magang
                            </span>

                            <div class="grid h-[37px] w-[37px] shrink-0 place-items-center rounded-[10px] text-[17px] bg-[#fff0dc] text-[#e88918]">
                                ♙
                            </div>

                        </div>

                        <div class="stat-number my-[7px] overflow-wrap-anywhere text-[29px] font-extrabold text-[#102b50]">
                            {{ $internshipCount !== null
                                ? number_format($internshipCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="text-[9px] leading-[1.6] text-[#9aa4b2]">
                            Total calon peserta magang.
                        </div>

                    </a>


                    {{-- PELAMAR STAFF --}}

                    <a
                        href="{{ route('hrd.applicants.staff.index') }}"
                        class="stat-card block min-h-[160px] min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[19px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] transition-all duration-200 hover:-translate-y-[3px] hover:border-[#d4dfed] hover:shadow-[0_8px_22px_rgba(16,43,80,0.08)]"
                    >

                        <div class="mb-[17px] flex items-center justify-between gap-2">

                            <span class="stat-label text-[10px] font-semibold leading-[1.5] text-[#78879a]">
                                Pelamar Staff
                            </span>

                            <div class="grid h-[37px] w-[37px] shrink-0 place-items-center rounded-[10px] text-[17px] bg-[#e5f6ee] text-[#16865b]">
                                ♧
                            </div>

                        </div>

                        <div class="stat-number my-[7px] overflow-wrap-anywhere text-[29px] font-extrabold text-[#102b50]">
                            {{ $staffCount !== null
                                ? number_format($staffCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="text-[9px] leading-[1.6] text-[#9aa4b2]">
                            Total pelamar posisi pekerjaan.
                        </div>

                    </a>


                    {{-- DALAM PROSES SELEKSI --}}

                    <div class="stat-card block min-h-[160px] min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[19px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] transition-all duration-200 hover:-translate-y-[3px] hover:border-[#d4dfed] hover:shadow-[0_8px_22px_rgba(16,43,80,0.08)]">

                        <div class="mb-[17px] flex items-center justify-between gap-2">

                            <span class="stat-label text-[10px] font-semibold leading-[1.5] text-[#78879a]">
                                Dalam Proses Seleksi
                            </span>

                            <div class="grid h-[37px] w-[37px] shrink-0 place-items-center rounded-[10px] text-[17px] bg-[#fff0dc] text-[#e88918]">
                                ◷
                            </div>

                        </div>

                        <div class="stat-number my-[7px] overflow-wrap-anywhere text-[29px] font-extrabold text-[#102b50]">
                            {{ number_format($homeProcess, 0, ',', '.') }}
                        </div>

                        <div class="text-[9px] leading-[1.6] text-[#9aa4b2]">
                            Pendaftar yang belum memperoleh keputusan akhir.
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                 B. GRAFIK DAN DISTRIBUSI STATUS
            ================================================== --}}

            <section class="content-grid mb-[22px] grid grid-cols-[minmax(0,1.65fr)_minmax(310px,1fr)] gap-[18px]">


                {{-- GRAFIK PENDAFTARAN --}}

                <article class="card min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[21px] shadow-[0_3px_12px_rgba(16,43,80,0.025)]" id="grafik">

                    <div class="mb-5 flex items-start justify-between gap-3">

                        <div>

                            <div class="text-[13px] font-extrabold text-[#102b50]">
                                Tren Pendaftaran dan Penerimaan
                            </div>

                            <div class="mt-[6px] text-[10px] leading-[1.6] text-[#8793a5]">
                                Perkembangan jumlah pendaftar dan pelamar
                                diterima selama enam bulan terakhir.
                            </div>

                        </div>

                        <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                            6 BULAN TERAKHIR
                        </span>

                    </div>


                    <div class="mb-[15px] flex flex-wrap gap-[18px] text-[10px] text-[#7f8da0]">

                        <div class="inline-flex items-center gap-[7px]">

                            <span
                                class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                style="background:#f7941d"
                            ></span>

                            Total Pendaftar

                        </div>

                        <div class="inline-flex items-center gap-[7px]">

                            <span
                                class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                style="background:#102b50"
                            ></span>

                            Diterima

                        </div>

                    </div>


                    @if($homeMonths->isNotEmpty())

                        <div class="w-full overflow-hidden">

                            
                            <svg
                                viewBox="0 0 760 315"
                                class="w-full"
                                role="img"
                                aria-label="Grafik jumlah pendaftar dan pelamar diterima selama enam bulan"
                            >

                                {{-- GARIS GRID DAN ANGKA SUMBU Y --}}

                                @foreach($homeYAxisTicks as $tick)

                                    <line
                                        x1="70"
                                        y1="{{ $tick['y'] }}"
                                        x2="720"
                                        y2="{{ $tick['y'] }}"
                                        stroke="#e8edf4"
                                        stroke-width="1"
                                    />

                                    <text
                                        x="55"
                                        y="{{ $tick['y'] + 4 }}"
                                        text-anchor="end"
                                        font-size="12"
                                        fill="#64748b"
                                    >
                                        {{ $tick['value'] }}
                                    </text>

                                @endforeach

                                {{-- GARIS DASAR --}}

                                <line
                                    x1="70"
                                    y1="235"
                                    x2="720"
                                    y2="235"
                                    stroke="#cbd5e1"
                                    stroke-width="1.5"
                                />

                                {{-- GARIS TOTAL PENDAFTAR --}}

                                @if($homeChartPoints->isNotEmpty())

                                    <polyline
                                        points="{{ $homeTotalPoints }}"
                                        fill="none"
                                        stroke="#f7941d"
                                        stroke-width="4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    {{-- GARIS PELAMAR DITERIMA --}}

                                    <polyline
                                        points="{{ $homePassedPoints }}"
                                        fill="none"
                                        stroke="#102b50"
                                        stroke-width="4"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                    {{-- TITIK DAN ANGKA SETIAP BULAN --}}

                                    @foreach($homeChartPoints as $point)

                                        {{-- TITIK PENDAFTAR --}}

                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['totalY'] }}"
                                            r="5"
                                            fill="#f7941d"
                                            stroke="white"
                                            stroke-width="2"
                                        />

                                        {{-- ANGKA PENDAFTAR --}}

                                        <text
                                            x="{{ $point['x'] }}"
                                            y="{{ max(18, $point['totalY'] - 13) }}"
                                            text-anchor="middle"
                                            font-size="12"
                                            font-weight="bold"
                                            fill="#e88918"
                                        >
                                            {{ $point['total'] }}
                                        </text>

                                        {{-- TITIK DITERIMA --}}

                                        <circle
                                            cx="{{ $point['x'] }}"
                                            cy="{{ $point['passedY'] }}"
                                            r="5"
                                            fill="#102b50"
                                            stroke="white"
                                            stroke-width="2"
                                        />

                                        {{-- ANGKA DITERIMA --}}

                                        <text
                                            x="{{ $point['x'] }}"
                                            y="{{ min(258, $point['passedY'] + 19) }}"
                                            text-anchor="middle"
                                            font-size="12"
                                            font-weight="bold"
                                            fill="#102b50"
                                        >
                                            {{ $point['passed'] }}
                                        </text>

                                        {{-- LABEL BULAN --}}

                                        <text
                                            x="{{ $point['x'] }}"
                                            y="285"
                                            text-anchor="middle"
                                            font-size="10"
                                            fill="#64748b"
                                        >
                                            {{ $point['label'] }}
                                        </text>

                                    @endforeach

                                @endif

                            </svg>

                        </div>

                    @else

                        <div class="rounded-[9px] border border-dashed border-[#dce3ed] bg-[#f8f9fc] px-[15px] py-9 text-center">

                            <strong>
                                Belum Ada Data Grafik
                            </strong>

                            <p>
                                Grafik akan muncul setelah data pendaftaran tersedia.
                            </p>

                        </div>

                    @endif


                    <div class="mt-[17px] text-[9px] leading-[1.6] text-[#98a4b3]">
                        Sumber data: job_applications.
                    </div>

                </article>


                {{-- DISTRIBUSI STATUS --}}

                <article class="card min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[21px] shadow-[0_3px_12px_rgba(16,43,80,0.025)]">

                    <div class="mb-5 flex items-start justify-between gap-3">

                        <div>

                            <div class="text-[13px] font-extrabold text-[#102b50]">
                                Distribusi Status Seleksi
                            </div>

                            <div class="mt-[6px] text-[10px] leading-[1.6] text-[#8793a5]">
                                Komposisi hasil proses rekrutmen.
                            </div>

                        </div>

                        <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                            STATUS DISTRIBUTION
                        </span>

                    </div>


                    <div class="flex justify-center py-[18px] pb-6">

                        <div
                            class="flex h-[190px] w-[190px] max-w-full items-center justify-center rounded-full"
                            role="img"
                            aria-label="Diagram distribusi status pelamar"
                            style="background:{{ $homeDonut }}"
                        >

                            <div class="flex h-[116px] w-[116px] flex-col items-center justify-center rounded-full bg-white">

                                <strong>
                                    {{ number_format($homeTotal, 0, ',', '.') }}
                                </strong>

                                <span>
                                    Total Pelamar
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="grid gap-[15px]">

                        <div class="flex items-center justify-between gap-[10px] text-[10px]">

                            <span class="inline-flex items-center gap-[7px]">

                                <span
                                    class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                    style="background:#16865b"
                                ></span>

                                Diterima

                            </span>

                            <strong>
                                {{ number_format($homeAccepted, 0, ',', '.') }}
                                ({{ $homeAcceptedRate }}%)
                            </strong>

                        </div>


                        <div class="flex items-center justify-between gap-[10px] text-[10px]">

                            <span class="inline-flex items-center gap-[7px]">

                                <span
                                    class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                    style="background:#f7941d"
                                ></span>

                                Dalam Proses

                            </span>

                            <strong>
                                {{ number_format($homeProcess, 0, ',', '.') }}
                                ({{ $homeProcessRate }}%)
                            </strong>

                        </div>


                        <div class="flex items-center justify-between gap-[10px] text-[10px]">

                            <span class="inline-flex items-center gap-[7px]">

                                <span
                                    class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                    style="background:#dc3545"
                                ></span>

                                Ditolak

                            </span>

                            <strong>
                                {{ number_format($homeRejected, 0, ',', '.') }}
                                ({{ $homeRejectedRate }}%)
                            </strong>

                        </div>


                        <div class="flex items-center justify-between gap-[10px] text-[10px]">

                            <span class="inline-flex items-center gap-[7px]">

                                <span
                                    class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                                    style="background:#dbe3ed"
                                ></span>

                                Lainnya

                            </span>

                            <strong>
                                {{ number_format($homeOther, 0, ',', '.') }}
                                ({{ $homeOtherRate }}%)
                            </strong>

                        </div>

                    </div>


                    <div class="mt-[17px] text-[9px] leading-[1.6] text-[#98a4b3]">
                        Distribusi menggunakan keseluruhan data lamaran.
                    </div>

                </article>

            </section>


            {{-- =================================================
                 C. PERBANDINGAN STAFF DAN MAGANG
            ================================================== --}}

            <section class="card min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[21px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] mb-[22px]">

                <div class="mb-5 flex items-start justify-between gap-3">

                    <div>

                        <div class="text-[13px] font-extrabold text-[#102b50]">
                            Perbandingan Rekrutmen Staff dan Magang
                        </div>

                        <div class="mt-[6px] text-[10px] leading-[1.6] text-[#8793a5]">
                            Perbandingan jumlah pendaftar dan penerimaan
                            berdasarkan jenis pendaftaran.
                        </div>

                    </div>

                    <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                        RECRUITMENT COMPARISON
                    </span>

                </div>


                <div class="mb-[15px] flex flex-wrap gap-[18px] text-[10px] text-[#7f8da0]">

                    <div class="inline-flex items-center gap-[7px]">

                        <span
                            class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                            style="background:#f7941d"
                        ></span>

                        Pendaftar

                    </div>

                    <div class="inline-flex items-center gap-[7px]">

                        <span
                            class="h-[9px] w-[9px] shrink-0 rounded-[3px]"
                            style="background:#102b50"
                        ></span>

                        Diterima

                    </div>

                </div>


                @forelse($homeComparison as $comparison)

                    @php

                        $comparisonApplicants = max(
                            0,
                            (int) ($comparison['applicants'] ?? 0)
                        );

                        $comparisonAccepted = max(
                            0,
                            (int) ($comparison['accepted'] ?? 0)
                        );

                        $applicantWidth = min(
                            100,
                            ($comparisonApplicants / $homeComparisonMax) * 100
                        );

                        $acceptedWidth = min(
                            100,
                            ($comparisonAccepted / $homeComparisonMax) * 100
                        );

                    @endphp


                    <div class="my-[25px]">

                        <div class="mb-[13px] flex items-center justify-between gap-[10px] text-[11px]">

                            <strong>
                                {{ $comparison['label'] ?? 'Tidak diketahui' }}
                            </strong>

                            <strong>
                                {{ number_format($comparisonApplicants, 0, ',', '.') }}
                                Pendaftar
                            </strong>

                        </div>


                        <div class="mb-[7px] text-[9px] text-[#8b98a9]">
                            Pendaftar:
                            {{ number_format($comparisonApplicants, 0, ',', '.') }}
                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-[#e8edf4]">

                            <div
                                class="h-full rounded-full transition-[width] duration-300 bg-[#f7941d]"
                                style="width:{{ $applicantWidth }}%"
                            ></div>

                        </div>


                        <div class="mb-[7px] text-[9px] text-[#8b98a9]" style="margin-top:12px">
                            Diterima:
                            {{ number_format($comparisonAccepted, 0, ',', '.') }}
                        </div>

                        <div class="h-3 overflow-hidden rounded-full bg-[#e8edf4]">

                            <div
                                class="h-full rounded-full transition-[width] duration-300 bg-[#102b50]"
                                style="width:{{ $acceptedWidth }}%"
                            ></div>

                        </div>

                    </div>

                @empty

                    <div class="rounded-[9px] border border-dashed border-[#dce3ed] bg-[#f8f9fc] px-[15px] py-9 text-center">

                        <strong>
                            Belum Ada Data Perbandingan
                        </strong>

                        <p>
                            Data Staff dan Magang akan ditampilkan
                            setelah data pendaftaran tersedia.
                        </p>

                    </div>

                @endforelse


                <div class="mt-[17px] text-[9px] leading-[1.6] text-[#98a4b3]">
                    Sumber data: job_applications berdasarkan job_type.
                </div>

            </section>


            {{-- =================================================
                 D. PELAMAR TERBARU
            ================================================== --}}

            <section class="card min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[21px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] mb-[22px]">

                <div class="mb-5 flex items-start justify-between gap-3">

                    <div>

                        <div class="text-[13px] font-extrabold text-[#102b50]">
                            Pendaftaran Terbaru
                        </div>

                        <div class="mt-[6px] text-[10px] leading-[1.6] text-[#8793a5]">
                            Ringkasan delapan data pendaftaran terakhir.
                        </div>

                    </div>

                    <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                        RECENT APPLICATIONS
                    </span>

                </div>


                @if($homeApplicants->isNotEmpty())

                    <div class="w-full overflow-x-auto">

                        <table class="w-full min-w-[620px] border-collapse">

                            <thead>

                                <tr>
                                    <th>Nama Pelamar</th>
                                    <th>Jenis Pendaftaran</th>
                                    <th>Posisi</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($homeApplicants as $applicant)

                                    @php

                                        $statusLabel = data_get(
                                            $applicant,
                                            'status.label',
                                            'Belum ditinjau'
                                        );

                                        $statusClass = data_get(
                                            $applicant,
                                            'status.class',
                                            'neutral'
                                        );

                                        $allowedStatusClasses = [
                                            'success',
                                            'danger',
                                            'warning',
                                            'info',
                                            'neutral',
                                        ];

                                        if (!in_array(
                                            $statusClass,
                                            $allowedStatusClasses,
                                            true
                                        )) {
                                            $statusClass = 'neutral';
                                        }

                                    @endphp

                                    <tr>

                                        <td>
                                            <span class="font-bold text-[#102b50]">
                                                {{ data_get($applicant, 'name', '-') }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ data_get($applicant, 'type', '-') }}
                                        </td>

                                        <td>
                                            {{ data_get($applicant, 'position', '-') }}
                                        </td>

                                        <td>
                                            
                                        <span class="inline-flex items-center rounded-[5px] px-2 py-[5px] text-[9px] font-bold {{ [
                                            'success' => 'bg-[#e5f6ee] text-[#16865b]',
                                            'danger' => 'bg-[#fff1f0] text-[#c0392b]',
                                            'warning' => 'bg-[#fff5df] text-[#b7791f]',
                                            'info' => 'bg-[#eaf2ff] text-[#3975c6]',
                                            'neutral' => 'bg-[#edf1f6] text-slate-500',
                                        ][$statusClass] ?? 'bg-[#edf1f6] text-slate-500' }}">
                                            {{ $statusLabel }}
                                        </span>

                                        </td>

                                        <td>
                                            {{ data_get($applicant, 'date', '-') }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="rounded-[9px] border border-dashed border-[#dce3ed] bg-[#f8f9fc] px-[15px] py-9 text-center">

                        <strong>
                            Belum Ada Pendaftaran
                        </strong>

                        <p>
                            Data pelamar terbaru akan muncul setelah
                            pendaftaran masuk.
                        </p>

                    </div>

                @endif

            </section>


            {{-- =================================================
                 E. EXECUTIVE INSIGHTS
            ================================================== --}}

            @if($homeInsights->isNotEmpty())

                <section class="card min-w-0 rounded-[11px] border border-[#e8edf4] bg-white p-[21px] shadow-[0_3px_12px_rgba(16,43,80,0.025)] mb-[22px]">

                    <div class="mb-5 flex items-start justify-between gap-3">

                        <div>

                            <div class="text-[13px] font-extrabold text-white">
                                Informasi dan Rekomendasi HRD
                            </div>

                            <div class="mt-[6px] text-[10px] leading-[1.6] text-[#aabbd0]">
                                Ringkasan kondisi dan hal yang perlu diperhatikan.
                            </div>

                        </div>

                        <span class="whitespace-nowrap text-[9px] font-extrabold tracking-[0.3px] text-[#e88918]">
                            EXECUTIVE INSIGHTS
                        </span>

                    </div>


                    <div class="grid gap-[11px]">

                        @foreach($homeInsights as $insight)

                            @php

                                $insightType = $insight['type'] ?? 'info';

                                $insightIcon = [
                                    'warning' => '!',
                                    'success' => '✓',
                                    'info' => 'i',
                                ][$insightType] ?? 'i';

                            @endphp

                            <div class="flex items-start gap-[11px] rounded-[9px] border border-[#e8edf4] bg-white p-[13px]">

                                <div class="grid h-[30px] w-[30px] shrink-0 place-items-center rounded-lg {{ ['warning' => 'bg-[#fff1df] text-amber-600', 'success' => 'bg-[#e5f6ee] text-[#16865b]', 'info' => 'bg-[#eaf2ff] text-[#3975c6]'][$insightType] ?? 'bg-[#eaf2ff] text-[#3975c6]' }}">
                                    {{ $insightIcon }}
                                </div>

                                <div>

                                    <div class="mb-[5px] text-[11px] font-extrabold text-[#102b50]">
                                        {{ $insight['title'] ?? 'Informasi HRD' }}
                                    </div>

                                    <div class="text-[10px] leading-[1.6] text-[#78879a]">
                                        {{ $insight['description'] ?? '-' }}
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @endif


            {{-- =================================================
                 FOOTER
            ================================================== --}}

            <footer class="footer flex justify-between gap-3 rounded-[9px] bg-[#eaf1ff] px-[18px] py-[15px] text-[9px] leading-[1.7] text-[#627895]">

                <div>

                    <strong>PT. Equityworld Futures</strong>

                    <br>

                    Human Resource & Recruitment Management

                </div>

                <div>

                    Dashboard HRD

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

    if (!shell || !toggle || !sidebar) return;

    function updateAccessibility() {

        const expanded = mobileQuery.matches
            ? shell.classList.contains('sidebar-open')
            : !shell.classList.contains('sidebar-collapsed');

        toggle.setAttribute('aria-expanded', String(expanded));

        toggle.setAttribute(
            'aria-label',
            expanded ? 'Tutup navigasi' : 'Buka navigasi'
        );

    }

    function closeMobileSidebar() {

        shell.classList.remove('sidebar-open');

        updateAccessibility();

    }

    // BURGER MENU

    toggle.addEventListener('click', function () {

        if (mobileQuery.matches) {

            shell.classList.toggle('sidebar-open');

        } else {

            shell.classList.toggle('sidebar-collapsed');

        }

        updateAccessibility();

    });

    // OVERLAY MOBILE

    overlay?.addEventListener('click', function () {

        if (mobileQuery.matches) {
            closeMobileSidebar();
        }

    });

    // NAVIGASI

    sidebar.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            // Desktop tidak perlu menyembunyikan sidebar.
            if (mobileQuery.matches) {
                closeMobileSidebar();
            }

        });

    });

    // TOMBOL ESCAPE

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' && mobileQuery.matches) {
            closeMobileSidebar();
        }

    });

    // PERUBAHAN UKURAN LAYAR

    mobileQuery.addEventListener('change', function () {

        shell.classList.remove(
            'sidebar-open',
            'sidebar-collapsed'
        );

        updateAccessibility();

    });

    // KETIKA HALAMAN DIBUKA KEMBALI

    window.addEventListener('pageshow', function () {

        shell.classList.remove(
            'sidebar-open',
            'sidebar-collapsed'
        );

        updateAccessibility();

    });

    updateAccessibility();

})();
</script>

</body>
</html>