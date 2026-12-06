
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

    body {
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        background: var(--bg);
        color: var(--text);
        font-size: 13px;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    button, input {
        font: inherit;
    }

    .app-shell {
        min-height: 100vh;
        display: flex;
    }

    /* SIDEBAR */

    .sidebar {
        width: 245px;
        min-width: 245px;
        min-height: 100vh;
        background: var(--navy-dark);
        color: #dce6f4;
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 100;
    }

    .brand {
        height: 75px;
        display: flex;
        align-items: center;
        padding: 0 21px;
        gap: 11px;
        border-bottom: 1px solid rgba(255,255,255,.08);
    }

    .brand-logo {
        width: 46px;
        height: 46px;
        object-fit: contain;
        display: block;
        flex-shrink: 0;
        background: transparent;
        border-radius: 0;
    }

    .brand-name {
        font-size: 13px;
        font-weight: 800;
        color: white;
    }

    .brand-sub {
        font-size: 9px;
        color: #aabbd0;
        margin-top: 4px;
    }

    .sidebar-content {
        padding: 19px 12px;
        flex: 1;
        overflow-y: auto;
    }

    .menu-heading {
        color: #8296b2;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 15px 11px 8px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 11px 12px;
        border-radius: 7px;
        color: #c2d0e2;
        font-size: 11px;
        margin-bottom: 4px;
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
        box-shadow: 0 5px 15px rgba(247,148,29,.2);
    }

    .nav-icon {
        width: 17px;
        text-align: center;
        font-size: 15px;
    }

    .nav-badge {
        margin-left: auto;
        background: rgba(247,148,29,.2);
        color: #ffc77d;
        border-radius: 5px;
        padding: 3px 6px;
        font-size: 9px;
    }

    .sidebar-footer {
        padding: 15px;
        border-top: 1px solid rgba(255,255,255,.09);
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
    }

    .avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--orange);
        color: white;
        display: grid;
        place-items: center;
        font-weight: 800;
    }

    .sidebar-user-name {
        font-size: 11px;
        color: white;
        font-weight: 700;
    }

    .sidebar-user-role {
        color: #91a5bf;
        font-size: 9px;
        margin-top: 3px;
    }

    .logout-button {
        border: 0;
        background: transparent;
        color: #f5b5b5;
        cursor: pointer;
        width: 100%;
        text-align: left;
        padding: 9px;
        border-radius: 6px;
        font-size: 11px;
    }

    .logout-button:hover {
        background: rgba(255,255,255,.08);
    }

    /* MAIN */

    .main {
        flex: 1;
        min-width: 0;
        margin-left: 245px;
    }

    .topbar {
        height: 70px;
        background: white;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 29px;
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .breadcrumb {
        color: var(--muted);
        font-size: 11px;
    }

    .breadcrumb strong {
        color: var(--navy);
    }

    .search-box {
        width: 235px;
        border: 1px solid var(--border);
        border-radius: 7px;
        padding: 9px 12px;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .search-box input {
        border: 0;
        outline: none;
        width: 100%;
        font-size: 11px;
        color: var(--text);
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 13px;
        border-radius: 7px;
        border: 1px solid var(--border);
        background: white;
        color: var(--navy);
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .button:hover {
        background: #f7f9fc;
    }

    .button-orange {
        background: var(--orange);
        border-color: var(--orange);
        color: white;
    }

    .button-orange:hover {
        background: #e7830b;
        color: white;
    }

    .profile {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-left: 9px;
        padding-left: 15px;
        border-left: 1px solid var(--border);
    }

    .profile-avatar {
        width: 34px;
        height: 34px;
        border-radius: 8px;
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
        cursor: pointer;
    }

    /* PAGE CONTENT */

    .page-content {
        max-width: 1600px;
        margin: auto;
        padding: 25px 29px 35px;
    }

    .welcome {
        min-height: 130px;
        border-radius: 11px;
        padding: 26px 28px;
        background: linear-gradient(115deg, #102b50, #183c68);
        color: white;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 23px;
    }

    .welcome::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border: 1px solid rgba(255,255,255,.09);
        border-radius: 50%;
        right: 40px;
        top: -115px;
    }

    .welcome::before {
        content: "";
        position: absolute;
        width: 160px;
        height: 160px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 50%;
        right: 10px;
        bottom: -105px;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
    }

    .welcome-label {
        color: #ffbd70;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .welcome h1 {
        font-size: 24px;
        margin-bottom: 9px;
        font-weight: 800;
    }

    .welcome p {
        color: #d0dced;
        font-size: 11px;
        line-height: 1.8;
        max-width: 610px;
    }

    .welcome-date {
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 10px;
        color: white;
        position: relative;
        z-index: 1;
    }
</style>


<style>
    /* STATISTICS */

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 13px;
    }

    .section-title {
        color: var(--navy);
        font-size: 13px;
        font-weight: 800;
    }

    .section-subtitle {
        color: var(--muted);
        font-size: 10px;
        margin-top: 4px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 23px;
    }

    .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 17px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(16,43,80,.025);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .stat-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        font-size: 16px;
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
    }

    .stat-number {
        color: var(--navy);
        font-size: 27px;
        font-weight: 800;
        margin: 7px 0;
    }

    .stat-description {
        color: #9aa4b2;
        font-size: 9px;
    }

    /* CONTENT GRID */

    .content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(260px, 1fr);
        gap: 17px;
        margin-bottom: 21px;
    }

    .card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 19px;
        min-width: 0;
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
        color: var(--muted);
        font-size: 9px;
        margin-top: 5px;
    }

    .period-label {
        font-size: 9px;
        color: #e88918;
        font-weight: 700;
    }

    /* CHART */

    .chart-legend {
        display: flex;
        gap: 17px;
        margin-bottom: 17px;
        font-size: 9px;
        color: #7f8da0;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 2px;
    }

    .chart-area {
        height: 205px;
        display: flex;
        align-items: flex-end;
        gap: 8px;
        position: relative;
        padding: 0 8px 27px;
        border-bottom: 1px solid var(--border);
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 49px,
            #edf1f6 50px
        );
    }

    .month-column {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        position: relative;
    }

    .bar-pair {
        height: 100%;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 5px;
    }

    .bar {
        width: 15px;
        max-width: 34%;
        min-height: 0;
        border-radius: 4px 4px 0 0;
        transition: height .3s;
    }

    .bar-total {
        background: var(--orange);
    }

    .bar-passed {
        background: var(--navy);
    }

    .month-label {
        position: absolute;
        bottom: -20px;
        font-size: 9px;
        color: #8290a3;
    }

    .chart-note {
        font-size: 9px;
        color: #98a4b3;
        margin-top: 20px;
    }

    /* AGENDA */

    .agenda-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .agenda-item {
        display: flex;
        gap: 10px;
        padding: 11px;
        background: #f8f9fc;
        border: 1px solid #edf0f5;
        border-radius: 8px;
    }

    .agenda-date {
        min-width: 42px;
        height: 45px;
        background: var(--orange-light);
        color: #d77c0e;
        border-radius: 7px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .agenda-date strong {
        font-size: 15px;
    }

    .agenda-date span {
        font-size: 8px;
    }

    .agenda-info {
        min-width: 0;
        flex: 1;
    }

    .agenda-info strong {
        display: block;
        font-size: 10px;
        color: var(--navy);
        margin-bottom: 5px;
    }

    .agenda-info p {
        color: #8c99a9;
        font-size: 9px;
        line-height: 1.5;
    }

    .agenda-empty {
        text-align: center;
        padding: 32px 12px;
        background: #f8f9fc;
        border: 1px dashed #dce3ed;
        border-radius: 8px;
    }

    .agenda-empty .empty-icon {
        font-size: 26px;
        margin-bottom: 9px;
    }

    .agenda-empty strong {
        display: block;
        color: var(--navy);
        font-size: 11px;
        margin-bottom: 6px;
    }

    .agenda-empty p {
        color: var(--muted);
        font-size: 9px;
        line-height: 1.6;
    }

    /* APPLICANT TABLE */

    .table-card {
        margin-bottom: 22px;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .applicant-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .applicant-table th {
        text-align: left;
        padding: 12px 10px;
        color: #8592a5;
        background: #f7f9fc;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
    }

    .applicant-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #edf0f5;
        font-size: 10px;
        color: #53657b;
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
        color: #9aa5b3;
        font-size: 9px;
        margin-top: 4px;
    }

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

    .empty-table {
        padding: 35px 15px !important;
        text-align: center;
        color: #8b98a9 !important;
        line-height: 1.7;
    }

    .table-footer {
        padding-top: 13px;
        margin-top: 5px;
        border-top: 1px solid var(--border);
        font-size: 9px;
        color: #98a4b3;
    }
</style>


<style>
    /* PAGE NAVIGATION */

    .page-intro {
        background: white;
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 22px 25px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(16,43,80,.025);
    }

    .page-intro-label {
        color: #d77c0e;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .page-intro h1 {
        color: var(--navy);
        font-size: 21px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .page-intro p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .page-section {
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        padding: 42px 18px;
        background: #f8f9fc;
        border: 1px dashed #dce3ed;
        border-radius: 8px;
    }

    .empty-state .empty-icon {
        font-size: 28px;
        margin-bottom: 10px;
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

    .vacancy-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .vacancy-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 14px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: #fff;
    }

    .vacancy-row strong {
        display: block;
        color: var(--navy);
        font-size: 11px;
        margin-bottom: 5px;
    }

    .vacancy-row span {
        color: var(--muted);
        font-size: 9px;
    }

    .pagination-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 16px;
        overflow-x: auto;
    }

    .pagination-wrap nav {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    .pagination-wrap a,
    .pagination-wrap span[aria-current="page"] span,
    .pagination-wrap span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        min-height: 32px;
        padding: 6px 10px;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: white;
        color: var(--navy);
        font-size: 10px;
    }

    .pagination-wrap span[aria-current="page"] span {
        background: var(--navy);
        border-color: var(--navy);
        color: white;
    }

    /* FOOTER */

    .footer {
        background: #eaf1ff;
        border-radius: 8px;
        padding: 13px 16px;
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #627895;
        font-size: 9px;
        line-height: 1.6;
    }

    .footer strong {
        color: var(--navy);
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 760px) {
        .sidebar {
            transform: translateX(-100%);
            transition: transform .25s;
        }

        .app-shell.sidebar-open .sidebar {
            transform: translateX(0);
        }

        .main {
            margin-left: 0;
        }

        .mobile-toggle {
            display: block;
        }

        .topbar {
            padding: 0 14px;
            height: 62px;
        }

        .search-box {
            width: 155px;
        }

        .profile-name,
        .profile-role {
            display: none;
        }

        .topbar-actions .button-outline {
            display: none;
        }

        .page-content {
            padding: 17px 13px 25px;
        }

        .welcome {
            padding: 21px;
            min-height: 145px;
        }

        .welcome h1 {
            font-size: 19px;
        }

        .welcome-date {
            display: none;
        }

        .stats-grid {
            gap: 9px;
        }

        .stat-card {
            padding: 13px;
        }

        .stat-number {
            font-size: 23px;
        }

        .footer {
            flex-direction: column;
        }
    }

    @media (max-width: 400px) {
        .search-box {
            width: 125px;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .stat-label {
            font-size: 9px;
        }
    }

    /* FAST AJAX NAVIGATION */

    .app-shell .main {
        transition: opacity 0.15s ease;
    }

    .app-shell.is-loading .main {
        opacity: 0.55;
        pointer-events: none;
        user-select: none;
    }

    body.navigation-loading::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 35%;
        background: var(--orange);
        z-index: 9999;
        animation: hrd-loading 0.7s ease-in-out infinite;
    }

    @keyframes hrd-loading {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(350%);
        }
    }

    /* =====================================================
    HRD PROFILE DROPDOWN
    ===================================================== */

    .sidebar-profile-dropdown {
        position: relative;
        width: 100%;
    }

    .sidebar-profile-trigger {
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

    .sidebar-user-info {
        flex: 1;
        min-width: 0;
    }

    .sidebar-profile-chevron {
        margin-left: auto;
        font-size: 12px;
        transition: transform 0.2s ease;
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
        z-index: 100;

        padding: 12px;

        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;

        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16);
    }

    .sidebar-profile-heading {
        display: flex;
        flex-direction: column;
        gap: 5px;

        padding: 4px 5px 12px;

        color: #102b50;
        font-size: 11px;
    }

    .sidebar-profile-heading span {
        color: #64748b;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .sidebar-logout-form {
        margin: 0;
        padding: 0;
    }

    .sidebar-profile-panel .logout-button {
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

        cursor: pointer;
        transition: background 0.2s ease;
    }

    .sidebar-profile-panel .logout-button:hover {
        background: #fee2e2;
    }

    /* =====================================================
    HRD CRUD APPLICANT MANAGEMENT
    ===================================================== */

    /* FORM INPUT */

    .form-control {
        width: 100%;
        min-height: 40px;
        padding: 10px 12px;
        border: 1px solid #dce3ed;
        border-radius: 7px;
        background: #ffffff;
        color: #172b45;
        font-size: 11px;
        outline: none;
        transition: .2s ease;
    }

    .form-control:focus {
        border-color: #f7941d;
        box-shadow: 0 0 0 3px rgba(247,148,29,.12);
    }

    .form-control::placeholder {
        color: #a1aab8;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 85px;
    }

    select.form-control {
        cursor: pointer;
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


    /* FILTER PELAMAR */

    .applicant-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .applicant-filter .form-control {
        flex: 1;
        min-width: 150px;
    }

    .applicant-filter button,
    .applicant-filter a {
        min-height: 40px;
    }


    /* MODAL */

    #applicantFormModal,
    #applicantDetailModal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        overflow-y: auto;
        padding: 25px 15px;
        background: rgba(11,32,60,.72);
        backdrop-filter: blur(3px);
    }

    #applicantFormModal > .card,
    #applicantDetailModal > .card {
        width: 100%;
        max-width: 850px;
        margin: 20px auto;
        padding: 25px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
    }

    #applicantDetailModal > .card {
        max-width: 750px;
    }

    #applicantFormTitle {
        font-size: 16px;
        color: #102b50;
    }


    /* GRID FORM */

    .applicant-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 15px;
    }

    .applicant-form-group {
        min-width: 0;
    }

    .applicant-form-full {
        grid-column: 1 / -1;
    }


    /* DOKUMEN */

    .document-required {
        color: #c84c4c;
        font-weight: 700;
    }

    .applicant-document-list {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 15px;
    }

    .applicant-document-list .button {
        background: #f3f6fb;
        border-color: #dce3ed;
        color: #102b50;
    }

    .applicant-document-list .button:hover {
        background: #fff1df;
        border-color: #f7941d;
    }


    /* DETAIL PELAMAR */

    .applicant-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0,1fr));
        gap: 15px;
        margin: 20px 0;
    }

    .applicant-detail-grid > div {
        padding: 12px;
        border: 1px solid #e8edf4;
        border-radius: 8px;
        background: #f8f9fc;
    }

    .applicant-detail-grid strong,
    .applicant-detail-address strong {
        display: block;
        margin-bottom: 6px;
        color: #102b50;
        font-size: 10px;
    }

    .applicant-detail-grid p,
    .applicant-detail-address p {
        color: #64748b;
        font-size: 11px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .applicant-detail-address {
        margin: 15px 0;
        padding: 13px;
        border: 1px solid #e8edf4;
        border-radius: 8px;
        background: #f8f9fc;
    }

    #applicantDetailContent hr {
        margin: 20px 0;
        border: 0;
        border-top: 1px solid #e8edf4;
    }

    #applicantDetailContent h3 {
        color: #102b50;
        font-size: 12px;
    }


    /* TOMBOL AKSI TABEL */

    .applicant-table .button {
        padding: 7px 10px;
        font-size: 9px;
        white-space: nowrap;
    }

    .applicant-table td {
        vertical-align: middle;
    }


    /* NOTIFIKASI */

    .page-content .card.page-section ul {
        color: #c84c4c;
        font-size: 10px;
        line-height: 1.8;
    }


    /* CHECKBOX */

    #applicantForm input[type="checkbox"] {
        width: 14px;
        height: 14px;
        accent-color: #f7941d;
        vertical-align: middle;
        cursor: pointer;
    }


    /* PAGINATION */

    .pagination-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
        overflow-x: auto;
    }


    /* RESPONSIVE CRUD */

    @media (max-width: 760px) {

        #applicantFormModal,
        #applicantDetailModal {
            padding: 10px;
        }

        #applicantFormModal > .card,
        #applicantDetailModal > .card {
            padding: 17px;
            margin: 10px auto;
        }

        .applicant-form-grid {
            grid-template-columns: 1fr;
        }

        .applicant-form-full {
            grid-column: auto;
        }

        .applicant-detail-grid {
            grid-template-columns: 1fr;
        }

        .applicant-filter {
            flex-direction: column;
        }

        .applicant-filter .form-control {
            width: 100%;
        }

        .applicant-filter button,
        .applicant-filter a {
            width: 100%;
        }
    }
</style>