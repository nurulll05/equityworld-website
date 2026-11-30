
<div class="page-content">

    {{-- =====================================================
         NOTIFIKASI
    ====================================================== --}}

    @if (session('success'))
        <div class="card page-section"
             style="border-left:4px solid #16865b;background:#f0fdf4">

            <strong style="color:#16865b">
                {{ session('success') }}
            </strong>

        </div>
    @endif

    @if (session('error'))
        <div class="card page-section"
             style="border-left:4px solid #c84c4c;background:#fef2f2">

            <strong style="color:#c84c4c">
                {{ session('error') }}
            </strong>

        </div>
    @endif


    {{-- =====================================================
         1. BERANDA HRD
    ====================================================== --}}

    @if ($dashboardPage === 'home')

        <section class="welcome" id="top">

            <div class="welcome-content">

                <div class="welcome-label">
                    Human Resource & Recruitment Management
                </div>

                <h1>
                    Selamat Datang, {{ $displayName }}.
                </h1>

                <p>
                    Selamat bekerja di Portal Human Resources
                    Equityworld Futures. Kelola proses rekrutmen,
                    pantau perkembangan pelamar, dan koordinasikan
                    kegiatan seleksi secara terstruktur dalam satu
                    dashboard.
                </p>

            </div>

            <div class="welcome-date">
                📅 &nbsp; {{ $today }}
            </div>

        </section>


        {{-- RINGKASAN STATISTIK --}}

        <section id="ringkasan">

            <div class="section-heading">

                <div>
                    <div class="section-title">
                        Ringkasan Rekrutmen
                    </div>

                    <div class="section-subtitle">
                        Informasi aktivitas rekrutmen perusahaan
                    </div>
                </div>

            </div>


            <div class="stats-grid">

                {{-- LOWONGAN AKTIF --}}

                <article class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Lowongan Aktif
                        </span>

                        <div class="stat-icon icon-orange">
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


                {{-- PENDAFTAR HARI INI --}}

                <article class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Pendaftar Hari Ini
                        </span>

                        <div class="stat-icon icon-blue">
                            ♙
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $todayApplications !== null
                            ? number_format($todayApplications, 0, ',', '.')
                            : '—' }}
                    </div>

                    <div class="stat-description">
                        Berdasarkan tanggal pendaftaran
                    </div>

                </article>


                {{-- TOTAL PENDAFTAR --}}

                <article class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Total Pendaftar
                        </span>

                        <div class="stat-icon icon-purple">
                            ▤
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $totalApplications !== null
                            ? number_format($totalApplications, 0, ',', '.')
                            : '—' }}
                    </div>

                    <div class="stat-description">
                        Seluruh lamaran yang tercatat
                    </div>

                </article>


                {{-- PELAMAR LOLOS --}}

                <article class="stat-card">

                    <div class="stat-top">

                        <span class="stat-label">
                            Pelamar Lolos Seleksi
                        </span>

                        <div class="stat-icon icon-green">
                            ✓
                        </div>

                    </div>

                    <div class="stat-number">
                        {{ $passedApplications !== null
                            ? number_format($passedApplications, 0, ',', '.')
                            : '—' }}
                    </div>

                    <div class="stat-description">
                        Berdasarkan status lamaran
                    </div>

                </article>

            </div>

        </section>


        {{-- GRAFIK DAN AKTIVITAS --}}

        <section class="content-grid">

            {{-- GRAFIK PENDAFTARAN --}}

            <article class="card" id="grafik">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Tren Pendaftaran Pelamar
                        </div>

                        <div class="card-description">
                            Perkembangan pendaftaran enam bulan terakhir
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

                        Pelamar Lolos
                    </div>

                </div>


                <div class="chart-area">

                    @foreach ($chartMonths as $month)

                        <div class="month-column">

                            <div class="bar-pair">

                                <div
                                    class="bar bar-total"
                                    title="Total: {{ $month['total'] }}"
                                    style="height:{{ $month['total'] > 0
                                        ? max(5, ($month['total'] / $chartMax) * 100)
                                        : 0 }}%"
                                ></div>

                                <div
                                    class="bar bar-passed"
                                    title="Lolos: {{ $month['passed'] }}"
                                    style="height:{{ $month['passed'] > 0
                                        ? max(5, ($month['passed'] / $chartMax) * 100)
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


            {{-- AKTIVITAS HRD --}}

            <article class="card">

                <div class="card-header">

                    <div>
                        <div class="card-title">
                            Aktivitas HRD
                        </div>

                        <div class="card-description">
                            Akses cepat pengelolaan rekrutmen
                        </div>
                    </div>

                </div>


                <div class="agenda-list">

                    <a
                        href="{{ route('hrd.dashboard', ['page' => 'applicants']) }}"
                        class="agenda-item"
                    >
                        <div class="agenda-date">
                            <strong>01</strong>
                            <span>STAFF</span>
                        </div>

                        <div class="agenda-info">
                            <strong>
                                Kelola Data Pelamar
                            </strong>

                            <p>
                                Periksa profil dan dokumen pelamar Staff.
                            </p>
                        </div>
                    </a>


                    <a
                        href="{{ route('hrd.dashboard', ['page' => 'internship']) }}"
                        class="agenda-item"
                    >
                        <div class="agenda-date">
                            <strong>02</strong>
                            <span>MAGANG</span>
                        </div>

                        <div class="agenda-info">
                            <strong>
                                Kelola Peserta Magang
                            </strong>

                            <p>
                                Periksa pendaftaran dan administrasi Magang.
                            </p>
                        </div>
                    </a>


                    <a
                        href="{{ route('hrd.dashboard', ['page' => 'schedule']) }}"
                        class="agenda-item"
                    >
                        <div class="agenda-date">
                            <strong>03</strong>
                            <span>JADWAL</span>
                        </div>

                        <div class="agenda-info">
                            <strong>
                                Jadwal Seleksi
                            </strong>

                            <p>
                                Pantau agenda wawancara dan seleksi.
                            </p>
                        </div>
                    </a>


                    <a
                        href="{{ route('hrd.dashboard', ['page' => 'reports']) }}"
                        class="agenda-item"
                    >
                        <div class="agenda-date">
                            <strong>04</strong>
                            <span>DATA</span>
                        </div>

                        <div class="agenda-info">
                            <strong>
                                Laporan Rekrutmen
                            </strong>

                            <p>
                                Lihat rekapitulasi pendaftaran.
                            </p>
                        </div>
                    </a>

                </div>

            </article>

        </section>


        {{-- AKTIVITAS PENDAFTARAN TERBARU --}}

        <section class="card table-card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Aktivitas Pendaftaran Terbaru
                    </div>

                    <div class="card-description">
                        Delapan data pendaftaran terbaru dari database.
                    </div>
                </div>

                <span class="period-label">
                    DATA TERBARU
                </span>

            </div>


            <div class="table-wrap">

                <table class="applicant-table" id="applicantTable">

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

                            <tr
                                class="applicant-row"
                                data-search="{{ strtolower(
                                    $applicant['name'].' '.
                                    $applicant['email'].' '.
                                    $applicant['type'].' '.
                                    $applicant['position'].' '.
                                    $applicant['status']['label']
                                ) }}"
                            >

                                <td>
                                    <div class="applicant-name">
                                        {{ $applicant['name'] }}
                                    </div>

                                    <span class="applicant-email">
                                        {{ $applicant['email'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $applicant['type'] }}
                                </td>

                                <td>
                                    {{ $applicant['position'] }}
                                </td>

                                <td>
                                    {{ $applicant['date'] }}
                                </td>

                                <td>
                                    <span class="status {{ $applicant['status']['class'] }}">
                                        {{ $applicant['status']['label'] }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-table">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Menampilkan maksimal delapan pendaftaran terbaru.
            </div>

        </section>

    @endif


    {{-- =====================================================
         2. DATA PELAMAR STAFF
    ====================================================== --}}

    @if ($dashboardPage === 'applicants')

        <section class="page-intro">

            <div class="page-intro-label">
                MANAJEMEN REKRUTMEN STAFF
            </div>

            <h1>Data Pelamar Staff</h1>

            <p>
                Kelola data identitas, pendidikan, dokumen,
                dan proses seleksi calon karyawan Equityworld Futures.
            </p>

        </section>


        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-label">
                    Total Pelamar Staff
                </div>

                <div class="stat-number">
                    {{ $applicantPaginator ? number_format($applicantPaginator->total(), 0, ',', '.') : 0 }}
                </div>

                <div class="stat-description">
                    Data pelamar Staff
                </div>

            </article>

        </section>


        <section class="card table-card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Daftar Pelamar Staff
                    </div>

                    <div class="card-description">
                        Data pelamar yang terdaftar pada sistem.
                    </div>
                </div>

                <span class="period-label">
                    STAFF
                </span>

            </div>


            <div class="table-wrap">

                <table class="applicant-table" id="applicantTable">

                    <thead>
                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>EMAIL</th>
                            <th>POSISI</th>
                            <th>TANGGAL DAFTAR</th>
                            <th>STATUS SELEKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($applicantRows as $applicant)

                            <tr
                                class="applicant-row"
                                data-search="{{ strtolower(
                                    $applicant['name'].' '.
                                    $applicant['email'].' '.
                                    $applicant['position'].' '.
                                    $applicant['status']['label']
                                ) }}"
                            >

                                <td>
                                    <span class="applicant-name">
                                        {{ $applicant['name'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $applicant['email'] }}
                                </td>

                                <td>
                                    {{ $applicant['position'] }}
                                </td>

                                <td>
                                    {{ $applicant['date'] }}
                                </td>

                                <td>
                                    <span class="status {{ $applicant['status']['class'] }}">
                                        {{ $applicant['status']['label'] }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-table">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            ♙
                                        </div>

                                        <strong>
                                            Belum Ada Pelamar Staff
                                        </strong>

                                        <p>
                                            Data pelamar Staff akan muncul
                                            setelah formulir pendaftaran berhasil dikirim.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="table-footer">

                Menampilkan
                {{ $applicantPaginator ? ($applicantPaginator->firstItem() ?? 0) : 0 }}

                sampai

                {{ $applicantPaginator ? ($applicantPaginator->lastItem() ?? 0) : 0 }}

                dari

                {{ $applicantPaginator ? $applicantPaginator->total() : 0 }}

                pelamar Staff.

            </div>

        </section>


        @if ($applicantPaginator && $applicantPaginator->hasPages())

            <div class="pagination-wrap">
                {{ $applicantPaginator->withQueryString()->links() }}
            </div>

        @endif

    @endif


    {{-- =====================================================
         3. LOWONGAN KERJA
    ====================================================== --}}

    @if ($dashboardPage === 'vacancies')

        <section class="page-intro">

            <div class="page-intro-label">
                MANAJEMEN LOWONGAN
            </div>

            <h1>Lowongan Kerja</h1>

            <p>
                Informasi kebutuhan tenaga kerja dan lowongan
                yang tersedia pada perusahaan.
            </p>

        </section>


        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-label">
                    Lowongan Aktif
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

        </section>


        <section class="card page-section">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Daftar Lowongan Kerja
                    </div>

                    <div class="card-description">
                        Data lowongan yang ditemukan pada database.
                    </div>
                </div>

                <span class="period-label">
                    DATA LOWONGAN
                </span>

            </div>


            @if ($vacancyTable && $vacancyRows->isNotEmpty())

                <div class="table-wrap">

                    <table class="applicant-table">

                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NAMA LOWONGAN</th>
                                <th>LOKASI / CABANG</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($vacancyRows as $index => $vacancy)

                                <tr>

                                    <td>
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        <span class="applicant-name">
                                            {{ $vacancyTitleColumn
                                                ? ($vacancy->{$vacancyTitleColumn} ?? 'Lowongan #' . ($index + 1))
                                                : 'Lowongan #' . ($index + 1) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $vacancyLocationColumn
                                            ? ($vacancy->{$vacancyLocationColumn} ?? 'Belum ditentukan')
                                            : 'Belum ditentukan' }}
                                    </td>

                                    <td>
                                        <span class="status success">
                                            {{ $vacancyStatusColumn
                                                ? ($vacancy->{$vacancyStatusColumn} ?? 'Aktif')
                                                : 'Aktif' }}
                                        </span>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="empty-state">

                    <div class="empty-icon">
                        ▣
                    </div>

                    <strong>
                        Belum Ada Data Lowongan
                    </strong>

                    <p>
                        @if (!$vacancyTable)

                            Tabel lowongan kerja belum ditemukan
                            pada database yang digunakan.

                        @else

                            Belum terdapat data lowongan yang dapat ditampilkan.

                        @endif
                    </p>

                </div>

            @endif

        </section>

    @endif


    {{-- =====================================================
         4. FORMULIR MAGANG
    ====================================================== --}}

    @if ($dashboardPage === 'internship')

        <section class="page-intro">

            <div class="page-intro-label">
                MANAJEMEN PROGRAM MAGANG
            </div>

            <h1>Formulir Magang</h1>

            <p>
                Kelola pendaftaran, pemeriksaan dokumen,
                penerimaan peserta, periode Magang,
                LOA, dan sertifikat peserta.
            </p>

        </section>


        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-label">
                    Total Pendaftar Magang
                </div>

                <div class="stat-number">
                    {{ $applicantPaginator ? number_format($applicantPaginator->total(), 0, ',', '.') : 0 }}
                </div>

                <div class="stat-description">
                    Pendaftaran program Magang
                </div>

            </article>

        </section>


        {{-- DAFTAR PESERTA MAGANG --}}

        <section class="card table-card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Data Peserta Magang
                    </div>

                    <div class="card-description">
                        Informasi pendaftaran peserta Magang.
                    </div>
                </div>

                <span class="period-label">
                    INTERNSHIP
                </span>

            </div>


            <div class="table-wrap">

                <table class="applicant-table" id="applicantTable">

                    <thead>
                        <tr>
                            <th>NAMA PESERTA</th>
                            <th>EMAIL</th>
                            <th>POSISI / PROGRAM</th>
                            <th>TANGGAL DAFTAR</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($applicantRows as $applicant)

                            <tr
                                class="applicant-row"
                                data-search="{{ strtolower(
                                    $applicant['name'].' '.
                                    $applicant['email'].' '.
                                    $applicant['position'].' '.
                                    $applicant['status']['label']
                                ) }}"
                            >

                                <td>
                                    <span class="applicant-name">
                                        {{ $applicant['name'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $applicant['email'] }}
                                </td>

                                <td>
                                    {{ $applicant['position'] }}
                                </td>

                                <td>
                                    {{ $applicant['date'] }}
                                </td>

                                <td>
                                    <span class="status {{ $applicant['status']['class'] }}">
                                        {{ $applicant['status']['label'] }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-table">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            🎓
                                        </div>

                                        <strong>
                                            Belum Ada Pendaftar Magang
                                        </strong>

                                        <p>
                                            Data peserta akan ditampilkan
                                            setelah formulir Magang berhasil dikirim.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="table-footer">

                Menampilkan
                {{ $applicantPaginator ? ($applicantPaginator->firstItem() ?? 0) : 0 }}

                sampai

                {{ $applicantPaginator ? ($applicantPaginator->lastItem() ?? 0) : 0 }}

                dari

                {{ $applicantPaginator ? $applicantPaginator->total() : 0 }}

                peserta Magang.

            </div>

        </section>


        @if ($applicantPaginator && $applicantPaginator->hasPages())

            <div class="pagination-wrap">
                {{ $applicantPaginator->withQueryString()->links() }}
            </div>

        @endif


        {{-- PUSAT DOKUMEN MAGANG --}}

        <section class="card page-section">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Penerbitan Dokumen Magang
                    </div>

                    <div class="card-description">
                        Administrasi penerimaan dan penyelesaian peserta Magang.
                    </div>
                </div>

                <span class="period-label">
                    DOKUMEN PESERTA
                </span>

            </div>


            <div class="content-grid">

                {{-- LOA --}}

                <div class="card">

                    <div class="stat-icon icon-blue">
                        📄
                    </div>

                    <div class="card-title" style="margin-top:12px">
                        Letter of Acceptance (LOA)
                    </div>

                    <p class="card-description" style="line-height:1.8">

                        LOA diterbitkan setelah peserta dinyatakan
                        diterima oleh HRD dan data administrasi
                        telah dinyatakan lengkap.

                    </p>

                    <div style="margin-top:14px">

                        <span class="status warning">
                            Memerlukan integrasi penerbitan
                        </span>

                    </div>

                </div>


                {{-- SERTIFIKAT --}}

                <div class="card">

                    <div class="stat-icon icon-green">
                        🎓
                    </div>

                    <div class="card-title" style="margin-top:12px">
                        Sertifikat Magang
                    </div>

                    <p class="card-description" style="line-height:1.8">

                        Sertifikat diterbitkan setelah peserta
                        menyelesaikan periode Magang dan HRD
                        mengonfirmasi penyelesaian program.

                    </p>

                    <div style="margin-top:14px">

                        <span class="status warning">
                            Memerlukan integrasi penerbitan
                        </span>

                    </div>

                </div>

            </div>


            <div class="empty-state">

                <div class="empty-icon">
                    📁
                </div>

                <strong>
                    Pusat Dokumen Peserta Magang
                </strong>

                <p>
                    Template LOA dan sertifikat akan dihubungkan
                    dengan data peserta sehingga HRD cukup menerbitkan
                    dokumen tanpa mengetik identitas peserta secara manual.
                    Pengiriman email akan menggunakan alamat yang
                    tersimpan dalam formulir pendaftaran.
                </p>

            </div>

        </section>

    @endif


    {{-- =====================================================
         5. JADWAL SELEKSI
    ====================================================== --}}

    @if ($dashboardPage === 'schedule')

        <section class="page-intro">

            <div class="page-intro-label">
                MANAJEMEN PROSES SELEKSI
            </div>

            <h1>Jadwal Seleksi</h1>

            <p>
                Pengelolaan jadwal wawancara dan kegiatan
                seleksi calon pelamar Staff maupun Magang.
            </p>

        </section>


        <section class="card page-section">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Agenda Seleksi
                    </div>

                    <div class="card-description">
                        Jadwal kegiatan rekrutmen HRD.
                    </div>
                </div>

                <span class="period-label">
                    JADWAL HRD
                </span>

            </div>


            <div class="empty-state">

                <div class="empty-icon">
                    📅
                </div>

                <strong>
                    Modul Jadwal Seleksi
                </strong>

                <p>
                    Halaman ini disiapkan untuk membuat,
                    mengubah, membatalkan, dan memantau jadwal
                    wawancara. Penyimpanan jadwal memerlukan
                    tabel dan Controller khusus agar seluruh
                    perubahan tersimpan ke database.
                </p>

            </div>

        </section>

    @endif


    {{-- =====================================================
         6. HASIL SELEKSI
    ====================================================== --}}

    @if ($dashboardPage === 'results')

        <section class="page-intro">

            <div class="page-intro-label">
                HASIL DAN EVALUASI SELEKSI
            </div>

            <h1>Hasil Seleksi</h1>

            <p>
                Pantau keputusan seleksi pelamar Staff dan Magang,
                termasuk status diterima, ditolak, dan proses evaluasi.
            </p>

        </section>


        <section class="card table-card">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Rekapitulasi Hasil Seleksi
                    </div>

                    <div class="card-description">
                        Daftar lamaran yang telah melewati status awal.
                    </div>
                </div>

                <span class="period-label">
                    HASIL SELEKSI
                </span>

            </div>


            <div class="table-wrap">

                <table class="applicant-table" id="applicantTable">

                    <thead>
                        <tr>
                            <th>NAMA PELAMAR</th>
                            <th>JENIS LAMARAN</th>
                            <th>POSISI</th>
                            <th>TANGGAL DAFTAR</th>
                            <th>HASIL SELEKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($applicantRows as $applicant)

                            <tr
                                class="applicant-row"
                                data-search="{{ strtolower(
                                    $applicant['name'].' '.
                                    $applicant['email'].' '.
                                    $applicant['type'].' '.
                                    $applicant['position'].' '.
                                    $applicant['status']['label']
                                ) }}"
                            >

                                <td>
                                    <div class="applicant-name">
                                        {{ $applicant['name'] }}
                                    </div>

                                    <span class="applicant-email">
                                        {{ $applicant['email'] }}
                                    </span>
                                </td>

                                <td>
                                    {{ $applicant['type'] }}
                                </td>

                                <td>
                                    {{ $applicant['position'] }}
                                </td>

                                <td>
                                    {{ $applicant['date'] }}
                                </td>

                                <td>
                                    <span class="status {{ $applicant['status']['class'] }}">
                                        {{ $applicant['status']['label'] }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-table">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            ✓
                                        </div>

                                        <strong>
                                            Belum Ada Hasil Seleksi
                                        </strong>

                                        <p>
                                            Hasil seleksi akan muncul
                                            setelah HRD memperbarui status pelamar.
                                        </p>

                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <div class="table-footer">

                Menampilkan
                {{ $applicantPaginator ? ($applicantPaginator->firstItem() ?? 0) : 0 }}

                sampai

                {{ $applicantPaginator ? ($applicantPaginator->lastItem() ?? 0) : 0 }}

                dari

                {{ $applicantPaginator ? $applicantPaginator->total() : 0 }}

                hasil seleksi.

            </div>

        </section>


        @if ($applicantPaginator && $applicantPaginator->hasPages())

            <div class="pagination-wrap">
                {{ $applicantPaginator->withQueryString()->links() }}
            </div>

        @endif

    @endif


    {{-- =====================================================
         7. LAPORAN REKRUTMEN
    ====================================================== --}}

    @if ($dashboardPage === 'reports')

        <section class="page-intro">

            <div class="page-intro-label">
                PELAPORAN DAN ANALITIK
            </div>

            <h1>Laporan Rekrutmen</h1>

            <p>
                Rekapitulasi data pendaftaran dan hasil seleksi
                untuk mendukung evaluasi kegiatan rekrutmen HRD.
            </p>

        </section>


        {{-- RINGKASAN LAPORAN ENAM BULAN --}}

        @php

            $reportTotal = collect($chartMonths)->sum('total');

            $reportPassed = collect($chartMonths)->sum('passed');

        @endphp


        <section class="stats-grid">

            <article class="stat-card">

                <div class="stat-label">
                    Total Pendaftar
                </div>

                <div class="stat-number">
                    {{ number_format($reportTotal, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Enam bulan terakhir
                </div>

            </article>


            <article class="stat-card">

                <div class="stat-label">
                    Pelamar Lolos
                </div>

                <div class="stat-number">
                    {{ number_format($reportPassed, 0, ',', '.') }}
                </div>

                <div class="stat-description">
                    Berdasarkan status lolos
                </div>

            </article>


            <article class="stat-card">

                <div class="stat-label">
                    Lowongan Aktif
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

        </section>


        {{-- REKAPITULASI BULANAN --}}

        <section class="card page-section">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Rekapitulasi Pendaftaran Bulanan
                    </div>

                    <div class="card-description">
                        Rincian jumlah pendaftaran selama enam bulan terakhir.
                    </div>
                </div>

                <span class="period-label">
                    LAPORAN BULANAN
                </span>

            </div>


            <div class="table-wrap">

                <table class="applicant-table" id="applicantTable">

                    <thead>
                        <tr>
                            <th>PERIODE</th>
                            <th>TOTAL PENDAFTAR</th>
                            <th>PELAМAR LOLOS</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($chartMonths as $month)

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
                                    <span class="status success">
                                        {{ number_format($month['passed'], 0, ',', '.') }}
                                    </span>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th>
                                TOTAL
                            </th>

                            <th>
                                {{ number_format($reportTotal, 0, ',', '.') }}
                            </th>

                            <th>
                                {{ number_format($reportPassed, 0, ',', '.') }}
                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>


            <div class="table-footer">
                Data bersumber dari tabel job_applications.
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
                        Unduh rekapitulasi bulanan yang ditampilkan.
                    </div>
                </div>

            </div>


            <button
                type="button"
                class="button button-orange"
                onclick="exportApplicantTable()"
            >
                ↓ &nbsp; Unduh Rekap CSV
            </button>


            <p class="card-description" style="margin-top:12px;line-height:1.8">
                File CSV dapat dibuka menggunakan Microsoft Excel.
                Ekspor PDF dan Excel XLSX memerlukan integrasi
                backend tambahan.
            </p>

        </section>

    @endif


    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    <footer class="footer">

        <div>

            <strong>
                Portal HRD | Equityworld Futures
            </strong>

            <br>

            Sistem Pengelolaan Rekrutmen dan Manajemen Talenta.

        </div>


        <div>

            © {{ date('Y') }} Equityworld Futures.

            <br>

            HRD Recruitment Management System.

        </div>

    </footer>

</div>