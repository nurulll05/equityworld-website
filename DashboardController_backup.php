
{{-- =====================================================
     1. BERANDA HRD
     EXECUTIVE RECRUITMENT DASHBOARD
====================================================== --}}

@if ($dashboardPage === 'home')

    @php
        /*
        |--------------------------------------------------------------------------
        | PENGOLAHAN DATA RINGKASAN
        |--------------------------------------------------------------------------
        */

        $dashboardTotal = max(1, (int) $totalApplications);

        $acceptedCount = min(
            (int) $passedApplications,
            (int) $totalApplications
        );

        $rejectedCount = min(
            (int) $totalRejected,
            max(0, (int) $totalApplications - $acceptedCount)
        );

        $processCount = min(
            (int) $totalInProcess,
            max(0, (int) $totalApplications - $acceptedCount - $rejectedCount)
        );

        $otherCount = max(
            0,
            (int) $totalApplications - $acceptedCount - $rejectedCount - $processCount
        );

        /*
        |--------------------------------------------------------------------------
        | PERSENTASE GRAFIK LINGKARAN
        |--------------------------------------------------------------------------
        */

        $acceptedDegree = ($acceptedCount / $dashboardTotal) * 360;

        $processDegree = ($processCount / $dashboardTotal) * 360;

        $rejectedDegree = ($rejectedCount / $dashboardTotal) * 360;

        $acceptedEnd = $acceptedDegree;

        $processEnd = $acceptedEnd + $processDegree;

        $rejectedEnd = $processEnd + $rejectedDegree;

        $donutBackground = "conic-gradient(
            #16865b 0deg {$acceptedEnd}deg,
            #f7941d {$acceptedEnd}deg {$processEnd}deg,
            #dc3545 {$processEnd}deg {$rejectedEnd}deg,
            #dbe3ed {$rejectedEnd}deg 360deg
        )";

        $acceptedPercentage = round(
            ($acceptedCount / $dashboardTotal) * 100,
            1
        );

        $processPercentage = round(
            ($processCount / $dashboardTotal) * 100,
            1
        );

        $rejectedPercentage = round(
            ($rejectedCount / $dashboardTotal) * 100,
            1
        );

        $otherPercentage = round(
            ($otherCount / $dashboardTotal) * 100,
            1
        );

        /*
        |--------------------------------------------------------------------------
        | NILAI MAKSIMUM ANALISIS CABANG DAN POSISI
        |--------------------------------------------------------------------------
        */

        $maxBranchTotal = max(
            1,
            (int) $branchAnalytics->max('total')
        );

        $maxPositionTotal = max(
            1,
            (int) $positionAnalytics->max('total')
        );

        /*
        |--------------------------------------------------------------------------
        | DOKUMEN MAGANG YANG GAGAL DIKIRIM
        |--------------------------------------------------------------------------
        */

        $failedDocumentCount = $documentModuleAvailable
            ? $internshipDocumentRows->where('email_status', 'failed')->count()
            : 0;

    @endphp


    {{-- =================================================
         A. SAMBUTAN HRD
    ================================================== --}}

    <section class="welcome" id="top">

        <div class="welcome-content">

            <div class="welcome-label">
                HUMAN RESOURCE & RECRUITMENT MANAGEMENT
            </div>

            <h1>
                Selamat Datang, {{ $displayName }}.
            </h1>

            <p>
                Pantau aktivitas rekrutmen, perkembangan pelamar,
                hasil seleksi, dan kebutuhan tenaga kerja perusahaan.
            </p>

        </div>

        <div class="welcome-date">
            📅 &nbsp; {{ $today }}
        </div>

    </section>


    {{-- =================================================
         B. RINGKASAN KPI
         CPMK 01.1
    ================================================== --}}

    <section id="ringkasan">

        <div class="section-heading">

            <div>
                <div class="section-title">
                    Ringkasan Rekrutmen
                </div>

                <div class="section-subtitle">
                    Indikator utama aktivitas rekrutmen perusahaan.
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
                    {{ number_format($totalApplications, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Seluruh pendaftaran Staff dan Magang.
                </div>

            </article>


            {{-- PELAMAR DITERIMA --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Diterima / Lolos
                    </span>

                    <div class="stat-icon icon-green">
                        ✓
                    </div>

                </div>

                <div class="stat-number">
                    {{ number_format($passedApplications, 0, ',', '.') }}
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
                    {{ number_format($totalInProcess, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Pelamar yang masih menjalani seleksi.
                </div>

            </article>


            {{-- LOWONGAN AKTIF --}}

            <article class="stat-card">

                <div class="stat-top">

                    <span class="stat-label">
                        Lowongan Aktif
                    </span>

                    <div class="stat-icon icon-purple">
                        ▣
                    </div>

                </div>

                <div class="stat-number">
                    {{ $activeVacancies !== null
                        ? number_format($activeVacancies, 0, ',', '.')
                        : '—' }}
                </div>

                <div class="stat-description">
                    {{ $vacancyDescription }}
                </div>

            </article>

        </div>

    </section>


    {{-- =================================================
         C. GRAFIK PERKEMBANGAN REKRUTMEN
         CPMK 01.3 DAN 02.2
    ================================================== --}}

    <section class="content-grid">

        {{-- GRAFIK BATANG --}}

        <article class="card" id="grafik">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Tren Pendaftaran dan Penerimaan
                    </div>

                    <div class="card-description">
                        Perbandingan jumlah pendaftar dan pelamar
                        yang diterima selama enam bulan terakhir.
                    </div>
                </div>

                <span class="period-label">
                    6 BULAN
                </span>

            </div>


            <div class="chart-legend">

                <div class="legend-item">
                    <span class="legend-dot" style="background:#f7941d"></span>
                    Pendaftar
                </div>

                <div class="legend-item">
                    <span class="legend-dot" style="background:#102b50"></span>
                    Diterima
                </div>

            </div>


            <div class="chart-area">

                @foreach ($chartMonths as $month)

                    <div class="month-column">

                        <div class="bar-pair">

                            <div
                                class="bar bar-total"
                                title="Pendaftar: {{ $month['total'] }}"
                                style="height:{{ $month['total'] > 0
                                    ? max(3, ($month['total'] / $chartMax) * 100)
                                    : 0 }}%"
                            ></div>


                            <div
                                class="bar bar-passed"
                                title="Diterima: {{ $month['passed'] }}"
                                style="height:{{ $month['passed'] > 0
                                    ? max(3, ($month['passed'] / $chartMax) * 100)
                                    : 0 }}%"
                            ></div>

                        </div>

                        <span class="month-label">
                            {{ $month['label'] }}
                        </span>

                    </div>

                @endforeach

            </div>


            <div class="chart-note">
                Sumber data: job_applications.
            </div>

        </article>


        {{-- GRAFIK LINGKARAN --}}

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
                    STATUS ANALYSIS
                </span>

            </div>


            <div style="display:flex;justify-content:center;align-items:center;padding:18px 0">

                <div
                    role="img"
                    aria-label="Grafik distribusi status pelamar"
                    style="
                        width:190px;
                        height:190px;
                        max-width:100%;
                        border-radius:50%;
                        background:{{ $donutBackground }};
                        display:flex;
                        align-items:center;
                        justify-content:center;
                    "
                >

                    <div
                        style="
                            width:112px;
                            height:112px;
                            border-radius:50%;
                            background:#fff;
                            display:flex;
                            flex-direction:column;
                            justify-content:center;
                            align-items:center;
                        "
                    >

                        <strong style="font-size:26px;color:#102b50">
                            {{ number_format($totalApplications, 0, ',', '.') }}
                        </strong>

                        <span style="font-size:10px;color:#8793a5">
                            Total Pelamar
                        </span>

                    </div>

                </div>

            </div>


            {{-- LEGENDA STATUS --}}

            <div style="display:grid;gap:12px">

                <a
                    href="{{ route('hrd.dashboard', [
                        'page' => 'home',
                        'drilldown' => 'passed'
                    ]) }}"
                    style="display:flex;justify-content:space-between;align-items:center;text-decoration:none"
                >

                    <div class="legend-item">

                        <span class="legend-dot" style="background:#16865b"></span>

                        <span> Diterima </span>

                    </div>

                    <strong style="color:#102b50">
                        {{ number_format($acceptedCount, 0, ',', '.') }}
                        ({{ $acceptedPercentage }}%)
                    </strong>

                </a>


                <div style="display:flex;justify-content:space-between;align-items:center">

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#f7941d"></span>
                        Dalam Proses
                    </div>

                    <strong style="color:#102b50">
                        {{ number_format($processCount, 0, ',', '.') }}
                        ({{ $processPercentage }}%)
                    </strong>

                </div>


                <a
                    href="{{ route('hrd.dashboard', [
                        'page' => 'home',
                        'drilldown' => 'rejected'
                    ]) }}"
                    style="display:flex;justify-content:space-between;align-items:center;text-decoration:none"
                >

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#dc3545"></span>
                        Tidak Diterima
                    </div>

                    <strong style="color:#102b50">
                        {{ number_format($rejectedCount, 0, ',', '.') }}
                        ({{ $rejectedPercentage }}%)
                    </strong>

                </a>


                <div style="display:flex;justify-content:space-between;align-items:center">

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#dbe3ed"></span>
                        Menunggu / Lainnya
                    </div>

                    <strong style="color:#102b50">
                        {{ number_format($otherCount, 0, ',', '.') }}
                        ({{ $otherPercentage }}%)
                    </strong>

                </div>

            </div>


            <div class="chart-note">
                Persentase dihitung dari seluruh pendaftaran.
            </div>

        </article>

    </section>


    {{-- =================================================
         D. ANALISIS CABANG DAN POSISI
         CPMK 01.3
    ================================================== --}}

    <section class="content-grid">

        {{-- ANALISIS CABANG --}}

        <article class="card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Pendaftar Berdasarkan Cabang
                    </div>

                    <div class="card-description">
                        Distribusi pelamar pada setiap cabang.
                    </div>
                </div>

                <span class="period-label">
                    BRANCH
                </span>

            </div>


            @forelse ($branchAnalytics as $branch)

                <a
                    href="{{ route('hrd.dashboard', [
                        'page' => 'home',
                        'drilldown' => 'branch',
                        'value' => $branch->label
                    ]) }}"
                    style="display:block;text-decoration:none;margin-bottom:17px"
                >

                    <div style="display:flex;justify-content:space-between;gap:10px;margin-bottom:7px">

                        <strong style="font-size:12px;color:#102b50">
                            {{ $branch->label }}
                        </strong>

                        <strong style="font-size:12px;color:#64748b">
                            {{ number_format($branch->total, 0, ',', '.') }}
                        </strong>

                    </div>


                    <div style="height:9px;background:#e8edf4;border-radius:20px;overflow:hidden">

                        <div
                            style="
                                width:{{ min(100, ((int) $branch->total / $maxBranchTotal) * 100) }}%;
                                height:100%;
                                background:#f7941d;
                                border-radius:20px;
                            "
                        ></div>

                    </div>

                </a>

            @empty

                <div class="empty-state">
                    <strong>Belum ada data cabang</strong>
                    <p>Data akan muncul setelah pendaftaran tersimpan.</p>
                </div>

            @endforelse


            <div class="chart-note">
                Klik nama cabang untuk melihat detail pelamar.
            </div>

        </article>


        {{-- ANALISIS POSISI --}}

        <article class="card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Pendaftar Berdasarkan Posisi
                    </div>

                    <div class="card-description">
                        Posisi dengan jumlah pendaftar terbanyak.
                    </div>
                </div>

                <span class="period-label">
                    POSITION
                </span>

            </div>


            @forelse ($positionAnalytics as $position)

                <a
                    href="{{ route('hrd.dashboard', [
                        'page' => 'home',
                        'drilldown' => 'position',
                        'value' => $position->label
                    ]) }}"
                    style="display:block;text-decoration:none;margin-bottom:17px"
                >

                    <div style="display:flex;justify-content:space-between;gap:10px;margin-bottom:7px">

                        <strong style="font-size:12px;color:#102b50">
                            {{ $position->label }}
                        </strong>

                        <strong style="font-size:12px;color:#64748b">
                            {{ number_format($position->total, 0, ',', '.') }}
                        </strong>

                    </div>


                    <div style="height:9px;background:#e8edf4;border-radius:20px;overflow:hidden">

                        <div
                            style="
                                width:{{ min(100, ((int) $position->total / $maxPositionTotal) * 100) }}%;
                                height:100%;
                                background:#102b50;
                                border-radius:20px;
                            "
                        ></div>

                    </div>

                </a>

            @empty

                <div class="empty-state">
                    <strong>Belum ada data posisi</strong>
                    <p>Data akan muncul setelah pendaftaran tersimpan.</p>
                </div>

            @endforelse


            <div class="chart-note">
                Klik nama posisi untuk melihat detail pelamar.
            </div>

        </article>

    </section>


    {{-- =================================================
         E. HASIL DRILLDOWN
         CPMK 01.3
    ================================================== --}}

    @if (request()->filled('drilldown'))

        <section class="card page-section">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        {{ $drilldownTitle ?? 'Detail Analisis Pelamar' }}
                    </div>

                    <div class="card-description">
                        Data pelamar berdasarkan indikator yang dipilih.
                    </div>
                </div>

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'home']) }}"
                    class="button"
                >
                    Kembali ke Ringkasan
                </a>

            </div>


            <div class="table-wrap">

                <table class="applicant-table">

                    <thead>
                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>EMAIL</th>
                            <th>POSISI</th>
                            <th>JENIS LAMARAN</th>
                            <th>CABANG</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse ($drilldownRows as $row)

                            <tr>

                                <td>{{ $row['name'] }}</td>

                                <td>{{ $row['email'] }}</td>

                                <td>{{ $row['position'] }}</td>

                                <td>{{ $row['type'] }}</td>

                                <td>{{ $row['branch'] }}</td>

                                <td>

                                    <span class="status {{ $row['status']['class'] }}">
                                        {{ $row['status']['label'] }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty-table">
                                    Tidak ada data yang sesuai dengan indikator.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    @endif


    {{-- =================================================
         F. AKTIVITAS PENDAFTARAN TERBARU
    ================================================== --}}

    <section class="card table-card">

        <div class="card-header">

            <div>
                <div class="card-title">
                    Pendaftaran Terbaru
                </div>

                <div class="card-description">
                    Delapan aktivitas pendaftaran terakhir.
                </div>
            </div>

            <span class="period-label">
                RECENT APPLICATIONS
            </span>

        </div>


        <div class="table-wrap">

            <table class="applicant-table">

                <thead>
                    <tr>
                        <th>NAMA PELAMAR</th>
                        <th>JENIS LAMARAN</th>
                        <th>POSISI</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>STATUS</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse ($applicantRows as $applicant)

                        <tr>

                            <td>

                                <div class="applicant-name">
                                    {{ $applicant['name'] }}
                                </div>

                                <span class="applicant-email">
                                    {{ $applicant['email'] }}
                                </span>

                            </td>

                            <td>{{ $applicant['type'] }}</td>

                            <td>{{ $applicant['position'] }}</td>

                            <td>{{ $applicant['date'] }}</td>

                            <td>

                                <span class="status {{ $applicant['status']['class'] }}">
                                    {{ $applicant['status']['label'] }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-table">
                                Belum ada pendaftaran.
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

            pendaftaran terbaru.

        </div>

    </section>


    {{-- =================================================
         G. TINDAK LANJUT HRD
    ================================================== --}}

    <section class="content-grid">

        {{-- JADWAL SELEKSI --}}

        <article class="card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Jadwal Seleksi Mendatang
                    </div>

                    <div class="card-description">
                        Agenda seleksi yang memerlukan perhatian HRD.
                    </div>
                </div>

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
                    class="button"
                >
                    Lihat Semua
                </a>

            </div>


            @if ($scheduleModuleAvailable)

                @forelse ($scheduleRows->take(5) as $schedule)

                    <div class="agenda-item">

                        <div class="agenda-date">
                            <strong>
                                {{ $schedule->scheduled_at
                                    ? \Carbon\Carbon::parse($schedule->scheduled_at)->format('d')
                                    : '-' }}
                            </strong>

                            <span>
                                {{ $schedule->scheduled_at
                                    ? \Carbon\Carbon::parse($schedule->scheduled_at)->translatedFormat('M')
                                    : 'JADWAL' }}
                            </span>
                        </div>


                        <div class="agenda-info">

                            <strong>
                                {{ $schedule->full_name ?? 'Lamaran #' . $schedule->application_id }}
                            </strong>

                            <p>
                                {{ $schedule->stage }}
                                |
                                {{ $schedule->scheduled_at
                                    ? \Carbon\Carbon::parse($schedule->scheduled_at)->format('H:i')
                                    : '-' }}
                            </p>

                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        <strong>Belum Ada Jadwal</strong>
                        <p>Jadwal seleksi yang dibuat HRD akan muncul di sini.</p>
                    </div>

                @endforelse

            @else

                <div class="empty-state">
                    <strong>Modul Jadwal Belum Tersedia</strong>
                    <p>Hubungkan tabel jadwal seleksi untuk mengaktifkan informasi ini.</p>
                </div>

            @endif

        </article>


        {{-- DOKUMEN MAGANG --}}

        <article class="card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Tindak Lanjut Dokumen Magang
                    </div>

                    <div class="card-description">
                        Pemantauan status pengiriman dokumen peserta.
                    </div>
                </div>

                <a
                    href="{{ route('hrd.dashboard', ['page' => 'internship']) }}"
                    class="button"
                >
                    Kelola Dokumen
                </a>

            </div>


            @if ($documentModuleAvailable)

                <div class="stat-top">

                    <span class="stat-label">
                        Email Dokumen Gagal Dikirim
                    </span>

                    <div class="stat-icon icon-orange">
                        !
                    </div>

                </div>


                <div class="stat-number">
                    {{ number_format($failedDocumentCount, 0, ',', '.') }}
                </div>


                <div class="stat-description">
                    Dokumen yang memerlukan pemeriksaan atau pengiriman ulang.
                </div>


                @if ($failedDocumentCount > 0)

                    <div style="margin-top:15px">
                        <span class="status danger">
                            Memerlukan tindak lanjut
                        </span>
                    </div>

                @else

                    <div style="margin-top:15px">
                        <span class="status success">
                            Tidak ada kegagalan pengiriman
                        </span>
                    </div>

                @endif

            @else

                <div class="empty-state">
                    <strong>Modul Dokumen Belum Aktif</strong>
                    <p>
                        Status penerbitan dan email akan muncul setelah
                        tabel internship_documents tersedia.
                    </p>
                </div>

            @endif

        </article>

    </section>

@endif
