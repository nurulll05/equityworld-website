
@php
    /* HRD - PENDAFTAR MAGANG */

    $user = auth()->user();
    $displayName = $user?->name ?: 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    // Mendukung data dari ApplicantController maupun DashboardController lama.
    $applicantPaginator = $applicantPaginator ?? ($applicants ?? null);
    $isPaginator = is_object($applicantPaginator)
        && method_exists($applicantPaginator, 'getCollection')
        && method_exists($applicantPaginator, 'firstItem')
        && method_exists($applicantPaginator, 'lastItem')
        && method_exists($applicantPaginator, 'total')
        && method_exists($applicantPaginator, 'hasPages');

    if (!isset($applicantRows)) {
        $applicantRows = $isPaginator
            ? $applicantPaginator->getCollection()
            : collect($applicants ?? []);
    }
    $applicantRows = collect($applicantRows);

    $totalInternship = (int) (
        $totalInternship
        ?? $totalApplicants
        ?? ($isPaginator ? $applicantPaginator->total() : $applicantRows->count())
    );

    $totalInternshipPassed = (int) ($totalInternshipPassed ?? $totalPassed ?? 0);
    $totalPending = (int) ($totalPending ?? 0);
    $totalInProcess = (int) ($totalInProcess ?? 0);
    $totalRejected = (int) ($totalRejected ?? $rejectedApplications ?? 0);

    $firstItem = $isPaginator
        ? ($applicantPaginator->firstItem() ?? 0)
        : ($applicantRows->isNotEmpty() ? 1 : 0);

    $lastItem = $isPaginator
        ? ($applicantPaginator->lastItem() ?? 0)
        : $applicantRows->count();

    $totalApplicantRows = $isPaginator
        ? $applicantPaginator->total()
        : $applicantRows->count();

    $documentModuleAvailable = (bool) ($documentModuleAvailable ?? false);
    $internshipDocumentRows = collect($internshipDocumentRows ?? []);
    $applicantBaseUrl = url('/hrd/applicants');

    // Fallback URL jika route belum didaftarkan.
    $selectionScheduleUrl = \Illuminate\Support\Facades\Route::has('hrd.selection.schedule')
        ? route('hrd.selection.schedule') : url('/hrd/selection/schedule');

    $selectionResultsUrl = \Illuminate\Support\Facades\Route::has('hrd.selection.results')
        ? route('hrd.selection.results') : url('/hrd/selection/results');

    $reportIndexUrl = \Illuminate\Support\Facades\Route::has('hrd.reports.index')
        ? route('hrd.reports.index') : url('/hrd/reports');

    // FORMAT TANGGAL
    $formatDate = function ($value) {
        if (empty($value)) return '-';

        try {
            return \Illuminate\Support\Carbon::parse($value)->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    // FORMAT STATUS
    $getStatusStyle = function ($status) {

        if (is_array($status) && isset($status['label'], $status['class'])) {
            return $status;
        }

        $status = strtolower(trim((string) $status));

        if (in_array($status, ['lolos', 'lulus', 'diterima', 'accepted', 'passed', 'qualified'], true)) {
            return ['label' => 'Diterima', 'class' => 'success'];
        }

        if (in_array($status, ['ditolak', 'rejected', 'gagal', 'failed'], true)) {
            return ['label' => 'Ditolak', 'class' => 'danger'];
        }

        if (in_array($status, ['submitted', 'pending', 'menunggu', 'baru', 'belum_ditinjau'], true)) {
            return ['label' => 'Menunggu', 'class' => 'warning'];
        }

        if (in_array($status, ['diproses', 'proses', 'review', 'screening', 'administrasi', 'tes', 'interview', 'wawancara'], true)) {
            return ['label' => ucwords(str_replace('_', ' ', $status)), 'class' => 'info'];
        }

        return [
            'label' => $status !== '' ? ucwords(str_replace('_', ' ', $status)) : 'Belum ditinjau',
            'class' => 'neutral'
        ];
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pendaftar Magang | Equityworld Futures</title>

    <style>
        :root {
            --navy: #102b50;
            --navy-dark: #0b203c;
            --navy-light: #183b68;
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

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* APP LAYOUT */

        .app-shell {
            min-height: 100vh;
            width: 100%;
        }

        .sidebar {
            width: 245px;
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

        .main {
            width: calc(100% - 245px);
            min-height: 100vh;
            margin-left: 245px;
            min-width: 0;
        }

        .page-content {
            width: 100%;
            max-width: 1600px;
            margin: auto;
            padding: 25px 29px 35px;
        }

        /* BRAND */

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
            color: #fff;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-sub {
            margin-top: 4px;
            color: #aabbd0;
            font-size: 9px;
        }

        /* SIDEBAR MENU */

        .sidebar-content {
            flex: 1;
            min-height: 0;
            padding: 19px 12px;
            overflow-y: auto;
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
            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .nav-link.active {
            background: var(--orange);
            color: #fff;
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
            color: #fff;
        }

        /* PROFILE */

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
            color: #fff;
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
            color: #fff;
            font-weight: 800;
        }

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            color: #fff;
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
            right: 0;
            bottom: calc(100% + 10px);
            left: 0;
            z-index: 110;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--navy);
            box-shadow: 0 12px 30px rgba(15,23,42,.16);
        }

        .sidebar-profile-heading {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 4px 5px 12px;
            font-size: 11px;
        }

        .sidebar-profile-heading span {
            color: #64748b;
            font-size: 10px;
        }

        .logout-button {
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
            background: #fff;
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
            color: #fff;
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

        .sidebar-overlay {
            display: none;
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
            background: #fff;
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
            color: #fff;
        }

        .button-orange:hover {
            border-color: #e7830b;
            background: #e7830b;
            color: #fff;
        }

        /* WELCOME */

        .welcome {
            min-height: 135px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 26px 28px;
            margin-bottom: 23px;
            border-radius: 11px;
            background: linear-gradient(115deg,#102b50,#183c68);
            color: #fff;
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
            font-weight: 800;
            line-height: 1.3;
        }

        .welcome p {
            max-width: 610px;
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

        /* SECTION */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .section-title {
            color: var(--navy);
            font-size: 14px;
            font-weight: 800;
        }

        .section-description {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.6;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5,minmax(0,1fr));
            gap: 13px;
            margin-bottom: 23px;
        }

        .stat-card {
            min-width: 0;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 3px 12px rgba(16,43,80,.025);
        }

        .stat-label {
            color: #78879a;
            font-size: 10px;
            font-weight: 600;
            line-height: 1.5;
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
            background: #fff;
            box-shadow: 0 3px 12px rgba(16,43,80,.025);
        }

        .table-card {
            margin-bottom: 22px;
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
            white-space: nowrap;
        }

        /* FILTER */

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            min-height: 40px;
            padding: 10px 12px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: #172b45;
            font-size: 11px;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(247,148,29,.12);
        }

        .filter-form .form-control {
            flex: 1;
            min-width: 150px;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .applicant-table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        .applicant-table th {
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
            background: #f7f9fc;
            color: #8592a5;
            font-size: 9px;
            font-weight: 800;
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

        .applicant-email {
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
            color: #16865b;
        }

        .status.warning {
            background: #fff1dc;
            color: #c47b16;
        }

        .status.danger {
            background: #fde9e9;
            color: #c84c4c;
        }

        .status.info {
            background: #e8f0ff;
            color: #3975c6;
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

        /* PAGINATION */

        .table-footer {
            padding-top: 13px;
            margin-top: 5px;
            border-top: 1px solid var(--border);
            color: #98a4b3;
            font-size: 9px;
        }

        .pagination-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 18px;
            overflow-x: auto;
        }

        .pagination-wrap nav {
            display: flex;
            gap: 4px;
        }

        .pagination-wrap nav a,
        .pagination-wrap nav span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 32px;
            padding: 5px 9px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
            color: var(--navy);
            font-size: 10px;
        }

        .pagination-wrap nav span[aria-current="page"] {
            background: var(--orange);
            border-color: var(--orange);
            color: #fff;
        }

        /* DOCUMENT */

        .document-note {
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 7px;
            background: #f4f7fc;
            color: #627895;
            font-size: 10px;
            line-height: 1.7;
        }

        /* DETAIL MODAL */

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
            background: #fff;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }

        .modal-close {
            width: 35px;
            height: 35px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: #fff;
            color: var(--navy);
            font-size: 17px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .detail-item {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f8f9fc;
        }

        .detail-item.full {
            grid-column: 1/-1;
        }

        .detail-item strong {
            display: block;
            margin-bottom: 6px;
            color: var(--navy);
            font-size: 10px;
        }

        .detail-item p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .document-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 15px;
        }

        .modal-loading {
            padding: 30px 10px;
            text-align: center;
            color: #64748b;
            font-size: 11px;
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
            color: #16865b;
        }

        .alert-error {
            background: #fde9e9;
            color: #c84c4c;
        }

        /* FOOTER */

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 16px;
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

        @media(max-width:1300px) {
            .stats-grid {
                grid-template-columns: repeat(3,minmax(0,1fr));
            }
        }

        @media(max-width:1050px) {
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
                min-height: 145px;
                padding: 21px;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .welcome-date {
                display: none;
            }

            .filter-form {
                flex-direction: column;
            }

            .filter-form .form-control,
            .filter-form button,
            .filter-form a {
                width: 100%;
            }

            .modal-card {
                padding: 17px;
                margin: 10px auto;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-item.full {
                grid-column: auto;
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

    {{-- SIDEBAR HRD --}}
    <aside class="sidebar" id="hrdSidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-ewf-transparent.png') }}"
                 alt="Logo Equityworld Futures"
                 class="brand-logo">

            <div>
                <div class="brand-name">PT. Equityworld Futures</div>
                <div class="brand-sub">HRD & Recruitment Portal</div>
            </div>
        </div>

        <nav class="sidebar-content" aria-label="Navigasi HRD">

            {{-- MENU UTAMA --}}
            <div class="menu-heading">MENU UTAMA</div>

            <a href="{{ route('hrd.dashboard') }}"
               class="nav-link {{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            {{-- MANAJEMEN PROGRAM --}}
            <div class="menu-heading">MANAJEMEN PROGRAM</div>

            <a href="{{ route('hrd.programs.internship.index') }}"
               class="nav-link {{ request()->routeIs('hrd.programs.internship.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                <span>Program Magang</span>
            </a>

            <a href="{{ route('hrd.programs.vacancies.index') }}"
               class="nav-link {{ request()->routeIs('hrd.programs.vacancies.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                <span>Lowongan Pekerjaan</span>
            </a>

            {{-- DATA PENDAFTARAN --}}
            <div class="menu-heading">DATA PENDAFTARAN</div>

            <a href="{{ route('hrd.applicants.internship.index') }}"
               class="nav-link {{ request()->routeIs('hrd.applicants.internship.*') ? 'active' : '' }}"
               aria-current="page">
                <span class="nav-icon">♙</span>
                <span>Pendaftar Magang</span>
                <span class="nav-badge">
                    {{ number_format($totalInternship, 0, ',', '.') }}
                </span>
            </a>

            <a href="{{ route('hrd.applicants.staff.index') }}"
               class="nav-link {{ request()->routeIs('hrd.applicants.staff.*') ? 'active' : '' }}">
                <span class="nav-icon">♧</span>
                <span>Pelamar Kerja</span>
            </a>

            {{-- PROSES SELEKSI --}}
            <div class="menu-heading">PROSES SELEKSI</div>

            <a href="{{ $selectionScheduleUrl }}"
               class="nav-link {{ request()->routeIs('hrd.selection.schedule') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                <span>Jadwal Seleksi</span>
            </a>

            <a href="{{ $selectionResultsUrl }}"
               class="nav-link {{ request()->routeIs('hrd.selection.results') ? 'active' : '' }}">
                <span class="nav-icon">✓</span>
                <span>Hasil Seleksi</span>
            </a>

            {{-- PELAPORAN --}}
            <div class="menu-heading">PELAPORAN</div>

            <a href="{{ $reportIndexUrl }}"
               class="nav-link {{ request()->routeIs('hrd.reports.*') ? 'active' : '' }}">
                <span class="nav-icon">▥</span>
                <span>Laporan Data Pelamar</span>
            </a>

        </nav>

        {{-- PROFIL HRD --}}
        <div class="sidebar-footer">
            <details class="sidebar-profile-dropdown">

                <summary class="sidebar-profile-trigger">
                    <div class="avatar">{{ $avatar }}</div>

                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name">{{ $displayName }}</div>
                        <div class="sidebar-user-role">Human Resource Department</div>
                    </div>

                    <span class="sidebar-profile-chevron">▾</span>
                </summary>

                <div class="sidebar-profile-panel">
                    <div class="sidebar-profile-heading">
                        <strong>Akun HRD</strong>
                        <span>{{ $displayName }}</span>
                    </div>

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

    {{-- OVERLAY MOBILE --}}
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    {{-- MAIN CONTENT --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">
                <button class="mobile-toggle"
                        type="button"
                        id="mobileToggle"
                        aria-label="Buka navigasi"
                        aria-controls="hrdSidebar"
                        aria-expanded="false">
                    ☰
                </button>

                <div class="breadcrumb">
                    Portal HRD &nbsp;/&nbsp;
                    <strong>Pendaftar Magang</strong>
                </div>
            </div>

            <div class="topbar-actions">

                <a href="{{ $selectionScheduleUrl }}"
                   class="button button-orange">
                    ▦ &nbsp; Agenda Seleksi
                </a>

                <div class="profile">
                    <div class="profile-avatar">{{ $avatar }}</div>

                    <div>
                        <div class="profile-name">{{ $displayName }}</div>
                        <div class="profile-role">Human Resources</div>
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
                    <div class="welcome-label">INTERNSHIP MANAGEMENT</div>
                    <h1>Pendaftar Magang</h1>
                    <p>
                        Pantau data calon peserta magang, informasi pendidikan,
                        periode pelaksanaan, hasil seleksi, serta dokumen
                        administrasi peserta.
                    </p>
                </div>

                <div class="welcome-date">
                    📅 &nbsp; {{ now()->translatedFormat('d F Y') }}
                </div>
            </section>

            {{-- STATISTIK --}}
            <section>
                <div class="section-heading">
                    <div>
                        <div class="section-title">
                            Ringkasan Pendaftaran Magang
                        </div>
                        <div class="section-description">
                            Statistik calon peserta magang berdasarkan status pendaftaran.
                        </div>
                    </div>
                </div>

                <div class="stats-grid">

                    <article class="stat-card">
                        <div class="stat-label">Total Pendaftar Magang</div>
                        <div class="stat-number">
                            {{ number_format($totalInternship, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">
                            Seluruh peserta yang mendaftar.
                        </div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">Menunggu Peninjauan</div>
                        <div class="stat-number">
                            {{ number_format($totalPending, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">
                            Pendaftaran yang belum ditinjau.
                        </div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">Dalam Proses Seleksi</div>
                        <div class="stat-number">
                            {{ number_format($totalInProcess, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">
                            Peserta yang sedang menjalani seleksi.
                        </div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">Peserta Diterima</div>
                        <div class="stat-number">
                            {{ number_format($totalInternshipPassed, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">
                            Peserta yang dinyatakan lolos.
                        </div>
                    </article>

                    <article class="stat-card">
                        <div class="stat-label">Peserta Ditolak</div>
                        <div class="stat-number">
                            {{ number_format($totalRejected, 0, ',', '.') }}
                        </div>
                        <div class="stat-description">
                            Peserta yang tidak lolos seleksi.
                        </div>
                    </article>

                </div>
            </section>

            {{-- DATA PENDAFTAR MAGANG --}}
            <section class="card table-card">

                <div class="card-header">
                    <div>
                        <div class="card-title">Daftar Pendaftar Magang</div>
                        <div class="card-description">
                            Data identitas dan pendidikan calon peserta magang.
                        </div>
                    </div>

                    <span class="period-label">INTERNSHIP APPLICANTS</span>
                </div>

                {{-- FILTER --}}
                <form method="GET"
                      action="{{ route('hrd.applicants.internship.index') }}"
                      class="filter-form">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, email, telepon, atau universitas..."
                           class="form-control">

                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>

                        @foreach([
                            'submitted'=>'Menunggu',
                            'pending'=>'Pending',
                            'diproses'=>'Diproses',
                            'review'=>'Review',
                            'screening'=>'Screening',
                            'interview'=>'Wawancara',
                            'lolos'=>'Diterima',
                            'ditolak'=>'Ditolak'
                        ] as $value => $label)

                            <option value="{{ $value }}"
                                {{ request('status') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>

                        @endforeach
                    </select>

                    <input type="text"
                           name="branch"
                           value="{{ request('branch') }}"
                           placeholder="Cari cabang..."
                           class="form-control">

                    <button type="submit" class="button button-orange">
                        Cari
                    </button>

                    <a href="{{ route('hrd.applicants.internship.index') }}"
                       class="button">
                        Reset
                    </a>

                </form>

                {{-- TABEL PESERTA --}}
                <div class="table-wrap">
                    <table class="applicant-table">

                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA PESERTA</th>
                                <th>EMAIL</th>
                                <th>UNIVERSITAS</th>
                                <th>JURUSAN</th>
                                <th>KATEGORI</th>
                                <th>SEMESTER</th>
                                <th>PERIODE MAGANG</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($applicantRows as $index => $applicant)

                                @php
                                    $applicantId = data_get($applicant, 'id');

                                    $applicantName = data_get($applicant, 'full_name')
                                        ?: data_get($applicant, 'name')
                                        ?: ('Peserta #' . $applicantId);

                                    $statusData = $getStatusStyle(
                                        data_get($applicant, 'status')
                                    );
                                @endphp

                                <tr>
                                    <td>{{ $firstItem + $index }}</td>

                                    <td>
                                        <div class="applicant-name">
                                            {{ $applicantName }}
                                        </div>
                                        <span class="applicant-email">
                                            {{ data_get($applicant, 'phone') ?: '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ data_get($applicant, 'email') ?: '-' }}
                                    </td>

                                    <td>
                                        {{ data_get($applicant, 'university') ?: '-' }}
                                    </td>

                                    <td>
                                        {{ data_get($applicant, 'major') ?: '-' }}
                                    </td>

                                    <td>
                                        {{ data_get($applicant, 'internship_category') ?: '-' }}
                                    </td>

                                    <td>
                                        {{ data_get($applicant, 'semester') ?: '-' }}
                                    </td>

                                    <td>
                                        {{ $formatDate(data_get($applicant, 'internship_start_date')) }}
                                        <span class="applicant-email">
                                            s.d.
                                            {{ $formatDate(data_get($applicant, 'internship_end_date')) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status {{ $statusData['class'] }}">
                                            {{ $statusData['label'] }}
                                        </span>
                                    </td>

                                    <td>
                                        <button type="button"
                                                class="button button-orange"
                                                onclick="showInternshipApplicant({{ (int) $applicantId }})">
                                            Detail
                                        </button>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="10">
                                        <div class="empty-state">
                                            <strong>Belum Ada Pendaftar Magang</strong>
                                            <p>
                                                Data peserta magang akan muncul setelah
                                                pendaftaran berhasil dikirim melalui website.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="table-footer">
                    Menampilkan {{ $firstItem }}
                    sampai {{ $lastItem }}
                    dari {{ $totalApplicantRows }}
                    peserta magang.
                </div>

                @if($isPaginator && $applicantPaginator->hasPages())
                    <div class="pagination-wrap">
                        {{ $applicantPaginator->withQueryString()->links() }}
                    </div>
                @endif

            </section>

            {{-- STATUS DOKUMEN MAGANG --}}
            <section class="card table-card">

                <div class="card-header">
                    <div>
                        <div class="card-title">Status Dokumen Magang</div>
                        <div class="card-description">
                            Pemantauan penerbitan dan pengiriman LOA serta sertifikat peserta.
                        </div>
                    </div>
                    <span class="period-label">DOCUMENT MANAGEMENT</span>
                </div>

                @if($documentModuleAvailable)

                    <div class="document-note">
                        Informasi dokumen berasal dari tabel
                        <strong>internship_documents</strong>.
                    </div>

                    <div class="table-wrap">
                        <table class="applicant-table">

                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA PESERTA</th>
                                    <th>JENIS DOKUMEN</th>
                                    <th>NOMOR DOKUMEN</th>
                                    <th>EMAIL PENERIMA</th>
                                    <th>STATUS DOKUMEN</th>
                                    <th>STATUS EMAIL</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($internshipDocumentRows as $index => $document)

                                    @php
                                        $docStatus = strtolower(
                                            (string) data_get($document, 'document_status', 'pending')
                                        );

                                        $emailStatus = strtolower(
                                            (string) data_get($document, 'email_status', 'pending')
                                        );

                                        $docClass = $docStatus === 'issued'
                                            ? 'success'
                                            : 'warning';

                                        $emailClass = $emailStatus === 'sent'
                                            ? 'success'
                                            : (
                                                $emailStatus === 'failed'
                                                    ? 'danger'
                                                    : 'warning'
                                            );
                                    @endphp

                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <span class="applicant-name">
                                                {{ data_get($document, 'full_name')
                                                    ?: ('Peserta #' . data_get($document, 'application_id')) }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ strtoupper((string) data_get($document, 'document_type', '-')) }}
                                        </td>

                                        <td>
                                            {{ data_get($document, 'document_number') ?: '-' }}
                                        </td>

                                        <td>
                                            {{ data_get($document, 'recipient_email')
                                                ?: data_get($document, 'application_email')
                                                ?: '-' }}
                                        </td>

                                        <td>
                                            <span class="status {{ $docClass }}">
                                                {{ strtoupper($docStatus) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="status {{ $emailClass }}">
                                                {{ strtoupper($emailStatus) }}
                                            </span>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <strong>Belum Ada Dokumen Magang</strong>
                                                <p>Belum ada dokumen yang diterbitkan.</p>
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>
                    </div>

                @else

                    <div class="empty-state">
                        <strong>Data Dokumen Belum Terhubung</strong>
                        <p>
                            Modul dokumen belum dikirim oleh controller pada halaman ini.
                            Data pendaftaran tetap dapat dilihat melalui tombol Detail.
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
                    Modul Pendaftar Magang
                    <br>
                    Sistem Informasi Rekrutmen
                </div>
            </footer>

        </div>
    </main>
</div>

{{-- MODAL DETAIL PESERTA --}}
<div class="modal-overlay" id="internshipDetailModal">

    <div class="modal-card">

        <div class="card-header">
            <div>
                <div class="card-title">Detail Pendaftar Magang</div>
                <div class="card-description">
                    Informasi lengkap calon peserta magang.
                </div>
            </div>

            <button type="button"
                    class="modal-close"
                    onclick="closeInternshipDetail()"
                    aria-label="Tutup modal">
                ✕
            </button>
        </div>

        <div id="internshipDetailContent" class="modal-loading">
            Memuat data peserta...
        </div>

    </div>
</div>

{{-- JAVASCRIPT --}}
<script>
(function () {
    'use strict';

    const element = id => document.getElementById(id);

    const shell = element('appShell');
    const sidebar = element('hrdSidebar');
    const overlay = element('sidebarOverlay');
    const toggle = element('mobileToggle');

    const applicantBaseUrl = @json($applicantBaseUrl);

    const mobileQuery = window.matchMedia('(max-width: 760px)');

    function escapeHtml(value) {
        return String(value ?? '-').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[character]));
    }

    // SIDEBAR MOBILE
    function openSidebar() {
        if (!shell || !mobileQuery.matches) return;

        shell.classList.add('sidebar-open');
        toggle?.setAttribute('aria-expanded', 'true');
        toggle?.setAttribute('aria-label', 'Tutup navigasi');
    }

    function closeSidebar() {
        if (!shell) return;

        shell.classList.remove('sidebar-open');
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'Buka navigasi');
    }

    toggle?.addEventListener('click', () => {
        shell?.classList.contains('sidebar-open')
            ? closeSidebar()
            : openSidebar();
    });

    overlay?.addEventListener('click', closeSidebar);

    sidebar?.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (mobileQuery.matches) closeSidebar();
        });
    });

    mobileQuery.addEventListener('change', closeSidebar);

    // AMBIL DETAIL PESERTA
    async function fetchInternshipApplicant(id) {

        const response = await fetch(
            `${applicantBaseUrl}/${encodeURIComponent(id)}`,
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
                `Gagal mengambil data peserta. HTTP ${response.status}`
            );
        }

        const result = await response.json();

        const applicant = result?.data || result?.applicant || null;

        if (result?.success === false || !applicant?.id) {
            throw new Error(
                result?.message ||
                'Data peserta tidak ditemukan atau format respons tidak sesuai.'
            );
        }

        return applicant;
    }

    // DETAIL PESERTA MAGANG
    window.showInternshipApplicant = async function (id) {

        const modal = element('internshipDetailModal');
        const content = element('internshipDetailContent');

        if (!modal || !content) {
            alert('Modal detail peserta tidak ditemukan.');
            return;
        }

        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';

        content.className = 'modal-loading';
        content.textContent = 'Memuat data peserta...';

        try {

            const applicant = await fetchInternshipApplicant(id);

            const fields = [
                ['Nama Lengkap', applicant.full_name],
                ['Email', applicant.email],
                ['Nomor Telepon', applicant.phone],
                ['Tempat Lahir', applicant.birth_place],
                ['Tanggal Lahir', applicant.birth_date],
                ['Jenis Kelamin', applicant.gender],
                ['Domisili', applicant.domicile],
                ['Universitas', applicant.university],
                ['Jurusan', applicant.major],
                ['Kategori Magang', applicant.internship_category],
                ['Semester', applicant.semester],
                ['Tanggal Mulai Magang', applicant.internship_start_date],
                ['Tanggal Selesai Magang', applicant.internship_end_date],
                ['Status Seleksi', applicant.status],
                ['Cabang', applicant.branch],
                ['Posisi', applicant.position],
                ['Tanggal Pendaftaran', applicant.created_at]
            ];

            let html = '<div class="detail-grid">';

            fields.forEach(([label, value]) => {
                html += `
                    <div class="detail-item">
                        <strong>${escapeHtml(label)}</strong>
                        <p>${escapeHtml(value)}</p>
                    </div>
                `;
            });

            html += '</div>';

            html += `
                <div class="detail-item full">
                    <strong>Alamat Lengkap</strong>
                    <p>${escapeHtml(applicant.address)}</p>
                </div>

                <div style="margin-top:22px">
                    <div class="card-title">Dokumen Peserta</div>
                    <div class="card-description">
                        Buka dokumen untuk melihat berkas peserta.
                    </div>
                    <div class="document-list">
            `;

            const documents = {
                cv: {
                    label: 'CV',
                    available: applicant.cv_path
                },
                transcript: {
                    label: 'Transkrip',
                    available: applicant.transcript_path
                },
                photo: {
                    label: 'Foto',
                    available: applicant.photo_path
                },
                ktp: {
                    label: 'KTP',
                    available: applicant.ktp_path
                }
            };

            Object.entries(documents).forEach(([key, item]) => {

                if (!item.available) return;

                const url =
                    `${applicantBaseUrl}/${encodeURIComponent(id)}` +
                    `/documents/${encodeURIComponent(key)}`;

                html += `
                    <a href="${url}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="button">
                        Lihat ${escapeHtml(item.label)}
                    </a>
                `;
            });

            // DOKUMEN PENDUKUNG
            let supportingDocuments = applicant.supporting_documents;

            if (typeof supportingDocuments === 'string') {
                try {
                    supportingDocuments = JSON.parse(supportingDocuments);
                } catch (error) {
                    supportingDocuments = [];
                }
            }

            if (Array.isArray(supportingDocuments)) {

                supportingDocuments.forEach((document, index) => {

                    if (!document) return;

                    const url =
                        `${applicantBaseUrl}/${encodeURIComponent(id)}` +
                        `/documents/supporting-${index}`;

                    html += `
                        <a href="${url}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="button">
                            Dokumen Pendukung ${index + 1}
                        </a>
                    `;
                });
            }

            html += '</div></div>';

            content.className = '';
            content.innerHTML = html;

        } catch (error) {

            content.className = 'modal-loading';
            content.textContent = error.message;
        }
    };

    // TUTUP MODAL
    window.closeInternshipDetail = function () {

        const modal = element('internshipDetailModal');

        if (modal) {
            modal.style.display = 'none';
        }

        document.body.style.overflow = '';
    };

    // KLIK AREA LUAR MODAL
    document.addEventListener('click', event => {
        if (event.target === element('internshipDetailModal')) {
            window.closeInternshipDetail();
        }
    });

    // ESCAPE KEY
    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {
            closeSidebar();
            window.closeInternshipDetail();
        }
    });

    closeSidebar();

})();
</script>

</body>
</html>
