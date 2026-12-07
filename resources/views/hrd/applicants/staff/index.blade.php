
@php
    /*
    |--------------------------------------------------------------------------
    | HRD - DATA PELAMAR KERJA
    | EQUITYWORLD FUTURES
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    $displayName = $displayName ?? ($user->name ?? 'HRD');
    $avatar = $avatar ?? strtoupper(substr($displayName, 0, 1));

    /*
    |--------------------------------------------------------------------------
    | KOMPATIBILITAS DATA CONTROLLER
    |--------------------------------------------------------------------------
    | Mendukung data dari ApplicantController maupun format paginator.
    */

    $applicantPaginator = $applicantPaginator ?? ($applicants ?? null);

    if (
        empty($applicantRows) &&
        is_object($applicantPaginator) &&
        method_exists($applicantPaginator, 'getCollection')
    ) {
        $applicantRows = $applicantPaginator->getCollection();
    }

    $applicantRows = collect($applicantRows ?? []);

    $availableUsers = collect($availableUsers ?? []);

    $isPaginator = is_object($applicantPaginator)
        && method_exists($applicantPaginator, 'total');

    $totalStaff = (int) (
        $totalStaff
        ?? $totalApplicants
        ?? ($isPaginator ? $applicantPaginator->total() : $applicantRows->count())
    );

    $totalPending = (int) ($totalPending ?? 0);
    $totalPassed = (int) ($totalPassed ?? 0);
    $totalRejected = (int) ($totalRejected ?? 0);
    $totalInProcess = (int) ($totalInProcess ?? 0);

    $applicantBaseUrl = url('/hrd/applicants');

    $staffIndexUrl = route('hrd.applicants.staff.index');

    $storeUrl = route('hrd.applicants.store');

    /*
    |--------------------------------------------------------------------------
    | HELPER STATUS
    |--------------------------------------------------------------------------
    */

    $getStatusStyle = function ($status) {

        if (is_array($status) && isset($status['label'], $status['class'])) {
            return $status;
        }

        $status = strtolower(trim((string) $status));

        if (in_array($status, [
            'lolos', 'lulus', 'diterima', 'accepted', 'passed', 'qualified'
        ], true)) {
            return [
                'label' => 'Diterima',
                'class' => 'success'
            ];
        }

        if (in_array($status, [
            'ditolak', 'rejected', 'gagal', 'failed'
        ], true)) {
            return [
                'label' => 'Ditolak',
                'class' => 'danger'
            ];
        }

        if (in_array($status, [
            'submitted', 'pending', 'menunggu', 'baru', 'belum_ditinjau'
        ], true)) {
            return [
                'label' => 'Menunggu',
                'class' => 'warning'
            ];
        }

        if (in_array($status, [
            'diproses', 'proses', 'review', 'screening',
            'administrasi', 'tes', 'interview', 'wawancara'
        ], true)) {
            return [
                'label' => ucwords(str_replace('_', ' ', $status)),
                'class' => 'info'
            ];
        }

        return [
            'label' => $status !== ''
                ? ucwords(str_replace('_', ' ', $status))
                : 'Belum ditinjau',
            'class' => 'neutral'
        ];
    };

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
            return (string) $value;
        }
    };

    $firstItem = $isPaginator
        ? ($applicantPaginator->firstItem() ?? 0)
        : ($applicantRows->count() > 0 ? 1 : 0);

    $lastItem = $isPaginator
        ? ($applicantPaginator->lastItem() ?? 0)
        : $applicantRows->count();

