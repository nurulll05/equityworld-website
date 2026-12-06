
{{-- =====================================================
     CONTENT DASHBOARD HRD
     EQUITYWORLD FUTURES
     MVC + MYSQL + BLADE
     7 HALAMAN HRD
====================================================== --}}


{{-- =====================================================
     1. BERANDA HRD
     EXECUTIVE RECRUITMENT DASHBOARD
====================================================== --}}

@if ($dashboardPage === 'home')

    @php

        /*
        |--------------------------------------------------------------------------
        | DATA KPI
        |--------------------------------------------------------------------------
        */

        $homeTotal = max(0, (int) $totalApplications);
        $homeAccepted = min($homeTotal, max(0, (int) $passedApplications));
        $homeRemaining = max(0, $homeTotal - $homeAccepted);

        $homeRejected = min(
            $homeRemaining,
            max(0, (int) $totalRejected)
        );

        $homeRemaining -= $homeRejected;

        $homeProcess = min(
            $homeRemaining,
            max(0, (int) $totalInProcess)
        );

        $homeOther = max(0, $homeRemaining - $homeProcess);

        $homeDenominator = max(1, $homeTotal);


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
        | DATA LINE CHART
        |--------------------------------------------------------------------------
        */

        $homeMonths = collect($chartMonths ?? [])->values();

        $homeChartMax = max(
            1,
            (int) $homeMonths->max('total')
        );

        $homeMonthCount = max(
            1,
            $homeMonths->count() - 1
        );


        $homeTotalPoints = $homeMonths->map(
            function ($month, $index) use (
                $homeChartMax,
                $homeMonthCount,
                $homeMonths
            ) {

                $x = $homeMonths->count() <= 1
                    ? 300
                    : 42 + ($index * 516 / $homeMonthCount);

                $y = 190 - (
                    ((int) $month['total'] / $homeChartMax) * 145
                );

                return round($x, 1) . ',' . round($y, 1);

            }
        )->implode(' ');


        $homePassedPoints = $homeMonths->map(
            function ($month, $index) use (
                $homeChartMax,
                $homeMonthCount,
                $homeMonths
            ) {

                $x = $homeMonths->count() <= 1
                    ? 300
                    : 42 + ($index * 516 / $homeMonthCount);

                $y = 190 - (
                    ((int) $month['passed'] / $homeChartMax) * 145
                );

                return round($x, 1) . ',' . round($y, 1);

            }
        )->implode(' ');


        /*
        |--------------------------------------------------------------------------
        | STAFF DAN MAGANG
        |--------------------------------------------------------------------------
        */

        $homeComparison = collect(
            $recruitmentTypeComparison ?? []
        );

        $homeComparisonMax = max(
            1,
            (int) $homeComparison->max('applicants')
        );

    @endphp


    {{-- WELCOME --}}

    <section class="welcome" id="top">

        <div class="welcome-content">

            <div class="welcome-label">
                HUMAN RESOURCE & RECRUITMENT MANAGEMENT
            </div>

            <h1>
                Selamat Datang, {{ $displayName }}.
            </h1>

            <p>
                Pantau kinerja rekrutmen perusahaan melalui
                indikator dan visualisasi data yang terintegrasi.
            </p>

        </div>

        <div class="welcome-date">
            📅 &nbsp; {{ $today }}
        </div>

    </section>


    {{-- =================================================
         A. LIMA KPI UTAMA
    ================================================== --}}

    <section id="ringkasan">

        <div class="section-heading">

            <div>

                <div class="section-title">
                    Executive Performance Indicators
                </div>

                <div class="section-subtitle">
                    Ringkasan kinerja rekrutmen perusahaan.
                </div>

            </div>

            <span class="period-label">
                EXECUTIVE KPI
            </span>

        </div>


        <div class="stats-grid">

            {{-- TOTAL PENDAFTAR --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Total Pendaftar
                    </span>

                    <div class="stat-icon icon-blue">
                        ♙
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($homeTotal, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Seluruh pendaftaran Staff dan Magang.
                </div>

            </article>


            {{-- DITERIMA --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Pelamar Diterima
                    </span>

                    <div class="stat-icon icon-green">
                        ✓
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($homeAccepted, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Pelamar yang berhasil melewati seleksi.
                </div>

            </article>


            {{-- DALAM PROSES --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Dalam Proses
                    </span>

                    <div class="stat-icon icon-orange">
                        ◷
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($homeProcess, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Pelamar yang belum memperoleh keputusan akhir.
                </div>

            </article>


            {{-- DITOLAK --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Pelamar Ditolak
                    </span>

                    <div class="stat-icon icon-purple">
                        !
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($homeRejected, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Pelamar yang tidak lolos seleksi.
                </div>

            </article>


            {{-- LOWONGAN AKTIF --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Lowongan Aktif
                    </span>

                    <div class="stat-icon icon-blue">
                        ▣
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($activeVacancies ?? 0, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    {{ $vacancyDescription }}
                </div>

            </article>

        </div>

    </section>


    {{-- =================================================
         B. GRAFIK 1: TREN PENDAFTARAN
         LINE CHART
    ================================================== --}}

    <section class="content-grid">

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
                    <span class="legend-dot"
                          style="background:#f7941d"></span>
                    Total Pendaftar
                </div>

                <div class="legend-item">
                    <span class="legend-dot"
                          style="background:#102b50"></span>
                    Diterima
                </div>

            </div>


            @if ($homeMonths->isNotEmpty())

                <div style="width:100%;overflow:hidden;margin-top:15px">

                    <svg
                        viewBox="0 0 600 240"
                        role="img"
                        aria-label="Grafik tren pendaftaran dan penerimaan"
                        style="width:100%;height:auto;display:block"
                    >

                        {{-- GARIS GRID --}}

                        <line x1="42" y1="45"
                              x2="558" y2="45"
                              stroke="#e8edf4"
                              stroke-width="1"/>

                        <line x1="42" y1="95"
                              x2="558" y2="95"
                              stroke="#e8edf4"
                              stroke-width="1"/>

                        <line x1="42" y1="145"
                              x2="558" y2="145"
                              stroke="#e8edf4"
                              stroke-width="1"/>

                        <line x1="42" y1="190"
                              x2="558" y2="190"
                              stroke="#cbd5e1"
                              stroke-width="1.5"/>


                        {{-- GARIS PENDAFTAR --}}

                        <polyline
                            points="{{ $homeTotalPoints }}"
                            fill="none"
                            stroke="#f7941d"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />


                        {{-- GARIS DITERIMA --}}

                        <polyline
                            points="{{ $homePassedPoints }}"
                            fill="none"
                            stroke="#102b50"
                            stroke-width="4"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />


                        {{-- TITIK DAN LABEL BULAN --}}

                        @foreach ($homeMonths as $index => $month)

                            @php

                                $x = $homeMonths->count() <= 1
                                    ? 300
                                    : 42 + (
                                        $index * 516 / $homeMonthCount
                                    );

                                $totalY = 190 - (
                                    ((int) $month['total'] / $homeChartMax) * 145
                                );

                                $passedY = 190 - (
                                    ((int) $month['passed'] / $homeChartMax) * 145
                                );

                            @endphp


                            <circle
                                cx="{{ $x }}"
                                cy="{{ $totalY }}"
                                r="5"
                                fill="#f7941d"
                                stroke="#ffffff"
                                stroke-width="2"
                            />

                            <circle
                                cx="{{ $x }}"
                                cy="{{ $passedY }}"
                                r="5"
                                fill="#102b50"
                                stroke="#ffffff"
                                stroke-width="2"
                            />

                            <text
                                x="{{ $x }}"
                                y="218"
                                text-anchor="middle"
                                font-size="11"
                                fill="#64748b"
                            >
                                {{ $month['label'] }}
                            </text>

                        @endforeach

                    </svg>

                </div>

            @else

                <div class="empty-state">
                    <strong>Belum ada data grafik</strong>
                    <p>Grafik akan muncul setelah data pendaftaran tersedia.</p>
                </div>

            @endif


            <div class="chart-note">
                Sumber data: job_applications.
            </div>

        </article>


        {{-- =================================================
             GRAFIK 2: DISTRIBUSI STATUS
             DONUT CHART
        ================================================== --}}

        <article class="card">

            <div class="card-header">

                <div>

                    <div class="card-title">
                        Distribusi Status Pelamar
                    </div>

                    <div class="card-description">
                        Komposisi hasil proses rekrutmen.
                    </div>

                </div>

                <span class="period-label">
                    STATUS DISTRIBUTION
                </span>

            </div>


            <div style="display:flex;justify-content:center;padding:25px 0">

                <div
                    role="img"
                    aria-label="Diagram distribusi status pelamar"
                    style="
                        width:190px;
                        height:190px;
                        max-width:100%;
                        border-radius:50%;
                        background:{{ $homeDonut }};
                        display:flex;
                        align-items:center;
                        justify-content:center;
                    "
                >

                    <div
                        style="
                            width:115px;
                            height:115px;
                            border-radius:50%;
                            background:#ffffff;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            flex-direction:column;
                        "
                    >

                        <strong style="font-size:28px;color:#102b50">
                            {{ number_format($homeTotal, 0, ',', '.') }}
                        </strong>

                        <span style="font-size:11px;color:#64748b">
                            Total Pelamar
                        </span>

                    </div>

                </div>

            </div>


            <div style="display:grid;gap:14px">

                <div style="display:flex;justify-content:space-between">

                    <span class="legend-item">
                        <span class="legend-dot"
                              style="background:#16865b"></span>
                        Diterima
                    </span>

                    <strong>
                        {{ $homeAccepted }}
                        ({{ $homeAcceptedRate }}%)
                    </strong>

                </div>


                <div style="display:flex;justify-content:space-between">

                    <span class="legend-item">
                        <span class="legend-dot"
                              style="background:#f7941d"></span>
                        Dalam Proses
                    </span>

                    <strong>
                        {{ $homeProcess }}
                        ({{ $homeProcessRate }}%)
                    </strong>

                </div>


                <div style="display:flex;justify-content:space-between">

                    <span class="legend-item">
                        <span class="legend-dot"
                              style="background:#dc3545"></span>
                        Ditolak
                    </span>

                    <strong>
                        {{ $homeRejected }}
                        ({{ $homeRejectedRate }}%)
                    </strong>

                </div>


                <div style="display:flex;justify-content:space-between">

                    <span class="legend-item">
                        <span class="legend-dot"
                              style="background:#dbe3ed"></span>
                        Lainnya
                    </span>

                    <strong>
                        {{ $homeOther }}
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
         C. GRAFIK 3: PERBANDINGAN STAFF DAN MAGANG
         GROUPED BAR CHART
    ================================================== --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Perbandingan Rekrutmen Staff dan Magang
                </div>

                <div class="card-description">
                    Perbandingan jumlah pendaftar dan penerimaan
                    berdasarkan jenis program.
                </div>

            </div>

            <span class="period-label">
                RECRUITMENT COMPARISON
            </span>

        </div>


        <div class="chart-legend">

            <div class="legend-item">
                <span class="legend-dot"
                      style="background:#f7941d"></span>
                Pendaftar
            </div>

            <div class="legend-item">
                <span class="legend-dot"
                      style="background:#102b50"></span>
                Diterima
            </div>

        </div>


        @foreach ($homeComparison as $comparison)

            <div style="margin:25px 0">

                <div style="display:flex;justify-content:space-between;margin-bottom:12px">

                    <strong style="color:#102b50">
                        {{ $comparison['label'] }}
                    </strong>

                    <strong style="color:#64748b">
                        {{ number_format($comparison['applicants'], 0, ',', '.') }}
                        Pendaftar
                    </strong>

                </div>


                {{-- BAR PENDAFTAR --}}

                <div style="margin-bottom:12px">

                    <div class="chart-note">
                        Pendaftar:
                        {{ number_format($comparison['applicants'], 0, ',', '.') }}
                    </div>

                    <div style="height:13px;background:#e8edf4;border-radius:20px;overflow:hidden">

                        <div style="
                            width:{{ min(100, ($comparison['applicants'] / $homeComparisonMax) * 100) }}%;
                            height:100%;
                            background:#f7941d;
                            border-radius:20px;
                        "></div>

                    </div>

                </div>


                {{-- BAR DITERIMA --}}

                <div>

                    <div class="chart-note">
                        Diterima:
                        {{ number_format($comparison['accepted'], 0, ',', '.') }}
                    </div>

                    <div style="height:13px;background:#e8edf4;border-radius:20px;overflow:hidden">

                        <div style="
                            width:{{ min(100, ($comparison['accepted'] / $homeComparisonMax) * 100) }}%;
                            height:100%;
                            background:#102b50;
                            border-radius:20px;
                        "></div>

                    </div>

                </div>

            </div>

        @endforeach


        <div class="chart-note">
            Sumber data: job_applications berdasarkan job_type.
        </div>

    </section>

@endif



{{-- =====================================================
     2. DATA PELAMAR
     CRUD DATA PELAMAR STAFF
====================================================== --}}

@if ($dashboardPage === 'applicants')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                MANAJEMEN REKRUTMEN STAFF
            </div>

            <h1>Data Pelamar</h1>

            <p>
                Kelola identitas, informasi pendidikan, dokumen,
                dan status pendaftaran calon karyawan.
            </p>

        </div>

    </section>


    {{-- STATISTIK STAFF --}}

    <section class="stats-grid">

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
                Pelamar Diterima
            </div>

            <div class="stat-number">
                {{ number_format($totalPassed, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Berhasil melewati seleksi.
            </div>

        </article>

    </section>


    {{-- TABEL DATA PELAMAR --}}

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


            <button
                type="button"
                class="button button-orange"
                onclick="openApplicantCreate()"
            >
                + Tambah Pelamar
            </button>

        </div>


        {{-- FILTER --}}

        <form
            method="GET"
            action="{{ route('hrd.dashboard') }}"
            class="applicant-filter"
            style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px"
        >

            <input
                type="hidden"
                name="page"
                value="applicants"
            >

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, email, telepon, posisi..."
                class="form-control"
                style="flex:1;min-width:200px"
            >

            <select name="status" class="form-control">

                <option value="">Semua Status</option>

                <option value="submitted"
                    {{ request('status') === 'submitted' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="pending"
                    {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="diproses"
                    {{ request('status') === 'diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="interview"
                    {{ request('status') === 'interview' ? 'selected' : '' }}>
                    Wawancara
                </option>

                <option value="lolos"
                    {{ request('status') === 'lolos' ? 'selected' : '' }}>
                    Diterima
                </option>

                <option value="ditolak"
                    {{ request('status') === 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>

            </select>


            <input
                type="text"
                name="branch"
                value="{{ request('branch') }}"
                placeholder="Cabang"
                class="form-control"
            >


            <button type="submit" class="button button-orange">
                Cari
            </button>


            <a
                href="{{ route('hrd.dashboard', ['page' => 'applicants']) }}"
                class="button"
            >
                Reset
            </a>

        </form>


        {{-- TABEL --}}

        <div class="table-wrap">

            <table class="applicant-table" id="applicantTable">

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

                    @forelse ($applicantRows as $index => $applicant)

                        <tr class="applicant-row">

                            <td>
                                {{ $applicantPaginator
                                    ? $applicantPaginator->firstItem() + $index
                                    : $index + 1 }}
                            </td>


                            <td>

                                <div class="applicant-name">
                                    {{ $applicant['name'] }}
                                </div>

                                <span class="applicant-email">
                                    {{ $applicant['phone'] }}
                                </span>

                            </td>


                            <td>
                                {{ $applicant['email'] }}
                            </td>


                            <td>
                                {{ $applicant['position'] }}
                            </td>


                            <td>
                                {{ $applicant['branch'] }}
                            </td>


                            <td>
                                {{ $applicant['date'] }}
                            </td>


                            <td>

                                <span class="status {{ $applicant['status']['class'] }}">
                                    {{ $applicant['status']['label'] }}
                                </span>

                            </td>


                            <td>

                                <div style="display:flex;gap:5px;flex-wrap:wrap">

                                    <button
                                        type="button"
                                        class="button"
                                        onclick="showApplicant({{ $applicant['id'] }})"
                                    >
                                        Detail
                                    </button>


                                    <button
                                        type="button"
                                        class="button button-orange"
                                        onclick="editApplicant({{ $applicant['id'] }})"
                                    >
                                        Edit
                                    </button>


                                    <button
                                        type="button"
                                        class="button"
                                        style="background:#dc3545;color:#fff"
                                        onclick="deleteApplicant({{ $applicant['id'] }})"
                                    >
                                        Hapus
                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="empty-table">

                                <div class="empty-state">

                                    <strong>Belum Ada Data Pelamar</strong>

                                    <p>
                                        Data pelamar akan muncul setelah
                                        pendaftaran Staff tersimpan.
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

            Menampilkan
            {{ $applicantPaginator?->firstItem() ?? 0 }}

            sampai
            {{ $applicantPaginator?->lastItem() ?? 0 }}

            dari
            {{ $applicantPaginator?->total() ?? 0 }}

            pelamar.

        </div>


        @if ($applicantPaginator && $applicantPaginator->hasPages())

            <div class="pagination-wrap">

                {{ $applicantPaginator->withQueryString()->links() }}

            </div>

        @endif

    </section>


    {{-- =================================================
         MODAL TAMBAH DAN EDIT PELAMAR
    ================================================== --}}

    <div
        id="applicantFormModal"
        style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.65);z-index:9999;overflow-y:auto;padding:20px"
    >

        <div class="card"
             style="max-width:850px;margin:20px auto;padding:25px">


            <div class="card-header">

                <div>

                    <div class="card-title" id="applicantFormTitle">
                        Tambah Pelamar
                    </div>

                    <div class="card-description">
                        Lengkapi informasi pelamar.
                    </div>

                </div>


                <button
                    type="button"
                    class="button"
                    onclick="closeApplicantModal()"
                >
                    ✕
                </button>

            </div>


            <form
                id="applicantForm"
                method="POST"
                action="{{ route('hrd.applicants.store') }}"
                enctype="multipart/form-data"
            >

                @csrf

                <input
                    type="hidden"
                    name="_method"
                    id="applicantMethod"
                    value="POST"
                >

                <input
                    type="hidden"
                    name="job_type"
                    value="staff"
                >


                <div
                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px"
                >

                    <div>

                        <label>Akun Pelamar *</label>

                        <select
                            name="user_id"
                            id="app_user_id"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Pilih Akun Pelamar
                            </option>

                            @foreach ($availableUsers as $availableUser)

                                <option value="{{ $availableUser->id }}">
                                    {{ $availableUser->name }}
                                    ({{ $availableUser->email }})
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <div>

                        <label>Nama Lengkap *</label>

                        <input
                            type="text"
                            name="full_name"
                            id="app_full_name"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Email *</label>

                        <input
                            type="email"
                            name="email"
                            id="app_email"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Nomor Telepon *</label>

                        <input
                            type="text"
                            name="phone"
                            id="app_phone"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Tempat Lahir</label>

                        <input
                            type="text"
                            name="birth_place"
                            id="app_birth_place"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Tanggal Lahir</label>

                        <input
                            type="date"
                            name="birth_date"
                            id="app_birth_date"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Jenis Kelamin</label>

                        <select
                            name="gender"
                            id="app_gender"
                            class="form-control"
                        >

                            <option value="">Pilih</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>

                        </select>

                    </div>


                    <div>

                        <label>Domisili</label>

                        <input
                            type="text"
                            name="domicile"
                            id="app_domicile"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Cabang *</label>

                        <input
                            type="text"
                            name="branch"
                            id="app_branch"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Posisi *</label>

                        <input
                            type="text"
                            name="position"
                            id="app_position"
                            class="form-control"
                            required
                        >

                    </div>


                    <div>

                        <label>Ketersediaan</label>

                        <input
                            type="text"
                            name="availability"
                            id="app_availability"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Pendidikan Terakhir</label>

                        <input
                            type="text"
                            name="education"
                            id="app_education"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Universitas</label>

                        <input
                            type="text"
                            name="university"
                            id="app_university"
                            class="form-control"
                        >

                    </div>


                    <div>

                        <label>Status Lamaran</label>

                        <select
                            name="status"
                            id="app_status"
                            class="form-control"
                        >

                            <option value="submitted">Menunggu</option>
                            <option value="pending">Pending</option>
                            <option value="diproses">Diproses</option>
                            <option value="interview">Wawancara</option>
                            <option value="lolos">Diterima</option>
                            <option value="ditolak">Ditolak</option>

                        </select>

                    </div>

                </div>


                <div style="margin-top:15px">

                    <label>Alamat Lengkap</label>

                    <textarea
                        name="address"
                        id="app_address"
                        class="form-control"
                        rows="3"
                    ></textarea>

                </div>


                <hr style="margin:22px 0">


                <h3>Dokumen Pelamar</h3>

                <p class="card-description">
                    Unggah dokumen sesuai persyaratan perusahaan.
                </p>


                <div
                    style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px"
                >

                    <div>

                        <label>CV *</label>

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

                        <label>Transkrip *</label>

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

                        <label>Foto *</label>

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

                        <label>KTP</label>

                        <input
                            type="file"
                            name="ktp"
                            id="app_ktp"
                            class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png"
                        >

                    </div>


                    <div>

                        <label>Dokumen Pendukung</label>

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


                <div style="margin-top:15px">

                    <label>

                        <input
                            type="checkbox"
                            name="agreement"
                            id="app_agreement"
                            value="1"
                        >

                        Persetujuan penggunaan data pelamar.

                    </label>

                </div>


                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:25px">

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


    {{-- =================================================
         MODAL DETAIL PELAMAR
    ================================================== --}}

    <div
        id="applicantDetailModal"
        style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.65);z-index:10000;overflow-y:auto;padding:20px"
    >

        <div class="card"
             style="max-width:750px;margin:20px auto;padding:25px">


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
                    class="button"
                    onclick="closeApplicantDetail()"
                >
                    ✕
                </button>

            </div>


            <div id="applicantDetailContent">
                Memuat data pelamar...
            </div>

        </div>

    </div>


    {{-- FORM HAPUS --}}

    <form
        id="applicantDeleteForm"
        method="POST"
        style="display:none"
    >

        @csrf
        @method('DELETE')

    </form>

@endif



{{-- =====================================================
     3. LOWONGAN KERJA
     MANAJEMEN LOWONGAN
====================================================== --}}

@if ($dashboardPage === 'vacancies')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                RECRUITMENT MANAGEMENT
            </div>

            <h1>Lowongan Kerja</h1>

            <p>
                Informasi kebutuhan tenaga kerja dan status
                publikasi lowongan perusahaan.
            </p>

        </div>

    </section>


    {{-- STATISTIK LOWONGAN --}}

    <section class="stats-grid">

        <article class="stat-card">
            <div class="stat-label">Total Lowongan</div>
            <div class="stat-number">
                {{ number_format($totalVacancies, 0, ',', '.') }}
            </div>
            <div class="stat-description">Seluruh lowongan tersimpan.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Published</div>
            <div class="stat-number">
                {{ number_format($activeVacancies, 0, ',', '.') }}
            </div>
            <div class="stat-description">Lowongan aktif.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Draft</div>
            <div class="stat-number">
                {{ number_format($draftVacancies, 0, ',', '.') }}
            </div>
            <div class="stat-description">Menunggu publikasi.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Closed</div>
            <div class="stat-number">
                {{ number_format($closedVacancies, 0, ',', '.') }}
            </div>
            <div class="stat-description">Lowongan ditutup.</div>
        </article>

    </section>


    {{-- DAFTAR LOWONGAN --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Daftar Lowongan Kerja
                </div>

                <div class="card-description">
                    Data lowongan yang dikelola perusahaan.
                </div>

            </div>

            <span class="period-label">
                VACANCY MANAGEMENT
            </span>

        </div>


        @if ($hasVacancies && $vacancyRows->isNotEmpty())

            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>NO.</th>
                            <th>POSISI</th>
                            <th>CABANG</th>
                            <th>JENIS PEKERJAAN</th>
                            <th>BATAS PENDAFTARAN</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>


                    <tbody>

                        @foreach ($vacancyRows as $index => $vacancy)

                            @php

                                $vStatus = strtolower(
                                    trim((string) ($vacancy->status ?? 'draft'))
                                );

                                $vStatusClass = $vStatus === 'published'
                                    ? 'success'
                                    : (
                                        $vStatus === 'closed'
                                            ? 'danger'
                                            : 'warning'
                                    );

                            @endphp

                            <tr>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="applicant-name">
                                        {{ $vacancy->title ?? '-' }}
                                    </div>
                                    <span class="applicant-email">
                                        {{ \Illuminate\Support\Str::limit($vacancy->description ?? '', 70) }}
                                    </span>
                                </td>

                                <td>{{ $vacancy->branch ?? '-' }}</td>

                                <td>{{ $vacancy->employment_type ?? '-' }}</td>

                                <td>
                                    {{ $vacancy->deadline
                                        ? \Illuminate\Support\Carbon::parse($vacancy->deadline)->format('d M Y')
                                        : 'Tidak ditentukan' }}
                                </td>

                                <td>
                                    <span class="status {{ $vStatusClass }}">
                                        {{ strtoupper($vStatus) }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">

                <strong>
                    {{ $hasVacancies
                        ? 'Belum Ada Lowongan'
                        : 'Tabel Lowongan Belum Tersedia' }}
                </strong>

                <p>
                    {{ $hasVacancies
                        ? 'Lowongan yang dibuat HRD akan ditampilkan di sini.'
                        : 'Periksa migration job_vacancies dan koneksi database.' }}
                </p>

            </div>

        @endif

    </section>

@endif



{{-- =====================================================
     4. FORMULIR MAGANG
     MANAJEMEN PESERTA DAN DOKUMEN
====================================================== --}}

@if ($dashboardPage === 'internship')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                INTERNSHIP MANAGEMENT
            </div>

            <h1>Formulir Magang</h1>

            <p>
                Kelola pendaftaran, pemeriksaan dokumen,
                status penerimaan, periode Magang,
                serta administrasi LOA dan sertifikat.
            </p>

        </div>

    </section>


    {{-- STATISTIK MAGANG --}}

    <section class="stats-grid">

        <article class="stat-card">
            <div class="stat-label">Total Pendaftar Magang</div>
            <div class="stat-number">
                {{ number_format($totalInternship, 0, ',', '.') }}
            </div>
            <div class="stat-description">Seluruh peserta terdaftar.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Peserta Diterima</div>
            <div class="stat-number">
                {{ number_format($totalInternshipPassed, 0, ',', '.') }}
            </div>
            <div class="stat-description">Peserta yang diterima HRD.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">LOA Diterbitkan</div>
            <div class="stat-number">
                {{ number_format($loaIssuedCount, 0, ',', '.') }}
            </div>
            <div class="stat-description">Dokumen penerimaan Magang.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Sertifikat Diterbitkan</div>
            <div class="stat-number">
                {{ number_format($certificateIssuedCount, 0, ',', '.') }}
            </div>
            <div class="stat-description">Dokumen penyelesaian Magang.</div>
        </article>

    </section>


    {{-- DATA PESERTA MAGANG --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Data Peserta Magang
                </div>

                <div class="card-description">
                    Identitas dan informasi pendidikan peserta.
                </div>

            </div>

            <span class="period-label">
                INTERNSHIP DATA
            </span>

        </div>


        <div class="table-wrap">

            <table class="applicant-table" id="applicantTable">

                <thead>
                    <tr>
                        <th>NAMA PESERTA</th>
                        <th>EMAIL</th>
                        <th>UNIVERSITAS</th>
                        <th>JURUSAN</th>
                        <th>SEMESTER</th>
                        <th>PERIODE MAGANG</th>
                        <th>STATUS</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse ($applicantRows as $applicant)

                        <tr class="applicant-row">

                            <td>
                                <div class="applicant-name">
                                    {{ $applicant['name'] }}
                                </div>
                            </td>

                            <td>{{ $applicant['email'] }}</td>

                            <td>
                                {{ $applicant['university'] ?? '-' }}
                            </td>

                            <td>
                                {{ $applicant['major'] ?? '-' }}
                            </td>

                            <td>
                                {{ $applicant['semester'] ?? '-' }}
                            </td>

                            <td>
                                {{ $applicant['internship_start_date'] ?? '-' }}
                                s.d.
                                {{ $applicant['internship_end_date'] ?? '-' }}
                            </td>

                            <td>
                                <span class="status {{ $applicant['status']['class'] }}">
                                    {{ $applicant['status']['label'] }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-table">
                                Belum ada pendaftar Magang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="table-footer">

            Menampilkan
            {{ $applicantPaginator?->firstItem() ?? 0 }}
            sampai
            {{ $applicantPaginator?->lastItem() ?? 0 }}
            dari
            {{ $applicantPaginator?->total() ?? 0 }}
            peserta.

        </div>


        @if ($applicantPaginator && $applicantPaginator->hasPages())

            <div class="pagination-wrap">
                {{ $applicantPaginator->withQueryString()->links() }}
            </div>

        @endif

    </section>


    {{-- =================================================
         DOKUMEN MAGANG
    ================================================== --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Status Dokumen Magang
                </div>

                <div class="card-description">
                    Pemantauan penerbitan dan pengiriman LOA
                    serta sertifikat peserta.
                </div>

            </div>

            <span class="period-label">
                DOCUMENT MANAGEMENT
            </span>

        </div>


        @if ($documentModuleAvailable)

            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>NAMA PESERTA</th>
                            <th>JENIS DOKUMEN</th>
                            <th>NOMOR DOKUMEN</th>
                            <th>EMAIL PENERIMA</th>
                            <th>STATUS DOKUMEN</th>
                            <th>STATUS EMAIL</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($internshipDocumentRows as $document)

                            @php

                                $docStatus = strtolower(
                                    (string) ($document->document_status ?? 'not_issued')
                                );

                                $emailStatus = strtolower(
                                    (string) ($document->email_status ?? 'pending')
                                );

                            @endphp

                            <tr>

                                <td>
                                    {{ $document->full_name ?? 'Peserta #' . $document->application_id }}
                                </td>

                                <td>
                                    {{ strtoupper($document->document_type ?? '-') }}
                                </td>

                                <td>
                                    {{ $document->document_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $document->recipient_email
                                        ?? $document->application_email
                                        ?? '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $docStatus === 'issued' ? 'success' : 'warning' }}">
                                        {{ strtoupper($docStatus) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="status {{
                                        $emailStatus === 'sent'
                                            ? 'success'
                                            : ($emailStatus === 'failed' ? 'danger' : 'warning')
                                    }}">
                                        {{ strtoupper($emailStatus) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-table">
                                    Belum ada dokumen Magang yang diterbitkan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">
                <strong>Modul Dokumen Belum Terhubung</strong>
                <p>
                    Tabel internship_documents belum tersedia.
                    Penerbitan dan pengiriman dokumen memerlukan
                    integrasi Controller dan Mail.
                </p>
            </div>

        @endif

    </section>

@endif



{{-- =====================================================
     5. JADWAL SELEKSI
     MANAJEMEN AGENDA WAWANCARA
====================================================== --}}

@if ($dashboardPage === 'schedule')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                RECRUITMENT SELECTION PROCESS
            </div>

            <h1>Jadwal Seleksi</h1>

            <p>
                Pantau agenda wawancara, tahapan seleksi,
                pewawancara, waktu, dan lokasi kegiatan.
            </p>

        </div>

    </section>


    {{-- STATISTIK JADWAL --}}

    <section class="stats-grid">

        <article class="stat-card">
            <div class="stat-label">Total Jadwal</div>
            <div class="stat-number">
                {{ number_format($totalSchedules, 0, ',', '.') }}
            </div>
            <div class="stat-description">Seluruh agenda seleksi.</div>
        </article>

        <article class="stat-card">
            <div class="stat-label">Jadwal Mendatang</div>
            <div class="stat-number">
                {{ number_format($upcomingSchedules, 0, ',', '.') }}
            </div>
            <div class="stat-description">Agenda yang belum berlangsung.</div>
        </article>

    </section>


    {{-- DAFTAR JADWAL --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Agenda Seleksi dan Wawancara
                </div>

                <div class="card-description">
                    Daftar jadwal seleksi yang tersimpan dalam sistem.
                </div>

            </div>

            <span class="period-label">
                SELECTION SCHEDULE
            </span>

        </div>


        @if ($scheduleModuleAvailable)

            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>POSISI</th>
                            <th>TAHAPAN</th>
                            <th>TANGGAL</th>
                            <th>JAM</th>
                            <th>PEWAWANCARA</th>
                            <th>LOKASI</th>
                            <th>KEHADIRAN</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($scheduleRows as $schedule)

                            <tr>

                                <td>
                                    {{ $schedule->full_name ?? 'Pelamar #' . $schedule->application_id }}
                                </td>

                                <td>
                                    {{ $schedule->position ?? '-' }}
                                </td>

                                <td>
                                    {{ $schedule->stage ?? '-' }}
                                </td>

                                <td>
                                    {{ $schedule->scheduled_at
                                        ? \Illuminate\Support\Carbon::parse($schedule->scheduled_at)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $schedule->scheduled_at
                                        ? \Illuminate\Support\Carbon::parse($schedule->scheduled_at)->format('H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $schedule->interviewer_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $schedule->location ?? $schedule->meeting_link ?? '-' }}
                                </td>

                                <td>

                                    <span class="status {{
                                        strtolower((string) ($schedule->attendance_status ?? 'pending')) === 'present'
                                            ? 'success'
                                            : 'warning'
                                    }}">
                                        {{ strtoupper($schedule->attendance_status ?? 'PENDING') }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="empty-table">
                                    Belum ada jadwal seleksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">

                <strong>Modul Jadwal Belum Tersedia</strong>

                <p>
                    Tabel selection_schedules belum tersedia.
                    Modul ini membutuhkan migration, Controller,
                    dan route pengelolaan jadwal.
                </p>

            </div>

        @endif

    </section>

@endif



{{-- =====================================================
     6. HASIL SELEKSI
     PENILAIAN DAN KEPUTUSAN
====================================================== --}}

@if ($dashboardPage === 'results')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                SELECTION EVALUATION
            </div>

            <h1>Hasil Seleksi</h1>

            <p>
                Pantau penilaian, evaluasi, keputusan penerimaan,
                dan riwayat perubahan status pelamar.
            </p>

        </div>

    </section>


    {{-- STATISTIK HASIL --}}

    <section class="stats-grid">

        <article class="stat-card">

            <div class="stat-label">
                Total Hasil Penilaian
            </div>

            <div class="stat-number">
                {{ number_format($totalSelectionResults, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Seluruh hasil tahapan seleksi.
            </div>

        </article>


        <article class="stat-card">

            <div class="stat-label">
                Riwayat Seleksi
            </div>

            <div class="stat-number">
                {{ number_format($totalSelectionHistories, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Perubahan status yang tercatat.
            </div>

        </article>


        <article class="stat-card">

            <div class="stat-label">
                Pelamar Diterima
            </div>

            <div class="stat-number">
                {{ number_format($passedApplications, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Berdasarkan status lamaran.
            </div>

        </article>

    </section>


    {{-- HASIL PENILAIAN --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Hasil Penilaian Seleksi
                </div>

                <div class="card-description">
                    Rekapitulasi nilai dan keputusan setiap tahapan.
                </div>

            </div>

            <span class="period-label">
                SELECTION RESULTS
            </span>

        </div>


        @if ($resultModuleAvailable)

            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>

                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>POSISI</th>
                            <th>TAHAPAN</th>
                            <th>NILAI</th>
                            <th>EVALUATOR</th>
                            <th>KEPUTUSAN</th>
                            <th>TANGGAL PENILAIAN</th>
                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($selectionResultRows as $result)

                            @php

                                $decision = strtolower(
                                    (string) ($result->decision ?? 'menunggu')
                                );

                                $decisionClass = in_array(
                                    $decision,
                                    ['lolos', 'diterima', 'passed', 'accepted'],
                                    true
                                )
                                    ? 'success'
                                    : (
                                        in_array($decision, ['ditolak', 'rejected'], true)
                                            ? 'danger'
                                            : 'warning'
                                    );

                            @endphp

                            <tr>

                                <td>
                                    {{ $result->full_name ?? 'Pelamar #' . $result->application_id }}
                                </td>

                                <td>
                                    {{ $result->position ?? '-' }}
                                </td>

                                <td>
                                    {{ $result->stage ?? '-' }}
                                </td>

                                <td>
                                    {{ $result->score ?? '-' }}
                                </td>

                                <td>
                                    {{ $result->evaluator_name ?? '-' }}
                                </td>

                                <td>
                                    <span class="status {{ $decisionClass }}">
                                        {{ strtoupper($decision) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $result->evaluated_at
                                        ? \Illuminate\Support\Carbon::parse($result->evaluated_at)->format('d M Y H:i')
                                        : '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="empty-table">
                                    Belum ada hasil penilaian seleksi.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">

                <strong>Data Penilaian Belum Tersedia</strong>

                <p>
                    Tabel selection_results belum tersedia.
                </p>

            </div>

        @endif

    </section>


    {{-- RIWAYAT SELEKSI --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Riwayat Perubahan Status
                </div>

                <div class="card-description">
                    Rekam jejak perubahan status pelamar.
                </div>

            </div>

            <span class="period-label">
                SELECTION HISTORY
            </span>

        </div>


        @if ($historyModuleAvailable)

            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>STATUS SEBELUMNYA</th>
                            <th>STATUS TERBARU</th>
                            <th>CATATAN</th>
                            <th>HRD</th>
                            <th>TANGGAL</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($selectionHistoryRows as $history)

                            <tr>

                                <td>
                                    {{ $history->full_name ?? 'Pelamar #' . $history->application_id }}
                                </td>

                                <td>
                                    {{ $history->old_status ?? '-' }}
                                </td>

                                <td>
                                    <span class="status info">
                                        {{ $history->new_status ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $history->notes ?? '-' }}
                                </td>

                                <td>
                                    {{ $history->changed_by ?? '-' }}
                                </td>

                                <td>
                                    {{ $history->created_at
                                        ? \Illuminate\Support\Carbon::parse($history->created_at)->format('d M Y H:i')
                                        : '-' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-table">
                                    Belum ada riwayat perubahan status.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-state">
                <strong>Riwayat Seleksi Belum Tersedia</strong>
                <p>
                    Tabel selection_histories belum tersedia.
                </p>
            </div>

        @endif

    </section>

@endif



{{-- =====================================================
     7. LAPORAN REKRUTMEN
     EXECUTIVE REPORTING DAN SIE
====================================================== --}}

@if ($dashboardPage === 'reports')

    <section class="welcome">

        <div class="welcome-content">

            <div class="welcome-label">
                EXECUTIVE REPORTING & ANALYTICS
            </div>

            <h1>Laporan Rekrutmen</h1>

            <p>
                Analisis dan evaluasi kinerja rekrutmen
                berdasarkan data operasional perusahaan.
            </p>

        </div>

    </section>


    {{-- =================================================
         FILTER LAPORAN
    ================================================== --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Filter Laporan Rekrutmen
                </div>

                <div class="card-description">
                    Tentukan periode, jenis lamaran, dan cabang.
                </div>

            </div>

            <span class="period-label">
                REPORT FILTER
            </span>

        </div>


        <form
            method="GET"
            action="{{ route('hrd.dashboard') }}"
            style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:13px;align-items:end"
        >

            <input type="hidden" name="page" value="reports">


            <div>

                <label>Dari Tanggal</label>

                <input
                    type="date"
                    name="from"
                    value="{{ $reportFrom }}"
                    class="form-control"
                >

            </div>


            <div>

                <label>Sampai Tanggal</label>

                <input
                    type="date"
                    name="to"
                    value="{{ $reportTo }}"
                    class="form-control"
                >

            </div>


            <div>

                <label>Jenis Lamaran</label>

                <select name="job_type" class="form-control">

                    <option value="">Semua Jenis</option>

                    <option value="staff"
                        {{ $reportType === 'staff' ? 'selected' : '' }}>
                        Staff
                    </option>

                    <option value="internship"
                        {{ $reportType === 'internship' ? 'selected' : '' }}>
                        Magang
                    </option>

                </select>

            </div>


            <div>

                <label>Cabang</label>

                <input
                    type="text"
                    name="branch"
                    value="{{ $reportBranch }}"
                    placeholder="Semua Cabang"
                    class="form-control"
                >

            </div>


            <div style="display:flex;gap:8px">

                <button type="submit" class="button button-orange">
                    Terapkan
                </button>

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
                    class="button"
                >
                    Reset
                </a>

            </div>

        </form>

    </section>


    {{-- =================================================
         KPI LAPORAN
    ================================================== --}}

    <section class="stats-grid">

        <article class="stat-card">

            <div class="stat-label">
                Total Pendaftar
            </div>

            <div class="stat-number">
                {{ number_format($reportSummary['total'] ?? 0, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Sesuai filter laporan.
            </div>

        </article>


        <article class="stat-card">

            <div class="stat-label">
                Pelamar Diterima
            </div>

            <div class="stat-number">
                {{ number_format($reportSummary['passed'] ?? 0, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Hasil seleksi berhasil.
            </div>

        </article>


        <article class="stat-card">

            <div class="stat-label">
                Pelamar Ditolak
            </div>

            <div class="stat-number">
                {{ number_format($reportSummary['rejected'] ?? 0, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Tidak lolos seleksi.
            </div>

        </article>


        <article class="stat-card">

            <div class="stat-label">
                Dalam Proses
            </div>

            <div class="stat-number">
                {{ number_format($reportSummary['in_process'] ?? 0, 0, ',', '.') }}
            </div>

            <div class="stat-description">
                Belum memperoleh keputusan akhir.
            </div>

        </article>

    </section>


    {{-- =================================================
         REKAPITULASI BULANAN
    ================================================== --}}

    <section class="card table-card">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Rekapitulasi Pendaftaran Bulanan
                </div>

                <div class="card-description">
                    Perkembangan jumlah pendaftaran dan penerimaan.
                </div>

            </div>

            <span class="period-label">
                MONTHLY REPORT
            </span>

        </div>


        <div class="table-wrap">

            <table class="applicant-table" id="reportTable">

                <thead>

                    <tr>
                        <th>PERIODE</th>
                        <th>TOTAL PENDAFTAR</th>
                        <th>DITERIMA</th>
                        <th>DITOLAK</th>
                        <th>STAFF</th>
                        <th>MAGANG</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse ($chartMonths as $month)

                        <tr>

                            <td>
                                <strong class="applicant-name">
                                    {{ $month['label'] }}
                                </strong>
                            </td>

                            <td>
                                {{ number_format($month['total'], 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($month['passed'], 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($month['rejected'], 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($month['staff'], 0, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($month['internship'], 0, ',', '.') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-table">
                                Belum tersedia data laporan bulanan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="table-footer">

            Sumber data: job_applications.

        </div>

    </section>


    {{-- EKSPOR LAPORAN --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Ekspor Laporan
                </div>

                <div class="card-description">
                    Unduh rekapitulasi bulanan dalam format CSV.
                </div>

            </div>

        </div>


        <button
            type="button"
            class="button button-orange"
            onclick="exportRecruitmentReport()"
        >
            ↓ &nbsp; Unduh Rekap CSV
        </button>

    </section>


    {{-- =================================================
         WHAT-IF ANALYSIS
    ================================================== --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Simulasi Kebutuhan Penerimaan
                </div>

                <div class="card-description">
                    Simulasi jumlah kandidat berdasarkan target
                    penerimaan dan asumsi tingkat kelulusan.
                </div>

            </div>

            <span class="period-label">
                WHAT-IF ANALYSIS
            </span>

        </div>


        <form
            method="GET"
            action="{{ route('hrd.dashboard') }}"
            style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:13px;align-items:end"
        >

            <input type="hidden" name="page" value="reports">


            <div>

                <label>Jenis Rekrutmen</label>

                <select name="whatif_type" class="form-control">

                    <option value="all"
                        {{ ($whatIfForm['job_type'] ?? 'all') === 'all' ? 'selected' : '' }}>
                        Semua Jenis
                    </option>

                    <option value="staff"
                        {{ ($whatIfForm['job_type'] ?? '') === 'staff' ? 'selected' : '' }}>
                        Staff
                    </option>

                    <option value="internship"
                        {{ ($whatIfForm['job_type'] ?? '') === 'internship' ? 'selected' : '' }}>
                        Magang
                    </option>

                </select>

            </div>


            <div>

                <label>Cabang</label>

                <select name="whatif_branch" class="form-control">

                    <option value="">
                        Semua Cabang
                    </option>

                    @foreach ($branchAnalytics as $branch)

                        <option
                            value="{{ $branch->label }}"
                            {{ ($whatIfForm['branch'] ?? '') === $branch->label ? 'selected' : '' }}
                        >
                            {{ $branch->label }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div>

                <label>Target Penerimaan</label>

                <input
                    type="number"
                    name="whatif_target"
                    min="0"
                    max="10000"
                    value="{{ $whatIfForm['target_hires'] ?? 10 }}"
                    class="form-control"
                    required
                >

            </div>


            <div>

                <label>Asumsi Kelulusan (%)</label>

                <input
                    type="number"
                    name="whatif_pass_rate"
                    min="1"
                    max="100"
                    step="0.1"
                    value="{{ $whatIfForm['pass_rate'] ?? 25 }}"
                    class="form-control"
                    required
                >

            </div>


            <div>

                <button type="submit" class="button button-orange">
                    Hitung Simulasi
                </button>

            </div>

        </form>


        {{-- HASIL SIMULASI --}}

        <div class="stats-grid" style="margin-top:20px">

            <article class="stat-card">

                <div class="stat-label">
                    Kandidat Aktual
                </div>

                <div class="stat-number">
                    {{ number_format($whatIfResult['actual_candidates'] ?? 0, 0, ',', '.') }}
                </div>

            </article>


            <article class="stat-card">

                <div class="stat-label">
                    Estimasi Diterima
                </div>

                <div class="stat-number">
                    {{ number_format($whatIfResult['estimated_accepted'] ?? 0, 0, ',', '.') }}
                </div>

            </article>


            <article class="stat-card">

                <div class="stat-label">
                    Kebutuhan Kandidat
                </div>

                <div class="stat-number">
                    {{ number_format($whatIfResult['required_candidates'] ?? 0, 0, ',', '.') }}
                </div>

            </article>


            <article class="stat-card">

                <div class="stat-label">
                    Tambahan Kandidat
                </div>

                <div class="stat-number">
                    {{ number_format($whatIfResult['additional_candidates'] ?? 0, 0, ',', '.') }}
                </div>

            </article>

        </div>


        <div class="chart-note">
            Simulasi menggunakan data aktual sebagai baseline.
            Perhitungan tidak mengubah data operasional MySQL.
        </div>

    </section>


    {{-- =================================================
         PEMETAAN RPS SIE
    ================================================== --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Pemetaan Capaian Pembelajaran SIE
                </div>

                <div class="card-description">
                    Hubungan implementasi sistem HRD dengan
                    capaian pembelajaran Sistem Informasi Eksekutif.
                </div>

            </div>

            <span class="period-label">
                CPMK SIE
            </span>

        </div>


        <div class="table-wrap">

            <table class="applicant-table">

                <thead>

                    <tr>
                        <th>CPMK</th>
                        <th>CAPAIAN PEMBELAJARAN</th>
                        <th>IMPLEMENTASI PROJECT</th>
                        <th>BUKTI</th>
                    </tr>

                </thead>


                <tbody>

                    @foreach ($sieCpmks as $cpmk)

                        <tr>

                            <td>
                                <span class="status info">
                                    {{ $cpmk['code'] }}
                                </span>
                            </td>

                            <td>

                                <strong>
                                    {{ $cpmk['title'] }}
                                </strong>

                                <p class="applicant-email">
                                    {{ $cpmk['outcome'] }}
                                </p>

                            </td>

                            <td>
                                {{ $cpmk['implementation'] }}
                            </td>

                            <td>
                                {{ $cpmk['evidence'] }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>


        <div class="table-footer">

            Mata Kuliah:
            {{ $sieCourse['name'] }}

            |

            Kode:
            {{ $sieCourse['code'] }}

            |

            {{ $sieCourse['credits'] }} SKS

        </div>

    </section>


    {{-- =================================================
         ETL REPORT
    ================================================== --}}

    <section class="card page-section">

        <div class="card-header">

            <div>

                <div class="card-title">
                    Ringkasan Proses ETL
                </div>

                <div class="card-description">
                    Proses pengolahan data operasional menjadi
                    informasi eksekutif.
                </div>

            </div>

            <span class="period-label">
                ETL
            </span>

        </div>


        <div class="content-grid">

            @foreach ($etlMetrics as $etl)

                <article class="card">

                    <div class="card-title">
                        {{ $etl['stage'] }}
                    </div>

                    <div class="stat-number">
                        {{ number_format($etl['count'], 0, ',', '.') }}
                    </div>

                    <div class="card-description">
                        {{ $etl['description'] }}
                    </div>

                </article>

            @endforeach

        </div>

    </section>

@endif