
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
    | DATA GRAFIK
    |--------------------------------------------------------------------------
    */

    $homeMonths = collect($chartMonths ?? [])->values();

    $homeChartMax = max(
        1,
        (int) $homeMonths->max(function ($month) {
            return (int) ($month['total'] ?? 0);
        })
    );

    $homeMonthCount = max(1, $homeMonths->count() - 1);

    $homeChartPoints = $homeMonths->map(
        function ($month, $index) use (
            $homeChartMax,
            $homeMonthCount,
            $homeMonths
        ) {
            $x = $homeMonths->count() <= 1
                ? 300
                : 42 + ($index * 516 / $homeMonthCount);

            $total = max(0, (int) ($month['total'] ?? 0));

            $passed = max(0, (int) ($month['passed'] ?? 0));

            $totalY = 190 - (($total / $homeChartMax) * 140);

            $passedY = 190 - (($passed / $homeChartMax) * 140);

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

    $homeTotalPoints = $homeChartPoints
        ->map(fn ($point) => $point['x'] . ',' . $point['totalY'])
        ->implode(' ');

    $homePassedPoints = $homeChartPoints
        ->map(fn ($point) => $point['x'] . ',' . $point['passedY'])
        ->implode(' ');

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

    <style>

        /* =====================================================
           GLOBAL
        ====================================================== */

        :root {
            --navy: #102b50;
            --navy-dark: #0b203c;
            --navy-light: #183b68;

            --orange: #f7941d;
            --orange-dark: #e7830b;
            --orange-light: #fff1df;

            --bg: #f5f7fb;
            --white: #ffffff;

            --text: #172b45;
            --muted: #8793a5;

            --border: #e8edf4;

            --green: #16865b;
            --red: #dc3545;
            --blue: #3975c6;

            --sidebar-width: 250px;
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
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =====================================================
           APP LAYOUT
        ====================================================== */

        .app-shell {
            min-height: 100vh;
            width: 100%;
        }

        /* =====================================================
           SIDEBAR
        ====================================================== */

        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy-dark);
            color: #dce6f4;

            display: flex;
            flex-direction: column;

            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;

            z-index: 100;

            box-shadow: 4px 0 18px rgba(11, 32, 60, .08);
        }

        /* =====================================================
           BRAND
        ====================================================== */

        .brand {
            min-height: 88px;

            display: flex;
            align-items: center;

            padding: 0 20px;
            gap: 12px;

            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-logo {
            width: 48px;
            height: 48px;

            object-fit: contain;

            display: block;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 13px;
            font-weight: 800;
            line-height: 1.5;
            color: white;
        }

        .brand-sub {
            font-size: 9px;
            color: #aabbd0;
            margin-top: 4px;
        }

        /* =====================================================
           SIDEBAR MENU
        ====================================================== */

        .sidebar-content {
            padding: 19px 12px;
            flex: 1;
            overflow-y: auto;
            min-height: 0;
        }

        .menu-heading {
            color: #8296b2;

            font-size: 9px;
            font-weight: 800;

            letter-spacing: 1px;

            padding: 17px 11px 9px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 11px;

            min-height: 43px;

            padding: 10px 12px;

            border-radius: 8px;

            color: #c2d0e2;
            font-size: 11px;

            margin-bottom: 5px;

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

            box-shadow: 0 5px 15px rgba(247,148,29,.2);
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-left: auto;

            background: rgba(247,148,29,.2);
            color: #ffc77d;

            border-radius: 5px;

            padding: 4px 7px;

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

            min-height: 43px;
            padding: 10px 12px;

            border-radius: 8px;

            color: #71839d;
            font-size: 11px;

            opacity: .55;
            cursor: not-allowed;
        }

        /* =====================================================
           SIDEBAR PROFILE
        ====================================================== */

        .sidebar-footer {
            padding: 15px;
            border-top: 1px solid rgba(255,255,255,.09);
            flex-shrink: 0;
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
            width: 35px;
            height: 35px;

            border-radius: 50%;

            background: var(--orange);
            color: white;

            display: grid;
            place-items: center;

            font-weight: 800;
            flex-shrink: 0;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            font-size: 11px;
            color: white;
            font-weight: 700;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user-role {
            color: #91a5bf;
            font-size: 9px;
            margin-top: 4px;
        }

        .sidebar-profile-chevron {
            margin-left: auto;
            font-size: 12px;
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

            z-index: 110;

            padding: 12px;

            background: white;

            border: 1px solid #e2e8f0;
            border-radius: 12px;

            box-shadow: 0 12px 30px rgba(15,23,42,.16);
        }

        .sidebar-profile-heading {
            display: flex;
            flex-direction: column;
            gap: 5px;

            padding: 4px 5px 12px;

            color: var(--navy);
            font-size: 11px;
        }

        .sidebar-profile-heading span {
            color: #64748b;
            font-size: 10px;
            overflow-wrap: anywhere;
        }

        .sidebar-logout-form {
            margin: 0;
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

        /* =====================================================
           MAIN CONTENT
        ====================================================== */

        .main {
            width: calc(100% - var(--sidebar-width));
            min-width: 0;
            margin-left: var(--sidebar-width);
        }

        /* =====================================================
           TOPBAR
        ====================================================== */

        .topbar {
            min-height: 72px;

            background: white;
            border-bottom: 1px solid var(--border);

            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 0 30px;

            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb strong {
            color: var(--navy);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            padding: 10px 14px;

            border-radius: 8px;
            border: 1px solid var(--border);

            background: white;
            color: var(--navy);

            font-size: 10px;
            font-weight: 700;
        }

        .button-orange {
            background: var(--orange);
            border-color: var(--orange);
            color: white;
        }

        .button-orange:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-left: 8px;
            padding-left: 16px;

            border-left: 1px solid var(--border);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;

            border-radius: 9px;

            display: grid;
            place-items: center;

            color: white;
            background: var(--navy);

            font-weight: 800;
        }

        .profile-name {
            font-size: 10px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 9px;
            color: var(--muted);
            margin-top: 3px;
        }

        .mobile-toggle {
            display: none;

            border: 0;
            background: none;

            font-size: 23px;
            color: var(--navy);
        }

        /* =====================================================
           PAGE CONTENT
        ====================================================== */

        .page-content {
            width: 100%;
            max-width: 1650px;

            margin: auto;

            padding: 27px 30px 35px;
        }

        /* =====================================================
           ALERT
        ====================================================== */

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;

            font-size: 11px;
            line-height: 1.6;
        }

        .alert-success {
            background: #e9f8ef;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fff1f0;
            color: #b42318;
            border: 1px solid #fecaca;
        }

        /* =====================================================
           WELCOME
        ====================================================== */

        .welcome {
            min-height: 145px;

            border-radius: 13px;

            padding: 27px 30px;

            background: linear-gradient(
                115deg,
                #102b50,
                #183c68
            );

            color: white;

            position: relative;
            overflow: hidden;

            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 20px;

            margin-bottom: 27px;
        }

        .welcome::after {
            content: "";

            position: absolute;

            width: 250px;
            height: 250px;

            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;

            right: 50px;
            top: -130px;
        }

        .welcome::before {
            content: "";

            position: absolute;

            width: 170px;
            height: 170px;

            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;

            right: 10px;
            bottom: -110px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-label {
            color: #ffbd70;

            font-size: 10px;
            font-weight: 800;

            text-transform: uppercase;
            letter-spacing: 1px;

            margin-bottom: 12px;
        }

        .welcome h1 {
            font-size: clamp(21px, 2vw, 27px);
            margin-bottom: 10px;
            font-weight: 800;
        }

        .welcome p {
            color: #d0dced;
            font-size: 11px;
            line-height: 1.8;
            max-width: 650px;
        }

        .welcome-date {
            background: rgba(255,255,255,.1);

            border: 1px solid rgba(255,255,255,.15);
            border-radius: 9px;

            padding: 13px 17px;

            font-size: 10px;
            color: white;

            position: relative;
            z-index: 1;

            white-space: nowrap;
        }

        /* =====================================================
           SECTION HEADING
        ====================================================== */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 12px;
            margin-bottom: 15px;
        }

        .section-title {
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 10px;
            margin-top: 5px;
            line-height: 1.6;
        }

        .period-label {
            font-size: 9px;
            color: #e88918;
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: .3px;
        }

        /* =====================================================
           KPI CARDS
        ====================================================== */

        .stats-grid {
            display: grid;

            grid-template-columns: repeat(5, minmax(0, 1fr));

            gap: 15px;

            margin-bottom: 25px;
        }

        .stat-card {
            display: block;

            background: white;

            border: 1px solid var(--border);
            border-radius: 11px;

            padding: 19px;

            min-width: 0;
            min-height: 160px;

            box-shadow: 0 3px 12px rgba(16,43,80,.025);

            transition: .2s ease;
        }

        a.stat-card:hover {
            transform: translateY(-3px);
            border-color: #d4dfed;

            box-shadow: 0 8px 22px rgba(16,43,80,.08);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 8px;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 37px;
            height: 37px;

            border-radius: 10px;

            display: grid;
            place-items: center;

            font-size: 17px;
            flex-shrink: 0;
        }

        .icon-orange {
            color: #e88918;
            background: #fff0dc;
        }

        .icon-blue {
            color: #3975c6;
            background: #eaf2ff;
        }

        .icon-green {
            color: #16865b;
            background: #e5f6ee;
        }

        .icon-purple {
            color: #7957bd;
            background: #f0eaff;
        }

        .stat-label {
            color: #78879a;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.5;
        }

        .stat-number {
            color: var(--navy);
            font-size: 29px;
            font-weight: 800;

            margin: 7px 0;

            overflow-wrap: anywhere;
        }

        .stat-description {
            color: #9aa4b2;
            font-size: 9px;
            line-height: 1.6;
        }

        /* =====================================================
           CONTENT GRID
        ====================================================== */

        .content-grid {
            display: grid;

            grid-template-columns:
                minmax(0, 1.65fr)
                minmax(310px, 1fr);

            gap: 18px;

            margin-bottom: 22px;
        }

        .card {
            background: white;

            border: 1px solid var(--border);
            border-radius: 11px;

            padding: 21px;

            min-width: 0;

            box-shadow: 0 3px 12px rgba(16,43,80,.025);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;

            gap: 12px;
            margin-bottom: 20px;
        }

        .card-title {
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
        }

        .card-description {
            color: var(--muted);
            font-size: 10px;

            margin-top: 6px;
            line-height: 1.6;
        }

        .page-section {
            margin-bottom: 22px;
        }

        /* =====================================================
           CHART LEGEND
        ====================================================== */

        .chart-legend {
            display: flex;
            flex-wrap: wrap;

            gap: 18px;

            margin-bottom: 15px;

            font-size: 10px;
            color: #7f8da0;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .legend-dot {
            width: 9px;
            height: 9px;

            border-radius: 3px;
            flex-shrink: 0;
        }

        .chart-note {
            font-size: 9px;
            color: #98a4b3;

            margin-top: 17px;
            line-height: 1.6;
        }

        .chart-container {
            width: 100%;
            overflow: hidden;
        }

        .chart-container svg {
            width: 100%;
            height: auto;
            display: block;
        }

        /* =====================================================
           DONUT CHART
        ====================================================== */

        .donut-wrapper {
            display: flex;
            justify-content: center;

            padding: 18px 0 24px;
        }

        .donut-chart {
            width: 190px;
            height: 190px;

            max-width: 100%;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .donut-hole {
            width: 116px;
            height: 116px;

            border-radius: 50%;

            background: white;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        .donut-hole strong {
            font-size: 29px;
            color: var(--navy);
        }

        .donut-hole span {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        .status-list {
            display: grid;
            gap: 15px;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 10px;

            font-size: 10px;
        }

        .status-row strong {
            color: var(--navy);
            white-space: nowrap;
        }

        /* =====================================================
           COMPARISON CHART
        ====================================================== */

        .comparison-item {
            margin: 25px 0;
        }

        .comparison-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;

            gap: 10px;

            margin-bottom: 13px;

            font-size: 11px;
        }

        .comparison-heading strong:first-child {
            color: var(--navy);
        }

        .comparison-heading strong:last-child {
            color: #64748b;
        }

        .comparison-label {
            color: #8b98a9;
            font-size: 9px;
            margin-bottom: 7px;
        }

        .comparison-track {
            height: 12px;

            background: #e8edf4;
            border-radius: 20px;

            overflow: hidden;
        }

        .comparison-fill {
            height: 100%;
            border-radius: 20px;
            transition: width .3s;
        }

        .comparison-fill.applicants {
            background: var(--orange);
        }

        .comparison-fill.accepted {
            background: var(--navy);
        }

        /* =====================================================
           EXECUTIVE INSIGHTS
        ====================================================== */

        .insight-list {
            display: grid;
            gap: 11px;
        }

        .insight-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;

            padding: 13px;

            border: 1px solid var(--border);
            border-radius: 9px;

            background: #fff;
        }

        .insight-icon {
            width: 30px;
            height: 30px;

            border-radius: 8px;

            display: grid;
            place-items: center;

            flex-shrink: 0;
        }

        .insight-icon.warning {
            background: #fff1df;
            color: #d97706;
        }

        .insight-icon.success {
            background: #e5f6ee;
            color: #16865b;
        }

        .insight-icon.info {
            background: #eaf2ff;
            color: #3975c6;
        }

        .insight-title {
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .insight-description {
            color: #78879a;
            font-size: 10px;
            line-height: 1.6;
        }

        /* =====================================================
           RECENT APPLICANTS TABLE
        ====================================================== */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .applicant-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 620px;
        }

        .applicant-table th {
            text-align: left;

            background: #f7f9fc;

            color: #64748b;

            padding: 12px;

            font-size: 9px;
            font-weight: 800;

            white-space: nowrap;
        }

        .applicant-table td {
            padding: 13px 12px;

            border-bottom: 1px solid var(--border);

            color: #53647a;

            font-size: 10px;
        }

        .applicant-table tr:last-child td {
            border-bottom: 0;
        }

        .applicant-name {
            color: var(--navy);
            font-weight: 700;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;

            padding: 5px 8px;

            border-radius: 5px;

            font-size: 9px;
            font-weight: 700;
        }

        .status-badge.success {
            color: #16865b;
            background: #e5f6ee;
        }

        .status-badge.danger {
            color: #c0392b;
            background: #fff1f0;
        }

        .status-badge.warning {
            color: #b7791f;
            background: #fff5df;
        }

        .status-badge.info {
            color: #3975c6;
            background: #eaf2ff;
        }

        .status-badge.neutral {
            color: #64748b;
            background: #edf1f6;
        }

        /* =====================================================
           EMPTY STATE
        ====================================================== */

        .empty-state {
            text-align: center;

            padding: 36px 15px;

            background: #f8f9fc;

            border: 1px dashed #dce3ed;
            border-radius: 9px;
        }

        .empty-state strong {
            display: block;

            color: var(--navy);
            font-size: 12px;

            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        /* =====================================================
           FOOTER
        ====================================================== */

        .footer {
            background: #eaf1ff;

            border-radius: 9px;

            padding: 15px 18px;

            display: flex;
            justify-content: space-between;

            gap: 12px;

            color: #627895;
            font-size: 9px;
            line-height: 1.7;
        }

        .footer strong {
            color: var(--navy);
        }

        /* =====================================================
           MOBILE OVERLAY
        ====================================================== */

        .sidebar-overlay {
            display: none;
        }

        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 1350px) {

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

        }

        @media (max-width: 1100px) {

            .content-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 760px) {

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

                background: rgba(11,32,60,.55);

                z-index: 90;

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
                padding: 0 15px;
                min-height: 64px;
            }

            .topbar-actions .agenda-button {
                display: none;
            }

            .profile-name,
            .profile-role {
                display: none;
            }

            .page-content {
                padding: 18px 14px 26px;
            }

            .welcome {
                padding: 22px;
                min-height: 150px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .welcome-date {
                display: none;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
                min-height: 145px;
            }

            .stat-number {
                font-size: 24px;
            }

            .footer {
                flex-direction: column;
            }

        }

        @media (max-width: 420px) {

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-label {
                font-size: 9px;
            }

            .card {
                padding: 15px;
            }

            .section-heading {
                align-items: flex-start;
            }

            .breadcrumb {
                font-size: 10px;
            }

        }

    </style>

</head>

<body>

<div class="app-shell" id="appShell">

    {{-- =====================================================
         SIDEBAR HRD
    ====================================================== --}}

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

        <nav class="sidebar-content" aria-label="Navigasi HRD">

            {{-- MENU UTAMA --}}

            <div class="menu-heading">
                MENU UTAMA
            </div>

            <a
                href="{{ route('hrd.dashboard') }}"
                class="nav-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}"
                @if(request()->routeIs('hrd.dashboard'))
                    aria-current="page"
                @endif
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

                @if($internshipCount !== null)
                    <span class="nav-badge">
                        {{ number_format($internshipCount, 0, ',', '.') }}
                    </span>
                @endif
            </a>

            <a
                href="{{ route('hrd.applicants.staff.index') }}"
                class="nav-link {{ request()->routeIs('hrd.applicants.staff.*') ? 'active' : '' }}"
            >
                <span class="nav-icon">♧</span>
                <span>Pelamar Kerja</span>

                @if($staffCount !== null)
                    <span class="nav-badge">
                        {{ number_format($staffCount, 0, ',', '.') }}
                    </span>
                @endif
            </a>


            {{-- PROSES SELEKSI --}}

            <div class="menu-heading">
                PROSES SELEKSI
            </div>

            {{-- Diaktifkan setelah SelectionController dan route tersedia. --}}

            <div
                class="nav-disabled"
                title="Modul seleksi sedang dalam tahap integrasi"
                aria-disabled="true"
            >
                <span class="nav-icon">▦</span>
                <span>Jadwal dan Hasil Seleksi</span>
            </div>


            {{-- PELAPORAN --}}

            <div class="menu-heading">
                PELAPORAN
            </div>

            {{-- Diaktifkan setelah ReportController dan route tersedia. --}}

            <div
                class="nav-disabled"
                title="Modul laporan sedang dalam tahap integrasi"
                aria-disabled="true"
            >
                <span class="nav-icon">▥</span>
                <span>Laporan Data Pelamar</span>
            </div>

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
                        ▾
                    </span>

                </summary>


                <div class="sidebar-profile-panel">

                    <div class="sidebar-profile-heading">

                        <strong>Akun HRD</strong>

                        <span>{{ $displayName }}</span>

                    </div>

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="sidebar-logout-form"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="logout-button"
                        >
                            ↪ &nbsp; Keluar dari Dashboard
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

    <main class="main" id="mainContent">


        {{-- TOPBAR --}}

        <header class="topbar">

            <div class="topbar-left">

                <button
                    class="mobile-toggle"
                    type="button"
                    id="mobileToggle"
                    aria-label="Buka navigasi"
                    aria-controls="hrdSidebar"
                    aria-expanded="false"
                >
                    ☰
                </button>

                <div class="breadcrumb">

                    Portal HRD &nbsp;/&nbsp;

                    <strong>Dashboard</strong>

                </div>

            </div>


            <div class="topbar-actions">

                {{-- Agenda akan diaktifkan setelah modul seleksi tersedia. --}}

                <button
                    type="button"
                    class="button button-orange agenda-button"
                    disabled
                    title="Modul seleksi sedang dalam tahap integrasi"
                >
                    ▦ &nbsp; Agenda Seleksi
                </button>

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

            </div>

        </header>


        {{-- =================================================
             KONTEN DASHBOARD
        ================================================== --}}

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


            {{-- WELCOME --}}

            <section class="welcome">

                <div class="welcome-content">

                    <div class="welcome-label">
                        HUMAN RESOURCE & RECRUITMENT MANAGEMENT
                    </div>

                    <h1>
                        Selamat Datang, {{ $displayName }}.
                    </h1>

                    <p>
                        Pantau program magang, lowongan pekerjaan,
                        pendaftaran, dan proses seleksi melalui
                        Dashboard HRD Equityworld Futures.
                    </p>

                </div>

                <div class="welcome-date">
                    📅 &nbsp; {{ $today }}
                </div>

            </section>


            {{-- =================================================
                 A. RINGKASAN KPI
            ================================================== --}}

            <section id="ringkasan">

                <div class="section-heading">

                    <div>

                        <div class="section-title">
                            Ringkasan Aktivitas HRD
                        </div>

                        <div class="section-subtitle">
                            Informasi program dan proses rekrutmen perusahaan.
                        </div>

                    </div>

                    <span class="period-label">
                        HRD OVERVIEW
                    </span>

                </div>


                <div class="stats-grid">


                    {{-- PROGRAM MAGANG --}}

                    <a
                        href="{{ route('hrd.programs.internship.index') }}"
                        class="stat-card"
                    >

                        <div class="stat-top">

                            <span class="stat-label">
                                Program Magang
                            </span>

                            <div class="stat-icon icon-purple">
                                ▤
                            </div>

                        </div>

                        <div class="stat-number">
                            {{ $programCount !== null
                                ? number_format($programCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="stat-description">
                            Total program magang yang dikelola HRD.
                        </div>

                    </a>


                    {{-- LOWONGAN PEKERJAAN --}}

                    <a
                        href="{{ route('hrd.programs.vacancies.index') }}"
                        class="stat-card"
                    >

                        <div class="stat-top">

                            <span class="stat-label">
                                Lowongan Pekerjaan
                            </span>

                            <div class="stat-icon icon-blue">
                                ▣
                            </div>

                        </div>

                        <div class="stat-number">
                            {{ $vacancyCount !== null
                                ? number_format($vacancyCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="stat-description">
                            Total lowongan pekerjaan yang tersimpan.
                        </div>

                    </a>


                    {{-- PENDAFTAR MAGANG --}}

                    <a
                        href="{{ route('hrd.applicants.internship.index') }}"
                        class="stat-card"
                    >

                        <div class="stat-top">

                            <span class="stat-label">
                                Pendaftar Magang
                            </span>

                            <div class="stat-icon icon-orange">
                                ♙
                            </div>

                        </div>

                        <div class="stat-number">
                            {{ $internshipCount !== null
                                ? number_format($internshipCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="stat-description">
                            Total calon peserta magang.
                        </div>

                    </a>


                    {{-- PELAMAR STAFF --}}

                    <a
                        href="{{ route('hrd.applicants.staff.index') }}"
                        class="stat-card"
                    >

                        <div class="stat-top">

                            <span class="stat-label">
                                Pelamar Staff
                            </span>

                            <div class="stat-icon icon-green">
                                ♧
                            </div>

                        </div>

                        <div class="stat-number">
                            {{ $staffCount !== null
                                ? number_format($staffCount, 0, ',', '.')
                                : '-' }}
                        </div>

                        <div class="stat-description">
                            Total pelamar posisi pekerjaan.
                        </div>

                    </a>


                    {{-- DALAM PROSES SELEKSI --}}

                    <div class="stat-card">

                        <div class="stat-top">

                            <span class="stat-label">
                                Dalam Proses Seleksi
                            </span>

                            <div class="stat-icon icon-orange">
                                ◷
                            </div>

                        </div>

                        <div class="stat-number">
                            {{ number_format($homeProcess, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Pendaftar yang belum memperoleh keputusan akhir.
                        </div>

                    </div>

                </div>

            </section>


            {{-- =================================================
                 B. GRAFIK DAN DISTRIBUSI STATUS
            ================================================== --}}

            <section class="content-grid">


                {{-- GRAFIK PENDAFTARAN --}}

                <article class="card" id="grafik">

                    <div class="card-header">

                        <div>

                            <div class="card-title">
                                Tren Pendaftaran dan Penerimaan
                            </div>

                            <div class="card-description">
                                Perkembangan jumlah pendaftar dan pelamar
                                diterima selama enam bulan terakhir.
                            </div>

                        </div>

                        <span class="period-label">
                            6 BULAN TERAKHIR
                        </span>

                    </div>


                    <div class="chart-legend">

                        <div class="legend-item">

                            <span
                                class="legend-dot"
                                style="background:#f7941d"
                            ></span>

                            Total Pendaftar

                        </div>

                        <div class="legend-item">

                            <span
                                class="legend-dot"
                                style="background:#102b50"
                            ></span>

                            Diterima

                        </div>

                    </div>


                    @if($homeMonths->isNotEmpty())

                        <div class="chart-container">

                            <svg
                                viewBox="0 0 600 240"
                                role="img"
                                aria-label="Grafik tren pendaftaran dan penerimaan"
                            >

                                {{-- GRID --}}

                                <line
                                    x1="42"
                                    y1="50"
                                    x2="558"
                                    y2="50"
                                    stroke="#e8edf4"
                                />

                                <line
                                    x1="42"
                                    y1="95"
                                    x2="558"
                                    y2="95"
                                    stroke="#e8edf4"
                                />

                                <line
                                    x1="42"
                                    y1="140"
                                    x2="558"
                                    y2="140"
                                    stroke="#e8edf4"
                                />

                                <line
                                    x1="42"
                                    y1="190"
                                    x2="558"
                                    y2="190"
                                    stroke="#cbd5e1"
                                    stroke-width="1.5"
                                />


                                {{-- TOTAL PENDAFTAR --}}

                                <polyline
                                    points="{{ $homeTotalPoints }}"
                                    fill="none"
                                    stroke="#f7941d"
                                    stroke-width="4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />


                                {{-- PELAMAR DITERIMA --}}

                                <polyline
                                    points="{{ $homePassedPoints }}"
                                    fill="none"
                                    stroke="#102b50"
                                    stroke-width="4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />


                                {{-- TITIK DAN LABEL --}}

                                @foreach($homeChartPoints as $point)

                                    <circle
                                        cx="{{ $point['x'] }}"
                                        cy="{{ $point['totalY'] }}"
                                        r="5"
                                        fill="#f7941d"
                                        stroke="white"
                                        stroke-width="2"
                                    />

                                    <circle
                                        cx="{{ $point['x'] }}"
                                        cy="{{ $point['passedY'] }}"
                                        r="5"
                                        fill="#102b50"
                                        stroke="white"
                                        stroke-width="2"
                                    />

                                    <text
                                        x="{{ $point['x'] }}"
                                        y="218"
                                        text-anchor="middle"
                                        font-size="10"
                                        fill="#64748b"
                                    >
                                        {{ $point['label'] }}
                                    </text>

                                @endforeach

                            </svg>

                        </div>

                    @else

                        <div class="empty-state">

                            <strong>
                                Belum Ada Data Grafik
                            </strong>

                            <p>
                                Grafik akan muncul setelah data pendaftaran tersedia.
                            </p>

                        </div>

                    @endif


                    <div class="chart-note">
                        Sumber data: job_applications.
                    </div>

                </article>


                {{-- DISTRIBUSI STATUS --}}

                <article class="card">

                    <div class="card-header">

                        <div>

                            <div class="card-title">
                                Distribusi Status Seleksi
                            </div>

                            <div class="card-description">
                                Komposisi hasil proses rekrutmen.
                            </div>

                        </div>

                        <span class="period-label">
                            STATUS DISTRIBUTION
                        </span>

                    </div>


                    <div class="donut-wrapper">

                        <div
                            class="donut-chart"
                            role="img"
                            aria-label="Diagram distribusi status pelamar"
                            style="background:{{ $homeDonut }}"
                        >

                            <div class="donut-hole">

                                <strong>
                                    {{ number_format($homeTotal, 0, ',', '.') }}
                                </strong>

                                <span>
                                    Total Pelamar
                                </span>

                            </div>

                        </div>

                    </div>


                    <div class="status-list">

                        <div class="status-row">

                            <span class="legend-item">

                                <span
                                    class="legend-dot"
                                    style="background:#16865b"
                                ></span>

                                Diterima

                            </span>

                            <strong>
                                {{ number_format($homeAccepted, 0, ',', '.') }}
                                ({{ $homeAcceptedRate }}%)
                            </strong>

                        </div>


                        <div class="status-row">

                            <span class="legend-item">

                                <span
                                    class="legend-dot"
                                    style="background:#f7941d"
                                ></span>

                                Dalam Proses

                            </span>

                            <strong>
                                {{ number_format($homeProcess, 0, ',', '.') }}
                                ({{ $homeProcessRate }}%)
                            </strong>

                        </div>


                        <div class="status-row">

                            <span class="legend-item">

                                <span
                                    class="legend-dot"
                                    style="background:#dc3545"
                                ></span>

                                Ditolak

                            </span>

                            <strong>
                                {{ number_format($homeRejected, 0, ',', '.') }}
                                ({{ $homeRejectedRate }}%)
                            </strong>

                        </div>


                        <div class="status-row">

                            <span class="legend-item">

                                <span
                                    class="legend-dot"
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


                    <div class="chart-note">
                        Distribusi menggunakan keseluruhan data lamaran.
                    </div>

                </article>

            </section>


            {{-- =================================================
                 C. PERBANDINGAN STAFF DAN MAGANG
            ================================================== --}}

            <section class="card page-section">

                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Perbandingan Rekrutmen Staff dan Magang
                        </div>

                        <div class="card-description">
                            Perbandingan jumlah pendaftar dan penerimaan
                            berdasarkan jenis pendaftaran.
                        </div>

                    </div>

                    <span class="period-label">
                        RECRUITMENT COMPARISON
                    </span>

                </div>


                <div class="chart-legend">

                    <div class="legend-item">

                        <span
                            class="legend-dot"
                            style="background:#f7941d"
                        ></span>

                        Pendaftar

                    </div>

                    <div class="legend-item">

                        <span
                            class="legend-dot"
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


                    <div class="comparison-item">

                        <div class="comparison-heading">

                            <strong>
                                {{ $comparison['label'] ?? 'Tidak diketahui' }}
                            </strong>

                            <strong>
                                {{ number_format($comparisonApplicants, 0, ',', '.') }}
                                Pendaftar
                            </strong>

                        </div>


                        <div class="comparison-label">
                            Pendaftar:
                            {{ number_format($comparisonApplicants, 0, ',', '.') }}
                        </div>

                        <div class="comparison-track">

                            <div
                                class="comparison-fill applicants"
                                style="width:{{ $applicantWidth }}%"
                            ></div>

                        </div>


                        <div class="comparison-label" style="margin-top:12px">
                            Diterima:
                            {{ number_format($comparisonAccepted, 0, ',', '.') }}
                        </div>

                        <div class="comparison-track">

                            <div
                                class="comparison-fill accepted"
                                style="width:{{ $acceptedWidth }}%"
                            ></div>

                        </div>

                    </div>

                @empty

                    <div class="empty-state">

                        <strong>
                            Belum Ada Data Perbandingan
                        </strong>

                        <p>
                            Data Staff dan Magang akan ditampilkan
                            setelah data pendaftaran tersedia.
                        </p>

                    </div>

                @endforelse


                <div class="chart-note">
                    Sumber data: job_applications berdasarkan job_type.
                </div>

            </section>


            {{-- =================================================
                 D. PELAMAR TERBARU
            ================================================== --}}

            <section class="card page-section">

                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Pendaftaran Terbaru
                        </div>

                        <div class="card-description">
                            Ringkasan delapan data pendaftaran terakhir.
                        </div>

                    </div>

                    <span class="period-label">
                        RECENT APPLICATIONS
                    </span>

                </div>


                @if($homeApplicants->isNotEmpty())

                    <div class="table-wrapper">

                        <table class="applicant-table">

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
                                            <span class="applicant-name">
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

                                            <span class="status-badge {{ $statusClass }}">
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

                    <div class="empty-state">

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

                <section class="card page-section">

                    <div class="card-header">

                        <div>

                            <div class="card-title">
                                Informasi dan Rekomendasi HRD
                            </div>

                            <div class="card-description">
                                Ringkasan kondisi dan hal yang perlu diperhatikan.
                            </div>

                        </div>

                        <span class="period-label">
                            EXECUTIVE INSIGHTS
                        </span>

                    </div>


                    <div class="insight-list">

                        @foreach($homeInsights as $insight)

                            @php

                                $insightType = $insight['type'] ?? 'info';

                                $insightIcon = [
                                    'warning' => '!',
                                    'success' => '✓',
                                    'info' => 'i',
                                ][$insightType] ?? 'i';

                            @endphp

                            <div class="insight-item">

                                <div class="insight-icon {{ $insightType }}">
                                    {{ $insightIcon }}
                                </div>

                                <div>

                                    <div class="insight-title">
                                        {{ $insight['title'] ?? 'Informasi HRD' }}
                                    </div>

                                    <div class="insight-description">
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

            <footer class="footer">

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


{{-- =====================================================
     JAVASCRIPT DASHBOARD
====================================================== --}}

<script>

(function () {

    'use strict';

    const shell = document.getElementById('appShell');

    const toggle = document.getElementById('mobileToggle');

    const overlay = document.getElementById('sidebarOverlay');

    const mobileQuery = window.matchMedia('(max-width: 760px)');


    function updateAccessibility() {

        if (!shell || !toggle) {
            return;
        }

        const expanded = mobileQuery.matches
            ? shell.classList.contains('sidebar-open')
            : true;

        toggle.setAttribute(
            'aria-expanded',
            String(expanded)
        );

        toggle.setAttribute(
            'aria-label',
            expanded ? 'Tutup navigasi' : 'Buka navigasi'
        );

    }


    function openSidebar() {

        if (!shell || !mobileQuery.matches) {
            return;
        }

        shell.classList.add('sidebar-open');

        updateAccessibility();

    }


    function closeSidebar() {

        if (!shell) {
            return;
        }

        shell.classList.remove('sidebar-open');

        updateAccessibility();

    }


    if (toggle) {

        toggle.addEventListener('click', function () {

            if (shell.classList.contains('sidebar-open')) {

                closeSidebar();

            } else {

                openSidebar();

            }

        });

    }


    if (overlay) {

        overlay.addEventListener('click', closeSidebar);

    }


    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeSidebar();

        }

    });


    document.querySelectorAll('.sidebar .nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobileQuery.matches) {

                closeSidebar();

            }

        });

    });


    mobileQuery.addEventListener('change', function () {

        closeSidebar();

    });


    window.addEventListener('pageshow', function () {

        closeSidebar();

    });


    updateAccessibility();

})();

</script>

</body>
</html>