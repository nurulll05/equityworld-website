
<header class="topbar">

    {{-- =====================================================
         BAGIAN KIRI TOPBAR
    ====================================================== --}}

    <div class="topbar-left">

        {{-- TOMBOL SIDEBAR MOBILE --}}
        <button
            class="mobile-toggle"
            type="button"
            onclick="toggleSidebar()"
            aria-label="Buka atau tutup navigasi"
            aria-controls="appShell"
        >
            ☰
        </button>


        {{-- BREADCRUMB --}}
        <div class="breadcrumb">

            Portal HRD &nbsp;/&nbsp;

            <strong>
                {{ $pageTitle }}
            </strong>

        </div>


        {{-- =================================================
             PENCARIAN DATA
        ================================================== --}}

        @if (in_array($dashboardPage, [

            'home',
            'applicants',
            'internship',
            'results'

        ], true))

            <div class="search-box">

                <span aria-hidden="true">
                    ⌕
                </span>

                <input
                    type="search"
                    id="applicantSearch"
                    placeholder="Cari nama, email, posisi, atau status..."
                    autocomplete="off"
                    aria-label="Cari data pelamar"
                >

            </div>

        @endif

    </div>


    {{-- =====================================================
         BAGIAN KANAN TOPBAR
    ====================================================== --}}

    <div class="topbar-actions">


        {{-- =================================================
             AGENDA SELEKSI
        ================================================== --}}

        @if ($dashboardPage !== 'schedule')

            <a
                href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
                class="button button-outline"
            >

                <span aria-hidden="true">
                    ▦
                </span>

                Agenda Seleksi

            </a>

        @endif


        {{-- =================================================
             IDENTITAS HRD
        ================================================== --}}

        <div class="profile">

            {{-- AVATAR --}}
            <div class="profile-avatar">
                {{ $avatar }}
            </div>


            {{-- INFORMASI PROFIL --}}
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