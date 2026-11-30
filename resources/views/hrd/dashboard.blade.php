
@php
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD HRD - EQUITYWORLD FUTURES
    |--------------------------------------------------------------------------
    | Kerangka utama dashboard HRD.
    | Data tetap menggunakan tabel database yang sudah ada.
    | Tampilan dipisahkan ke beberapa file Blade.
    */

    // =====================================================
    // IDENTITAS PENGGUNA
    // =====================================================

    $user = $user ?? auth()->user();

    $displayName = $user->name ?? 'HRD';

    $avatar = strtoupper(substr($displayName, 0, 1));


    // =====================================================
    // NAVIGASI TUJUH HALAMAN HRD
    // =====================================================

    $dashboardPage = request()->query('page', 'home');

    $allowedPages = [
        'home',
        'applicants',
        'vacancies',
        'internship',
        'schedule',
        'results',
        'reports',
    ];

    if (!in_array($dashboardPage, $allowedPages, true)) {
        $dashboardPage = 'home';
    }


    // =====================================================
    // INFORMASI SETIAP HALAMAN
    // =====================================================

    $pageDetails = [

        'home' => [
            'title' => 'Beranda HRD',
            'description' => 'Ringkasan aktivitas dan statistik rekrutmen.',
        ],

        'applicants' => [
            'title' => 'Data Pelamar',
            'description' => 'Kelola data pelamar Staff, dokumen, dan tahapan seleksi.',
        ],

        'vacancies' => [
            'title' => 'Lowongan Kerja',
            'description' => 'Kelola informasi dan kebutuhan lowongan kerja perusahaan.',
        ],

        'internship' => [
            'title' => 'Formulir Magang',
            'description' => 'Kelola pendaftaran, penerimaan, dan administrasi peserta Magang.',
        ],

        'schedule' => [
            'title' => 'Jadwal Seleksi',
            'description' => 'Kelola jadwal wawancara dan tahapan seleksi calon pelamar.',
        ],

        'results' => [
            'title' => 'Hasil Seleksi',
            'description' => 'Kelola dan pantau keputusan serta riwayat hasil seleksi.',
        ],

        'reports' => [
            'title' => 'Laporan Rekrutmen',
            'description' => 'Analisis rekrutmen berdasarkan periode, jenis lamaran, posisi, cabang, dan status.',
        ],

    ];

    $pageTitle = $pageDetails[$dashboardPage]['title'];

    $pageDescription = $pageDetails[$dashboardPage]['description'];


    // Halaman yang menggunakan tabel pelamar.
    $pagesWithApplicantTable = [
        'home',
        'applicants',
        'internship',
        'results',
    ];


    // =====================================================
    // FACADE DATABASE
    // =====================================================

    $schema = \Illuminate\Support\Facades\Schema::class;

    $db = \Illuminate\Support\Facades\DB::class;

    $carbon = \Illuminate\Support\Carbon::class;


    // =====================================================
    // HELPER DETEKSI KOLOM
    // =====================================================

    $firstColumn = function ($candidates, $columns) {

        foreach ($candidates as $candidate) {

            if (in_array($candidate, $columns, true)) {

                return $candidate;

            }

        }

        return null;

    };


    // =====================================================
    // 1. DETEKSI TABEL JOB APPLICATIONS
    // =====================================================

    $hasApplications = $schema::hasTable('job_applications');

    $applicationColumns = $hasApplications

        ? $schema::getColumnListing('job_applications')

        : [];


    // =====================================================
    // DETEKSI KOLOM DATA LAMARAN
    // =====================================================

    $dateColumn = $firstColumn([

        'created_at',
        'applied_at',
        'application_date',
        'tanggal_lamaran',

    ], $applicationColumns);


    $statusColumn = $firstColumn([

        'status',
        'application_status',
        'status_lamaran',
        'tahap_seleksi',
        'selection_status',

    ], $applicationColumns);


    $nameColumn = $firstColumn([

        'applicant_name',
        'candidate_name',
        'full_name',
        'nama_lengkap',
        'nama_pelamar',
        'name',
        'nama',

    ], $applicationColumns);


    $positionColumn = $firstColumn([

        'position',
        'job_title',
        'applied_position',
        'posisi',
        'lowongan',
        'vacancy_name',

    ], $applicationColumns);


    $typeColumn = $firstColumn([

        'job_type',
        'application_type',
        'type',
        'jenis_lamaran',

    ], $applicationColumns);


    $emailColumn = $firstColumn([

        'email',
        'applicant_email',
        'email_pelamar',

    ], $applicationColumns);


    $userIdColumn = $firstColumn([

        'user_id',
        'applicant_id',

    ], $applicationColumns);


    // =====================================================
    // 2. TOTAL PENDAFTAR
    // =====================================================

    $totalApplications = $hasApplications

        ? $db::table('job_applications')->count()

        : null;


    // =====================================================
    // PENDAFTAR HARI INI
    // =====================================================

    $todayApplications = (

        $hasApplications && $dateColumn

    )

        ? $db::table('job_applications')

            ->whereDate($dateColumn, $carbon::today())

            ->count()

        : null;


    // =====================================================
    // 3. STATUS PELAMAR LOLOS
    // =====================================================

    $passedStatuses = [

        'lolos',
        'lulus',
        'diterima',
        'accepted',
        'passed',
        'qualified',

    ];


    $passedApplications = null;

    if ($hasApplications && $statusColumn) {

        // Hitung langsung melalui database.
        // Tidak mengambil seluruh status ke memori PHP.

        $wrappedStatusColumn = $db::connection()
            ->getQueryGrammar()
            ->wrap($statusColumn);

        $placeholders = implode(
            ',',
            array_fill(0, count($passedStatuses), '?')
        );

        $passedApplications = $db::table('job_applications')

            ->whereRaw(
                "LOWER(TRIM({$wrappedStatusColumn})) IN ({$placeholders})",
                $passedStatuses
            )

            ->count();

    }


    // =====================================================
    // 4. HELPER LABEL STATUS
    // =====================================================

    $getStatus = function ($value) {

        $value = strtolower(trim((string) $value));


        // STATUS LOLOS
        if (in_array($value, [

            'lolos',
            'lulus',
            'diterima',
            'accepted',
            'passed',
            'qualified',

        ], true)) {

            return [

                'label' => 'Lolos',

                'class' => 'success',

            ];

        }


        // STATUS TIDAK LOLOS
        if (in_array($value, [

            'ditolak',
            'rejected',
            'gagal',
            'failed',

        ], true)) {

            return [

                'label' => 'Tidak Lolos',

                'class' => 'danger',

            ];

        }


        // STATUS WAWANCARA
        if (in_array($value, [

            'interview',
            'wawancara',

        ], true)) {

            return [

                'label' => 'Wawancara',

                'class' => 'info',

            ];

        }


        // STATUS MENUNGGU
        if (in_array($value, [

            'pending',
            'menunggu',
            'submitted',

        ], true)) {

            return [

                'label' => 'Menunggu',

                'class' => 'warning',

            ];

        }


        // STATUS DIPROSES
        if (in_array($value, [

            'diproses',
            'proses',
            'review',
            'screening',

        ], true)) {

            return [

                'label' => 'Diproses',

                'class' => 'info',

            ];

        }


        // STATUS LAINNYA
        return [

            'label' => $value

                ? ucwords(str_replace('_', ' ', $value))

                : 'Belum ditinjau',

            'class' => 'neutral',

        ];

    };


    // =====================================================
    // 5. DETEKSI TABEL LOWONGAN
    // =====================================================

    $vacancyTable = null;

    foreach ([

        'job_vacancies',
        'vacancies',
        'jobs',
        'lowongan_kerja',
        'lowongans',
        'job_positions',

    ] as $table) {

        if ($schema::hasTable($table)) {

            $vacancyTable = $table;

            break;

        }

    }


    // =====================================================
    // INISIALISASI DATA LOWONGAN
    // =====================================================

    $activeVacancies = null;

    $vacancyDescription = 'Tabel lowongan belum tersedia';

    $vacancyRows = collect();

    $vacancyTitleColumn = null;

    $vacancyLocationColumn = null;

    $vacancyStatusColumn = null;

    $vacancyActiveColumn = null;


    // =====================================================
    // AMBIL DATA LOWONGAN
    // =====================================================

    if ($vacancyTable) {

        $vacancyColumns = $schema::getColumnListing($vacancyTable);


        $vacancyTitleColumn = $firstColumn([

            'title',
            'name',
            'position',
            'job_title',
            'judul',
            'nama_lowongan',

        ], $vacancyColumns);


        $vacancyLocationColumn = $firstColumn([

            'location',
            'branch',
            'location_name',
            'lokasi',
            'cabang',

        ], $vacancyColumns);


        $vacancyActiveColumn = $firstColumn([

            'is_active',
            'active',

        ], $vacancyColumns);


        $vacancyStatusColumn = $firstColumn([

            'status',

        ], $vacancyColumns);


        // HITUNG LOWONGAN AKTIF
        if ($vacancyActiveColumn) {

            $activeVacancies = $db::table($vacancyTable)

                ->where($vacancyActiveColumn, 1)

                ->count();

            $vacancyDescription = 'Lowongan aktif';

        } elseif ($vacancyStatusColumn) {

            $activeVacancies = $db::table($vacancyTable)

                ->whereIn($vacancyStatusColumn, [

                    'active',
                    'aktif',
                    'published',
                    'open',
                    'dibuka',

                ])

                ->count();

            $vacancyDescription = 'Lowongan aktif';

        } else {

            $activeVacancies = $db::table($vacancyTable)->count();

            $vacancyDescription = 'Total lowongan terdata';

        }


        // QUERY DAFTAR LOWONGAN
        $vacancyQuery = $db::table($vacancyTable);


        if ($vacancyActiveColumn) {

            $vacancyQuery->where($vacancyActiveColumn, 1);

        } elseif ($vacancyStatusColumn) {

            $vacancyQuery->whereIn($vacancyStatusColumn, [

                'active',
                'aktif',
                'published',
                'open',
                'dibuka',

            ]);

        }


        if (in_array('created_at', $vacancyColumns, true)) {

            $vacancyQuery->orderBy('created_at', 'desc');

        } elseif (in_array('id', $vacancyColumns, true)) {

            $vacancyQuery->orderBy('id', 'desc');

        }


        $vacancyRows = $vacancyQuery->limit(25)->get();

    }


    // =====================================================
    // 6. GRAFIK PENDAFTARAN ENAM BULAN TERAKHIR
    // =====================================================

    $chartMonths = [];


    $chartStart = $carbon::now()

        ->startOfMonth()

        ->subMonths(5);


    // Siapkan enam bulan.
    for ($i = 0; $i < 6; $i++) {

        $month = $chartStart->copy()->addMonths($i);

        $key = $month->format('Y-m');


        $chartMonths[$key] = [

            'label' => $month->format('M'),

            'total' => 0,

            'passed' => 0,

        ];

    }


    // Ambil data pendaftaran sesuai periode.
    if ($hasApplications && $dateColumn) {

        $chartSelect = array_values(array_unique(array_filter([

            $dateColumn,

            $statusColumn,

        ])));


        $chartRows = $db::table('job_applications')

            ->where($dateColumn, '>=', $chartStart)

            ->get($chartSelect);


        foreach ($chartRows as $row) {

            if (!$row->{$dateColumn}) {

                continue;

            }


            try {

                $date = $carbon::parse($row->{$dateColumn});

                $key = $date->format('Y-m');


                if (isset($chartMonths[$key])) {

                    $chartMonths[$key]['total']++;


                    if (

                        $statusColumn &&

                        in_array(

                            strtolower(trim((string) $row->{$statusColumn})),

                            $passedStatuses,

                            true

                        )

                    ) {

                        $chartMonths[$key]['passed']++;

                    }

                }

            } catch (\Throwable $e) {

                continue;

            }

        }

    }


    $chartMax = max(

        1,

        max(array_column($chartMonths, 'total'))

    );


    // =====================================================
    // 7. DATA PELAMAR
    // =====================================================

    $applicantRows = collect();

    $applicantPaginator = null;


    if ($hasApplications) {

        $query = $db::table('job_applications');


        // -------------------------------------------------
        // PEMISAHAN DATA STAFF DAN MAGANG
        // -------------------------------------------------

        // Beranda menampilkan seluruh jenis lamaran.
        // Data Pelamar hanya menampilkan Staff.
        // Formulir Magang hanya menampilkan Magang.

        if ($typeColumn && $dashboardPage === 'applicants') {

            $query->where($typeColumn, 'staff');

        } elseif ($typeColumn && $dashboardPage === 'internship') {

            $query->where($typeColumn, 'internship');

        }


        // -------------------------------------------------
        // FILTER HALAMAN HASIL SELEKSI
        // -------------------------------------------------

        if ($dashboardPage === 'results' && $statusColumn) {

            $query->whereNotIn($statusColumn, [

                'submitted',
                'pending',
                'menunggu',
                'baru',
                'belum_ditinjau',

            ]);

        }


        // -------------------------------------------------
        // URUTKAN DATA TERBARU
        // -------------------------------------------------

        if ($dateColumn) {

            $query->orderBy($dateColumn, 'desc');

        } elseif (in_array('id', $applicationColumns, true)) {

            $query->orderBy('id', 'desc');

        }


        // -------------------------------------------------
        // PAGINATION
        // -------------------------------------------------

        $perPage = $dashboardPage === 'home' ? 8 : 15;


        $applicantPaginator = $query->paginate(

            $perPage,

            ['*'],

            'applications_page'

        );


        // -------------------------------------------------
        // FORMAT DATA PELAMAR
        // -------------------------------------------------

        $applicantRows = $applicantPaginator->getCollection()->map(

            function ($row, $index) use (

                $nameColumn,
                $userIdColumn,
                $schema,
                $db,
                $positionColumn,
                $typeColumn,
                $emailColumn,
                $statusColumn,
                $dateColumn,
                $getStatus,
                $carbon

            ) {


                // NAMA PELAMAR
                $candidateName = $nameColumn

                    ? ($row->{$nameColumn} ?? null)

                    : null;


                // Jika nama tidak ada di tabel lamaran,
                // ambil nama dari tabel users.
                if (

                    !$candidateName &&

                    $userIdColumn &&

                    $schema::hasTable('users') &&

                    $schema::hasColumn('users', 'name')

                ) {

                    $candidateName = $db::table('users')

                        ->where('id', $row->{$userIdColumn})

                        ->value('name');

                }


                $candidateName = $candidateName

                    ?: 'Pelamar #' . ($row->id ?? ($index + 1));


                // POSISI LAMARAN
                $position = $positionColumn

                    ? ($row->{$positionColumn} ?? 'Belum ditentukan')

                    : 'Belum ditentukan';


                // JENIS LAMARAN
                $rawType = $typeColumn

                    ? strtolower(trim((string) ($row->{$typeColumn} ?? '')))

                    : '';


                if ($rawType === 'staff') {

                    $applicationType = 'Staff';

                } elseif ($rawType === 'internship') {

                    $applicationType = 'Magang';

                } else {

                    $applicationType = $rawType

                        ? ucwords(str_replace('_', ' ', $rawType))

                        : '-';

                }


                // EMAIL PELAMAR
                $email = $emailColumn

                    ? ($row->{$emailColumn} ?? '-')

                    : '-';


                // STATUS LAMARAN
                $rawStatus = $statusColumn

                    ? ($row->{$statusColumn} ?? '')

                    : '';


                $status = $getStatus($rawStatus);


                // TANGGAL PENDAFTARAN
                $rawDate = $dateColumn

                    ? ($row->{$dateColumn} ?? null)

                    : null;


                try {

                    $formattedDate = $rawDate

                        ? $carbon::parse($rawDate)->format('d M Y')

                        : '-';

                } catch (\Throwable $e) {

                    $formattedDate = '-';

                }


                // DATA YANG DIKIRIM KE BLADE CONTENT
                return [

                    'name' => $candidateName,

                    'type' => $applicationType,

                    'position' => $position,

                    'email' => $email,

                    'status' => $status,

                    'date' => $formattedDate,

                ];

            }

        );


        $applicantPaginator->setCollection($applicantRows);

    }


    // =====================================================
    // 8. TANGGAL DASHBOARD
    // =====================================================

    $today = $carbon::now()->format('d M Y');

@endphp


{{-- =====================================================
     HALAMAN UTAMA DASHBOARD
====================================================== --}}

@if (!request()->ajax())

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard HRD | Equityworld Futures</title>

    {{-- CSS DASHBOARD --}}
    @include('hrd.styles')

</head>


<body>

<div class="app-shell" id="appShell">

    {{-- SIDEBAR --}}
    @include('hrd.sidebar')

@endif


{{-- =====================================================
     MAIN CONTENT
====================================================== --}}

<main class="main">

    {{-- TOPBAR --}}
    @include('hrd.topbar')


    {{-- SELURUH KONTEN TUJUH MENU --}}
    @include('hrd.content')

</main>


@if (!request()->ajax())

    {{-- PENUTUP APP SHELL --}}
    </div>

    {{-- JAVASCRIPT DASHBOARD --}}
    @include('hrd.scripts')

</body>

</html>

@endif