@endphp

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pelamar Kerja | Equityworld Futures</title>


    <style>

        :root {
            --navy: #102b50;
            --navy-dark: #0b203c;
            --navy-light: #183b68;

            --orange: #f7941d;
            --orange-light: #fff1df;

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
           1. APP LAYOUT
        ====================================================== */

        .app-shell {
            min-height: 100vh;
            width: 100%;
        }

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


        /* =====================================================
           2. BRAND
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
        }

        .brand-sub {
            margin-top: 4px;
            color: #aabbd0;
            font-size: 9px;
        }


        /* =====================================================
           3. SIDEBAR MENU
        ====================================================== */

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
           4. PROFILE SIDEBAR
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
            color: white;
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

            background: white;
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


        /* =====================================================
           5. TOPBAR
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

        .sidebar-overlay {
            display: none;
        }


        /* =====================================================
           6. BUTTON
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
            background: #f7f9fc;
        }

        .button-orange {
            border-color: var(--orange);
            background: var(--orange);
            color: white;
        }

        .button-orange:hover {
            border-color: #e7830b;
            background: #e7830b;
            color: white;
        }

        .button-danger {
            border-color: #dc3545;
            background: #dc3545;
            color: white;
        }

        .button-danger:hover {
            background: #bd2635;
            color: white;
        }

        .button:disabled {
            opacity: .55;
            cursor: not-allowed;
        }


        /* =====================================================
           7. WELCOME
        ====================================================== */

        .welcome {
            min-height: 135px;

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
            font-weight: 800;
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
            color: white;
            font-size: 10px;
            white-space: nowrap;
        }


        /* =====================================================
           8. SECTION
        ====================================================== */

        .section-heading {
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


        /* =====================================================
           9. KPI
        ====================================================== */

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
            background: white;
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


        /* =====================================================
           10. CARD
        ====================================================== */

        .card {
            min-width: 0;
            padding: 19px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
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
        }


        /* =====================================================
           11. FILTER
        ====================================================== */

        .applicant-filter {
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

            background: white;
            color: #172b45;

            font-size: 11px;
            transition: .2s;
        }

        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(247,148,29,.12);
        }

        .form-control::placeholder {
            color: #a1aab8;
        }

        .applicant-filter .form-control {
            flex: 1;
            min-width: 150px;
        }

        textarea.form-control {
            min-height: 85px;
            resize: vertical;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #344861;
            font-size: 10px;
            font-weight: 700;
        }

        input[type="file"].form-control {
            padding: 8px;
            background: #f8f9fc;
        }


        /* =====================================================
           12. TABLE
        ====================================================== */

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
           13. STATUS
        ====================================================== */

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


        /* =====================================================
           14. EMPTY STATE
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
           15. PAGINATION
        ====================================================== */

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


        /* =====================================================
           16. MODAL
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
            max-width: 850px;
            padding: 25px;
            margin: 20px auto;
            border-radius: 12px;
            background: white;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }

        .detail-modal-card {
            max-width: 750px;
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

        .applicant-form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 15px;
        }

        .applicant-form-full {
            grid-column: 1 / -1;
        }

        .applicant-detail-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .applicant-detail-grid > div,
        .applicant-detail-address {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f8f9fc;
        }

        .applicant-detail-grid strong,
        .applicant-detail-address strong {
            display: block;
            margin-bottom: 6px;
            color: var(--navy);
            font-size: 10px;
        }

        .applicant-detail-grid p,
        .applicant-detail-address p {
            color: #64748b;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }

        .applicant-document-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 15px;
        }

        .applicant-document-list .button {
            background: #f3f6fb;
        }

        .form-section-title {
            margin: 20px 0 7px;
            color: var(--navy);
            font-size: 13px;
        }

        .form-section-description {
            margin-bottom: 15px;
            color: var(--muted);
            font-size: 10px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .modal-loading {
            padding: 30px 10px;
            text-align: center;
            color: #64748b;
            font-size: 11px;
        }


        /* =====================================================
           17. ALERT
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
            color: #16865b;
        }

        .alert-error {
            background: #fde9e9;
            color: #c84c4c;
        }


        /* =====================================================
           18. FOOTER
        ====================================================== */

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


        /* =====================================================
           19. RESPONSIVE
        ====================================================== */

        @media (max-width: 1300px) {

            .stats-grid {
                grid-template-columns: repeat(3,minmax(0,1fr));
            }

        }

        @media (max-width: 1050px) {

            .stats-grid {
                grid-template-columns: repeat(2,minmax(0,1fr));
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

            .applicant-filter {
                flex-direction: column;
            }

            .applicant-filter .form-control,
            .applicant-filter button,
            .applicant-filter a {
                width: 100%;
            }

            .applicant-form-grid,
            .applicant-detail-grid {
                grid-template-columns: 1fr;
            }

            .applicant-form-full {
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


    {{-- =====================================================
         SIDEBAR HRD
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


        {{-- MENU --}}

        <nav class="sidebar-content" aria-label="Navigasi HRD">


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
                class="nav-link active"
                aria-current="page"
            >
                <span class="nav-icon">♧</span>
                <span>Pelamar Kerja</span>

                <span class="nav-badge">
                    {{ number_format($totalStaff, 0, ',', '.') }}
                </span>
            </a>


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

                    <div class="sidebar-profile-heading">

                        <strong>Akun HRD</strong>

                        <span>{{ $displayName }}</span>

                    </div>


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
                    <strong>Pelamar Kerja</strong>
                </div>

            </div>


            <div class="topbar-actions">

                <a
                    href="{{ route('hrd.selection.schedule') }}"
                    class="button button-orange"
                >
                    ▦ &nbsp; Agenda Seleksi
                </a>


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

                    <strong>Periksa kembali data yang dimasukkan:</strong>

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
                        MANAJEMEN REKRUTMEN STAFF
                    </div>

                    <h1>
                        Data Pelamar Kerja
                    </h1>

                    <p>
                        Kelola identitas, informasi pendidikan, dokumen,
                        dan perkembangan status lamaran calon karyawan.
                    </p>

                </div>

                <div class="welcome-date">
                    📅 &nbsp; {{ now()->translatedFormat('d F Y') }}
                </div>

            </section>


            {{-- =================================================
                 A. STATISTIK PELAMAR
            ================================================== --}}

            <section>

                <div class="section-heading">

                    <div class="section-title">
                        Ringkasan Rekrutmen Staff
                    </div>

                    <div class="section-description">
                        Statistik pelamar berdasarkan status proses rekrutmen.
                    </div>

                </div>


                <div class="stats-grid">


                    <article class="stat-card">

                        <div class="stat-label">
                            Total Pelamar Staff
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalStaff, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Seluruh pendaftaran Staff.
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Menunggu Peninjauan
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalPending, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Menunggu pemeriksaan HRD.
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Dalam Proses Seleksi
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalInProcess, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Sedang menjalani tahapan seleksi.
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Pelamar Diterima
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalPassed, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Berhasil melewati seleksi.
                        </div>

                    </article>


                    <article class="stat-card">

                        <div class="stat-label">
                            Pelamar Ditolak
                        </div>

                        <div class="stat-number">
                            {{ number_format($totalRejected, 0, ',', '.') }}
                        </div>

                        <div class="stat-description">
                            Tidak lolos proses seleksi.
                        </div>

                    </article>


                </div>

            </section>


            {{-- =================================================
                 B. DAFTAR PELAMAR STAFF
            ================================================== --}}

            <section class="card table-card">


                <div class="card-header">

                    <div>

                        <div class="card-title">
                            Daftar Pelamar Staff
                        </div>

                        <div class="card-description">
                            Data pelamar yang tersimpan dalam database.
                        </div>

                    </div>

                    <span class="period-label">
                        STAFF APPLICANTS
                    </span>

                </div>


                {{-- FILTER --}}

                <form
                    method="GET"
                    action="{{ $staffIndexUrl }}"
                    class="applicant-filter"
                >


                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, email, telepon, atau posisi..."
                        class="form-control"
                    >


                    <select
                        name="status"
                        class="form-control"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        @foreach ([

                            'submitted' => 'Menunggu',

                            'pending' => 'Pending',

                            'diproses' => 'Diproses',

                            'review' => 'Review',

                            'screening' => 'Screening',

                            'interview' => 'Wawancara',

                            'lolos' => 'Diterima',

                            'ditolak' => 'Ditolak',

                        ] as $value => $label)

                            <option
                                value="{{ $value }}"
                                {{ request('status') === $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>


                    <input
                        type="text"
                        name="branch"
                        value="{{ request('branch') }}"
                        placeholder="Cari cabang..."
                        class="form-control"
                    >


                    <button
                        type="submit"
                        class="button button-orange"
                    >
                        Cari
                    </button>


                    <a
                        href="{{ $staffIndexUrl }}"
                        class="button"
                    >
                        Reset
                    </a>


                </form>


                {{-- TABEL PELAMAR --}}

                <div class="table-wrap">

                    <table class="applicant-table">

                        <thead>

                            <tr>

                                <th>NO.</th>

                                <th>NAMA PELAMAR</th>

                                <th>EMAIL</th>

                                <th>POSISI</th>

                                <th>CABANG</th>

                                <th>TANGGAL DAFTAR</th>

                                <th>STATUS</th>

                                <th>AKSI</th>

                            </tr>

                        </thead>


                        <tbody>


                            @forelse($applicantRows as $index => $applicant)

                                @php

                                    $applicantId = data_get($applicant, 'id');

                                    $applicantName = data_get($applicant, 'name')
                                        ?: data_get($applicant, 'full_name')
                                        ?: 'Pelamar #' . $applicantId;

                                    $applicantEmail = data_get($applicant, 'email', '-');

                                    $applicantPhone = data_get($applicant, 'phone', '-');

                                    $applicantPosition = data_get($applicant, 'position', '-');

                                    $applicantBranch = data_get($applicant, 'branch', '-');

                                    $applicantDate = data_get($applicant, 'date')
                                        ?: $formatDate(data_get($applicant, 'created_at'));

                                    $rawStatus = data_get(
                                        $applicant,
                                        'raw_status',
                                        data_get($applicant, 'status')
                                    );

                                    $statusData = $getStatusStyle($rawStatus);

                                @endphp


                                <tr>


                                    {{-- NOMOR --}}

                                    <td>
                                        {{ $firstItem + $index }}
                                    </td>


                                    {{-- NAMA --}}

                                    <td>

                                        <div class="applicant-name">
                                            {{ $applicantName }}
                                        </div>

                                        <span class="applicant-email">
                                            {{ $applicantPhone }}
                                        </span>

                                    </td>


                                    {{-- EMAIL --}}

                                    <td>
                                        {{ $applicantEmail }}
                                    </td>


                                    {{-- POSISI --}}

                                    <td>
                                        {{ $applicantPosition ?: '-' }}
                                    </td>


                                    {{-- CABANG --}}

                                    <td>
                                        {{ $applicantBranch ?: '-' }}
                                    </td>


                                    {{-- TANGGAL --}}

                                    <td>
                                        {{ $applicantDate }}
                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        <span class="status {{ $statusData['class'] }}">
                                            {{ $statusData['label'] }}
                                        </span>

                                    </td>


                                    {{-- AKSI --}}

                                    <td>

                                        <div class="action-group">


                                            <button
                                                type="button"
                                                class="button"
                                                onclick="showApplicant({{ (int) $applicantId }})"
                                            >
                                                Detail
                                            </button>


                                            <button
                                                type="button"
                                                class="button button-orange"
                                                onclick="editApplicant({{ (int) $applicantId }})"
                                            >
                                                Edit
                                            </button>


                                            <button
                                                type="button"
                                                class="button button-danger"
                                                onclick="deleteApplicant({{ (int) $applicantId }})"
                                            >
                                                Hapus
                                            </button>


                                        </div>

                                    </td>


                                </tr>


                            @empty

                                <tr>

                                    <td colspan="8">

                                        <div class="empty-state">

                                            <strong>
                                                Belum Ada Data Pelamar
                                            </strong>

                                            <p>
                                                Data pelamar akan muncul setelah
                                                pendaftaran Staff berhasil tersimpan.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse


                        </tbody>

                    </table>

                </div>


                {{-- INFORMASI PAGINATION --}}

                <div class="table-footer">

                    Menampilkan

                    {{ $firstItem }}

                    sampai

                    {{ $lastItem }}

                    dari

                    {{ $isPaginator ? $applicantPaginator->total() : $applicantRows->count() }}

                    pelamar.

                </div>


                {{-- PAGINATION --}}

                @if($isPaginator && $applicantPaginator->hasPages())

                    <div class="pagination-wrap">

                        {{ $applicantPaginator->withQueryString()->links() }}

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

                    Modul Pelamar Kerja

                    <br>

                    Sistem Informasi Rekrutmen

                </div>

            </footer>


        </div>

    </main>

</div>


{{-- =====================================================
     MODAL TAMBAH DAN EDIT PELAMAR
====================================================== --}}

<div
    class="modal-overlay"
    id="applicantFormModal"
>

    <div class="modal-card">


        <div class="card-header">

            <div>

                <div
                    class="card-title"
                    id="applicantFormTitle"
                >
                    Tambah Pelamar
                </div>

                <div class="card-description">
                    Lengkapi informasi pelamar.
                </div>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeApplicantModal()"
            >
                ✕
            </button>

        </div>


        <form
            id="applicantForm"
            method="POST"
            action="{{ $storeUrl }}"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- METHOD UPDATE --}}

            <input
                type="hidden"
                name="_method"
                id="applicantMethod"
                value="PUT"
                disabled
            >


            {{-- JENIS LAMARAN --}}

            <input
                type="hidden"
                name="job_type"
                value="staff"
            >


            <div class="applicant-form-grid">


                {{-- AKUN --}}

                <div>

                    <label for="app_user_id">
                        Akun Pelamar *
                    </label>

                    <select
                        name="user_id"
                        id="app_user_id"
                        class="form-control"
                        required
                    >

                        <option value="">
                            Pilih Akun Pelamar
                        </option>


                        @foreach($availableUsers as $availableUser)

                            <option
                                value="{{ $availableUser->id }}"
                                data-name="{{ $availableUser->name }}"
                                data-email="{{ $availableUser->email }}"
                            >

                                {{ $availableUser->name }}
                                ({{ $availableUser->email }})

                            </option>

                        @endforeach


                    </select>

                </div>


                {{-- NAMA --}}

                <div>

                    <label for="app_full_name">
                        Nama Lengkap *
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        id="app_full_name"
                        class="form-control"
                        required
                    >

                </div>


                {{-- EMAIL --}}

                <div>

                    <label for="app_email">
                        Email *
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="app_email"
                        class="form-control"
                        required
                    >

                </div>


                {{-- TELEPON --}}

                <div>

                    <label for="app_phone">
                        Nomor Telepon *
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="app_phone"
                        class="form-control"
                        required
                    >

                </div>


                {{-- TEMPAT LAHIR --}}

                <div>

                    <label for="app_birth_place">
                        Tempat Lahir
                    </label>

                    <input
                        type="text"
                        name="birth_place"
                        id="app_birth_place"
                        class="form-control"
                    >

                </div>


                {{-- TANGGAL LAHIR --}}

                <div>

                    <label for="app_birth_date">
                        Tanggal Lahir
                    </label>

                    <input
                        type="date"
                        name="birth_date"
                        id="app_birth_date"
                        class="form-control"
                    >

                </div>


                {{-- JENIS KELAMIN --}}

                <div>

                    <label for="app_gender">
                        Jenis Kelamin
                    </label>

                    <select
                        name="gender"
                        id="app_gender"
                        class="form-control"
                    >

                        <option value="">
                            Pilih
                        </option>

                        <option value="Laki-laki">
                            Laki-laki
                        </option>

                        <option value="Perempuan">
                            Perempuan
                        </option>

                    </select>

                </div>


                {{-- DOMISILI --}}

                <div>

                    <label for="app_domicile">
                        Domisili
                    </label>

                    <input
                        type="text"
                        name="domicile"
                        id="app_domicile"
                        class="form-control"
                    >

                </div>


                {{-- CABANG --}}

                <div>

                    <label for="app_branch">
                        Cabang *
                    </label>

                    <input
                        type="text"
                        name="branch"
                        id="app_branch"
                        class="form-control"
                        required
                    >

                </div>


                {{-- POSISI --}}

                <div>

                    <label for="app_position">
                        Posisi *
                    </label>

                    <input
                        type="text"
                        name="position"
                        id="app_position"
                        class="form-control"
                        required
                    >

                </div>


                {{-- KETERSEDIAAN --}}

                <div>

                    <label for="app_availability">
                        Ketersediaan
                    </label>

                    <input
                        type="text"
                        name="availability"
                        id="app_availability"
                        class="form-control"
                    >

                </div>


                {{-- PENDIDIKAN --}}

                <div>

                    <label for="app_education">
                        Pendidikan Terakhir
                    </label>

                    <input
                        type="text"
                        name="education"
                        id="app_education"
                        class="form-control"
                    >

                </div>


                {{-- UNIVERSITAS --}}

                <div>

                    <label for="app_university">
                        Universitas
                    </label>

                    <input
                        type="text"
                        name="university"
                        id="app_university"
                        class="form-control"
                    >

                </div>


                {{-- STATUS --}}

                <div>

                    <label for="app_status">
                        Status Lamaran
                    </label>

                    <select
                        name="status"
                        id="app_status"
                        class="form-control"
                        required
                    >

                        <option value="submitted">
                            Menunggu
                        </option>

                        <option value="pending">
                            Pending
                        </option>

                        <option value="diproses">
                            Diproses
                        </option>

                        <option value="interview">
                            Wawancara
                        </option>

                        <option value="lolos">
                            Diterima
                        </option>

                        <option value="ditolak">
                            Ditolak
                        </option>

                    </select>

                </div>


            </div>


            {{-- ALAMAT --}}

            <div style="margin-top:15px">

                <label for="app_address">
                    Alamat Lengkap
                </label>

                <textarea
                    name="address"
                    id="app_address"
                    class="form-control"
                    rows="3"
                ></textarea>

            </div>


            <hr style="margin:22px 0;border:0;border-top:1px solid var(--border)">


            {{-- DOKUMEN --}}

            <h3 class="form-section-title">
                Dokumen Pelamar
            </h3>

            <p class="form-section-description">
                Unggah dokumen sesuai persyaratan perusahaan.
                Dokumen tidak wajib diunggah ulang saat edit.
            </p>


            <div class="applicant-form-grid">


                <div>

                    <label for="app_cv">
                        CV *
                    </label>

                    <input
                        type="file"
                        name="cv"
                        id="app_cv"
                        class="form-control"
                        accept=".pdf"
                        required
                    >

                </div>


                <div>

                    <label for="app_transcript">
                        Transkrip *
                    </label>

                    <input
                        type="file"
                        name="transcript"
                        id="app_transcript"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                    >

                </div>


                <div>

                    <label for="app_photo">
                        Foto *
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="app_photo"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                        required
                    >

                </div>


                <div>

                    <label for="app_ktp">
                        KTP
                    </label>

                    <input
                        type="file"
                        name="ktp"
                        id="app_ktp"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                </div>


                <div class="applicant-form-full">

                    <label for="app_supporting">
                        Dokumen Pendukung
                    </label>

                    <input
                        type="file"
                        name="supporting_documents[]"
                        id="app_supporting"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png"
                        multiple
                    >

                </div>


            </div>


            {{-- PERSETUJUAN --}}

            <div style="margin-top:15px">

                <label style="display:flex;align-items:center;gap:8px">

                    <input
                        type="checkbox"
                        name="agreement"
                        id="app_agreement"
                        value="1"
                    >

                    Persetujuan penggunaan data pelamar.

                </label>

            </div>


            {{-- AKSI FORM --}}

            <div class="form-actions">

                <button
                    type="button"
                    class="button"
                    onclick="closeApplicantModal()"
                >
                    Batal
                </button>


                <button
                    type="submit"
                    class="button button-orange"
                    id="applicantSubmitButton"
                >
                    Simpan Pelamar
                </button>

            </div>


        </form>

    </div>

</div>


{{-- =====================================================
     MODAL DETAIL PELAMAR
====================================================== --}}

<div
    class="modal-overlay"
    id="applicantDetailModal"
>

    <div class="modal-card detail-modal-card">


        <div class="card-header">

            <div>

                <div class="card-title">
                    Detail Pelamar
                </div>

                <div class="card-description">
                    Informasi lengkap calon karyawan.
                </div>

            </div>


            <button
                type="button"
                class="modal-close"
                onclick="closeApplicantDetail()"
            >
                ✕
            </button>

        </div>


        <div
            id="applicantDetailContent"
            class="modal-loading"
        >
            Memuat data pelamar...
        </div>


    </div>

</div>


{{-- =====================================================
     FORM HAPUS PELAMAR
====================================================== --}}

<form
    id="applicantDeleteForm"
    method="POST"
    style="display:none"
>

    @csrf

    @method('DELETE')

</form>


{{-- =====================================================
     JAVASCRIPT
====================================================== --}}

<script>

(function () {

    'use strict';


    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI URL
    |--------------------------------------------------------------------------
    */

    const applicantBaseUrl = @json($applicantBaseUrl);

    const storeUrl = @json($storeUrl);


    /*
    |--------------------------------------------------------------------------
    | HELPER ELEMENT
    |--------------------------------------------------------------------------
    */

    function element(id) {
        return document.getElementById(id);
    }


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
    | SIDEBAR RESPONSIVE
    |--------------------------------------------------------------------------
    */

    const shell = element('appShell');

    const sidebar = element('hrdSidebar');

    const overlay = element('sidebarOverlay');

    const toggle = element('mobileToggle');

    const mobileQuery = window.matchMedia('(max-width: 760px)');


    function openSidebar() {

        if (!shell || !mobileQuery.matches) {
            return;
        }

        shell.classList.add('sidebar-open');

        toggle?.setAttribute('aria-expanded', 'true');

        toggle?.setAttribute('aria-label', 'Tutup navigasi');

    }


    function closeSidebar() {

        if (!shell) {
            return;
        }

        shell.classList.remove('sidebar-open');

        toggle?.setAttribute('aria-expanded', 'false');

        toggle?.setAttribute('aria-label', 'Buka navigasi');

    }


    toggle?.addEventListener('click', function () {

        if (shell.classList.contains('sidebar-open')) {

            closeSidebar();

        } else {

            openSidebar();

        }

    });


    overlay?.addEventListener('click', closeSidebar);


    sidebar?.querySelectorAll('.nav-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobileQuery.matches) {
                closeSidebar();
            }

        });

    });


    mobileQuery.addEventListener('change', closeSidebar);


    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA PELAMAR
    |--------------------------------------------------------------------------
    */

    async function fetchApplicant(id) {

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
                'Gagal mengambil data pelamar. HTTP ' + response.status
            );

        }


        const result = await response.json();


        if (!result || result.success === false) {

            throw new Error(
                result?.message || 'Data pelamar tidak ditemukan.'
            );

        }


        const applicant = result.data || result.applicant;


        if (!applicant || !applicant.id) {

            throw new Error(
                'Format data pelamar tidak valid.'
            );

        }


        return applicant;

    }


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PELAMAR
    |--------------------------------------------------------------------------
    */

    window.openApplicantCreate = function () {

        const modal = element('applicantFormModal');

        const form = element('applicantForm');

        if (!modal || !form) {
            alert('Form pelamar tidak ditemukan.');
            return;
        }


        form.reset();

        form.action = storeUrl;


        const method = element('applicantMethod');

        method.disabled = true;

        method.value = 'PUT';


        const userSelect = element('app_user_id');

        userSelect.disabled = false;

        userSelect.required = true;


        ['cv', 'transcript', 'photo'].forEach(function (id) {

            const input = element('app_' + id);

            if (input) {
                input.required = true;
            }

        });


        element('applicantFormTitle').textContent =
            'Tambah Pelamar';


        element('applicantSubmitButton').disabled = false;

        element('applicantSubmitButton').textContent =
            'Simpan Pelamar';


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

    };


    /*
    |--------------------------------------------------------------------------
    | TUTUP MODAL FORM
    |--------------------------------------------------------------------------
    */

    window.closeApplicantModal = function () {

        const modal = element('applicantFormModal');

        if (modal) {
            modal.style.display = 'none';
        }

        document.body.style.overflow = '';

    };


    /*
    |--------------------------------------------------------------------------
    | DETAIL PELAMAR
    |--------------------------------------------------------------------------
    */

    window.showApplicant = async function (id) {

        const modal = element('applicantDetailModal');

        const content = element('applicantDetailContent');


        if (!modal || !content) {

            alert('Modal detail pelamar tidak ditemukan.');

            return;

        }


        modal.style.display = 'block';

        document.body.style.overflow = 'hidden';

        content.className = 'modal-loading';

        content.textContent = 'Memuat data pelamar...';


        try {

            const applicant = await fetchApplicant(id);


            const fields = [

                ['Nama Lengkap', applicant.full_name],

                ['Email', applicant.email],

                ['Nomor Telepon', applicant.phone],

                ['Tempat Lahir', applicant.birth_place],

                ['Tanggal Lahir', applicant.birth_date],

                ['Jenis Kelamin', applicant.gender],

                ['Domisili', applicant.domicile],

                ['Cabang', applicant.branch],

                ['Posisi', applicant.position],

                ['Ketersediaan', applicant.availability],

                ['Pendidikan', applicant.education],

                ['Universitas', applicant.university],

                ['Status Lamaran', applicant.status],

                ['Tanggal Pendaftaran', applicant.created_at]

            ];


            let html = '<div class="applicant-detail-grid">';


            fields.forEach(function (field) {

                html += `

                    <div>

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


            html += `

                <div class="applicant-detail-address">

                    <strong>Alamat Lengkap</strong>

                    <p>${escapeHtml(applicant.address)}</p>

                </div>

                <hr style="margin:20px 0;border:0;border-top:1px solid #e8edf4">

                <h3 style="color:#102b50;font-size:12px">

                    Dokumen Pelamar

                </h3>

                <div class="applicant-document-list">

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


            Object.entries(documents).forEach(function ([key, item]) {

                if (item.available) {

                    const url =

                        `${applicantBaseUrl}/${encodeURIComponent(id)}` +

                        `/documents/${encodeURIComponent(key)}`;


                    html += `

                        <a

                            href="${url}"

                            target="_blank"

                            rel="noopener noreferrer"

                            class="button"

                        >

                            Lihat ${escapeHtml(item.label)}

                        </a>

                    `;

                }

            });


            /*
            |--------------------------------------------------------------------------
            | DOKUMEN PENDUKUNG
            |--------------------------------------------------------------------------
            */

            let supportingDocuments = applicant.supporting_documents;


            if (typeof supportingDocuments === 'string') {

                try {

                    supportingDocuments = JSON.parse(
                        supportingDocuments
                    );

                } catch (error) {

                    supportingDocuments = [];

                }

            }


            if (Array.isArray(supportingDocuments)) {

                supportingDocuments.forEach(function (document, index) {

                    if (!document) {
                        return;
                    }

                    const url =

                        `${applicantBaseUrl}/${encodeURIComponent(id)}` +

                        `/documents/supporting-${index}`;


                    html += `

                        <a

                            href="${url}"

                            target="_blank"

                            rel="noopener noreferrer"

                            class="button"

                        >

                            Dokumen Pendukung ${index + 1}

                        </a>

                    `;

                });

            }


            html += '</div>';


            content.className = '';

            content.innerHTML = html;


        } catch (error) {

            content.className = 'modal-loading';

            content.textContent = error.message;

        }

    };


    /*
    |--------------------------------------------------------------------------
    | TUTUP MODAL DETAIL
    |--------------------------------------------------------------------------
    */

    window.closeApplicantDetail = function () {

        const modal = element('applicantDetailModal');

        if (modal) {
            modal.style.display = 'none';
        }

        document.body.style.overflow = '';

    };


    /*
    |--------------------------------------------------------------------------
    | EDIT PELAMAR
    |--------------------------------------------------------------------------
    */

    window.editApplicant = async function (id) {

        try {

            const applicant = await fetchApplicant(id);

            const form = element('applicantForm');

            const modal = element('applicantFormModal');


            if (!form || !modal) {
                throw new Error('Form edit pelamar tidak ditemukan.');
            }


            form.reset();


            form.action =

                `${applicantBaseUrl}/${encodeURIComponent(id)}`;


            const method = element('applicantMethod');

            method.disabled = false;

            method.value = 'PUT';


            /*
            |--------------------------------------------------------------------------
            | ISI DATA FORM
            |--------------------------------------------------------------------------
            */

            const fields = [

                'full_name',

                'email',

                'phone',

                'birth_place',

                'birth_date',

                'gender',

                'domicile',

                'address',

                'branch',

                'position',

                'availability',

                'education',

                'university',

                'status'

            ];


            fields.forEach(function (field) {

                const input = element('app_' + field);

                if (!input) {
                    return;
                }

                let value = applicant[field] ?? '';

                if (input.type === 'date' && value) {
                    value = String(value).substring(0, 10);
                }

                input.value = value;

            });


            /*
            |--------------------------------------------------------------------------
            | AKUN TIDAK DAPAT DIGANTI SAAT EDIT
            |--------------------------------------------------------------------------
            */

            const userSelect = element('app_user_id');

            if (userSelect) {

                userSelect.disabled = true;

                userSelect.required = false;

                userSelect.value = applicant.user_id ?? '';

            }


            /*
            |--------------------------------------------------------------------------
            | PERSETUJUAN
            |--------------------------------------------------------------------------
            */

            const agreement = element('app_agreement');

            if (agreement) {

                agreement.checked = Boolean(applicant.agreement);

            }


            /*
            |--------------------------------------------------------------------------
            | DOKUMEN TIDAK WAJIB DIUNGGAH ULANG
            |--------------------------------------------------------------------------
            */

            ['cv', 'transcript', 'photo'].forEach(function (id) {

                const input = element('app_' + id);

                if (input) {
                    input.required = false;
                }

            });


            element('applicantFormTitle').textContent =
                'Edit Data Pelamar';


            element('applicantSubmitButton').disabled = false;

            element('applicantSubmitButton').textContent =
                'Simpan Perubahan';


            modal.style.display = 'block';

            document.body.style.overflow = 'hidden';


        } catch (error) {

            alert(error.message);

        }

    };


    /*
    |--------------------------------------------------------------------------
    | HAPUS PELAMAR
    |--------------------------------------------------------------------------
    */

    window.deleteApplicant = function (id) {

        const confirmed = confirm(

            'Apakah kamu yakin ingin menghapus data lamaran ini? ' +

            'Akun pengguna tidak akan ikut dihapus.'

        );


        if (!confirmed) {
            return;
        }


        const form = element('applicantDeleteForm');


        if (!form) {

            alert('Form hapus tidak ditemukan.');

            return;

        }


        form.action =

            `${applicantBaseUrl}/${encodeURIComponent(id)}`;


        form.submit();

    };


    /*
    |--------------------------------------------------------------------------
    | AUTO ISI NAMA DAN EMAIL DARI AKUN
    |--------------------------------------------------------------------------
    */

    element('app_user_id')?.addEventListener(
        'change',
        function () {

            const selected = this.options[this.selectedIndex];

            if (!selected || !selected.value) {
                return;
            }


            const name = element('app_full_name');

            const email = element('app_email');


            if (name) {

                name.value = selected.dataset.name || '';

            }


            if (email) {

                email.value = selected.dataset.email || '';

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | MODAL OVERLAY
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        if (event.target === element('applicantFormModal')) {

            window.closeApplicantModal();

        }

        if (event.target === element('applicantDetailModal')) {

            window.closeApplicantDetail();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            closeSidebar();

            window.closeApplicantModal();

            window.closeApplicantDetail();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CEGAH SUBMIT BERULANG
    |--------------------------------------------------------------------------
    */

    element('applicantForm')?.addEventListener(
        'submit',
        function () {

            const button = element('applicantSubmitButton');

            if (button) {

                button.disabled = true;

                button.textContent = 'Menyimpan...';

            }

        }
    );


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