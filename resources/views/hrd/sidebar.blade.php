
@php
    /*
    |--------------------------------------------------------------------------
    | SIDEBAR DASHBOARD HRD
    |--------------------------------------------------------------------------
    */

    $sidebarName = $displayName
        ?? auth()->user()->name
        ?? 'HRD';

    $sidebarAvatar = $avatar
        ?? strtoupper(substr($sidebarName, 0, 1));

    $currentPage = $dashboardPage ?? 'home';

@endphp


<aside class="sidebar">

    {{-- =====================================================
         LOGO DAN IDENTITAS PERUSAHAAN
    ====================================================== --}}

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


    {{-- =====================================================
         MENU NAVIGASI
    ====================================================== --}}

    <div class="sidebar-content">


        {{-- MENU UTAMA --}}

        <div class="menu-heading">
            MENU UTAMA
        </div>


        {{-- 1. BERANDA HRD --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'home']) }}"
            class="nav-link {{ $currentPage === 'home' ? 'active' : '' }}"
            @if ($currentPage === 'home')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ⌂
            </span>

            <span>
                Beranda HRD
            </span>

        </a>


        {{-- =================================================
             MANAJEMEN REKRUTMEN
        ================================================== --}}

        <div class="menu-heading">
            MANAJEMEN REKRUTMEN
        </div>


        {{-- 2. DATA PELAMAR STAFF --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'applicants']) }}"
            class="nav-link {{ $currentPage === 'applicants' ? 'active' : '' }}"
            @if ($currentPage === 'applicants')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ♙
            </span>

            <span>
                Data Pelamar
            </span>

            @if (isset($totalStaffApplications))

                <span class="nav-badge">
                    {{ number_format($totalStaffApplications, 0, ',', '.') }}
                </span>

            @endif

        </a>


        {{-- 3. LOWONGAN KERJA --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'vacancies']) }}"
            class="nav-link {{ $currentPage === 'vacancies' ? 'active' : '' }}"
            @if ($currentPage === 'vacancies')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ▣
            </span>

            <span>
                Lowongan Kerja
            </span>

        </a>


        {{-- 4. FORMULIR MAGANG --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'internship']) }}"
            class="nav-link {{ $currentPage === 'internship' ? 'active' : '' }}"
            @if ($currentPage === 'internship')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ▤
            </span>

            <span>
                Formulir Magang
            </span>

        </a>


        {{-- =================================================
             PROSES SELEKSI
        ================================================== --}}

        <div class="menu-heading">
            PROSES SELEKSI
        </div>


        {{-- 5. JADWAL SELEKSI --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
            class="nav-link {{ $currentPage === 'schedule' ? 'active' : '' }}"
            @if ($currentPage === 'schedule')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ▦
            </span>

            <span>
                Jadwal Seleksi
            </span>

        </a>


        {{-- 6. HASIL SELEKSI --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'results']) }}"
            class="nav-link {{ $currentPage === 'results' ? 'active' : '' }}"
            @if ($currentPage === 'results')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ✓
            </span>

            <span>
                Hasil Seleksi
            </span>

        </a>


        {{-- =================================================
             PELAPORAN DAN ANALITIK
        ================================================== --}}

        <div class="menu-heading">
            PELAPORAN & ANALITIK
        </div>


        {{-- 7. LAPORAN REKRUTMEN --}}

        <a
            href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
            class="nav-link {{ $currentPage === 'reports' ? 'active' : '' }}"
            @if ($currentPage === 'reports')
                aria-current="page"
            @endif
        >

            <span class="nav-icon">
                ▥
            </span>

            <span>
                Laporan Rekrutmen
            </span>

        </a>


    </div>


    {{-- =====================================================
         PROFIL HRD DAN DROPDOWN LOGOUT
    ====================================================== --}}

    <div class="sidebar-footer">

        <details class="sidebar-profile-dropdown">

            {{-- TOMBOL PROFIL --}}

            <summary
                class="sidebar-user sidebar-profile-trigger"
                aria-label="Buka menu profil HRD"
            >

                {{-- AVATAR --}}

                <div class="avatar">
                    {{ $sidebarAvatar }}
                </div>


                {{-- IDENTITAS HRD --}}

                <div class="sidebar-user-info">

                    <div class="sidebar-user-name">
                        {{ $sidebarName }}
                    </div>

                    <div class="sidebar-user-role">
                        Human Resource Department
                    </div>

                </div>


                {{-- IKON DROPDOWN --}}

                <span
                    class="sidebar-profile-chevron"
                    aria-hidden="true"
                >
                    ▾
                </span>

            </summary>


            {{-- PANEL DROPDOWN --}}

            <div class="sidebar-profile-panel">

                <div class="sidebar-profile-heading">

                    <strong>
                        Akun HRD
                    </strong>

                    <span>
                        {{ $sidebarName }}
                    </span>

                </div>


                {{-- LOGOUT --}}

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

                        <span aria-hidden="true">
                            ↪
                        </span>

                        Keluar dari Dashboard

                    </button>

                </form>

            </div>

        </details>

    </div>

</aside>