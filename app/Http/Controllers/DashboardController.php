<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function admin()
    {
        return view('dashboards.placeholder', [
            'dashboardTitle' => 'Dashboard Admin',
            'dashboardDescription' => 'Halaman administrasi Equityworld Futures.',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 2. DASHBOARD HRD DAN SISTEM INFORMASI EKSEKUTIF
    |--------------------------------------------------------------------------
    */

    public function hrd(Request $request)
    {
        $startedAt = microtime(true);

        /*
        |--------------------------------------------------------------------------
        | A. IDENTITAS PENGGUNA DAN NAVIGASI
        |--------------------------------------------------------------------------
        */

        $user = Auth::user();

        $displayName = $user->name ?? 'HRD';

        $avatar = strtoupper(substr($displayName, 0, 1));

        $pageDetails = [
            'home' => [
                'title' => 'Dashboard HRD',
                'description' => 'Ringkasan dan analisis rekrutmen Equityworld Futures.',
            ],

            'applicants' => [
                'title' => 'Data Pelamar',
                'description' => 'Pengelolaan data dan dokumen pelamar Staff.',
            ],

            'vacancies' => [
                'title' => 'Lowongan Kerja',
                'description' => 'Pengelolaan dan publikasi lowongan kerja.',
            ],

            'internship' => [
                'title' => 'Formulir Magang',
                'description' => 'Pengelolaan peserta dan dokumen program Magang.',
            ],

            'schedule' => [
                'title' => 'Jadwal Seleksi',
                'description' => 'Pengelolaan jadwal wawancara dan seleksi.',
            ],

            'results' => [
                'title' => 'Hasil Seleksi',
                'description' => 'Penilaian, evaluasi, dan keputusan seleksi.',
            ],

            'reports' => [
                'title' => 'Laporan Rekrutmen',
                'description' => 'Analisis dan pelaporan kegiatan rekrutmen.',
            ],
        ];

        $allowedPages = array_keys($pageDetails);

        $dashboardPage = $request->query('page', 'home');

        if (!in_array($dashboardPage, $allowedPages, true)) {
            $dashboardPage = 'home';
        }

        $pageTitle = $pageDetails[$dashboardPage]['title'];

        $pageDescription = $pageDetails[$dashboardPage]['description'];

        $today = Carbon::now()->translatedFormat('d F Y');


        /*
        |--------------------------------------------------------------------------
        | B. DETEKSI TABEL DAN KOLOM DATABASE
        |--------------------------------------------------------------------------
        */

        $hasApplications = Schema::hasTable('job_applications');

        $hasVacancies = Schema::hasTable('job_vacancies');

        $hasSchedules = Schema::hasTable('selection_schedules');

        $hasSelectionResults = Schema::hasTable('selection_results');

        $hasSelectionHistories = Schema::hasTable('selection_histories');

        $hasInternshipDocuments = Schema::hasTable('internship_documents');

        $hasUsers = Schema::hasTable('users');


        /*
        |--------------------------------------------------------------------------
        | C. DEFINISI STATUS REKRUTMEN
        |--------------------------------------------------------------------------
        */

        $passedStatuses = [
            'lolos',
            'lulus',
            'diterima',
            'accepted',
            'passed',
            'qualified',
        ];

        $rejectedStatuses = [
            'ditolak',
            'rejected',
            'gagal',
            'failed',
        ];

        $pendingStatuses = [
            'submitted',
            'pending',
            'menunggu',
            'baru',
            'belum_ditinjau',
        ];

        $inProcessStatuses = [
            'diproses',
            'proses',
            'review',
            'screening',
            'administrasi',
            'tes',
            'interview',
            'wawancara',
        ];


        /*
        |--------------------------------------------------------------------------
        | D. NORMALISASI STATUS
        |--------------------------------------------------------------------------
        */

        $getStatus = function ($value) use (
            $passedStatuses,
            $rejectedStatuses,
            $pendingStatuses,
            $inProcessStatuses
        ) {
            $value = strtolower(trim((string) $value));

            if (in_array($value, $passedStatuses, true)) {
                return [
                    'label' => 'Lolos / Diterima',
                    'class' => 'success',
                ];
            }

            if (in_array($value, $rejectedStatuses, true)) {
                return [
                    'label' => 'Tidak Lolos',
                    'class' => 'danger',
                ];
            }

            if (in_array($value, ['interview', 'wawancara'], true)) {
                return [
                    'label' => 'Wawancara',
                    'class' => 'info',
                ];
            }

            if (in_array($value, $pendingStatuses, true)) {
                return [
                    'label' => 'Menunggu',
                    'class' => 'warning',
                ];
            }

            if (in_array($value, $inProcessStatuses, true)) {
                return [
                    'label' => ucwords(str_replace('_', ' ', $value)),
                    'class' => 'info',
                ];
            }

            return [
                'label' => $value !== ''
                    ? ucwords(str_replace('_', ' ', $value))
                    : 'Belum ditinjau',

                'class' => 'neutral',
            ];
        };


        /*
        |--------------------------------------------------------------------------
        | E. HELPER FILTER STATUS
        |--------------------------------------------------------------------------
        */

        $applyStatusFilter = function (
            $query,
            string $column,
            array $statuses
        ) {
            if (empty($statuses)) {
                return $query->whereRaw('1 = 0');
            }

            $placeholders = implode(
                ',',
                array_fill(0, count($statuses), '?')
            );

            return $query->whereRaw(
                "LOWER(TRIM(COALESCE({$column}, ''))) IN ({$placeholders})",
                $statuses
            );
        };


        /*
        |--------------------------------------------------------------------------
        | F. NILAI DEFAULT
        |--------------------------------------------------------------------------
        */

        $totalApplications = 0;

        $todayApplications = 0;

        $passedApplications = 0;

        $rejectedApplications = 0;

        $inProcessApplications = 0;

        $pendingApplications = 0; 
        $totalStaff = 0;

        $totalInternship = 0;

        $totalPending = 0;

        $totalPassed = 0;

        $totalInternshipPassed = 0;

        $conversionRate = 0;


        // LOWONGAN

        $activeVacancies = 0;

        $totalVacancies = 0;

        $draftVacancies = 0;

        $closedVacancies = 0;

        $vacancyDescription = $hasVacancies
            ? 'Lowongan Published yang belum melewati batas pendaftaran'
            : 'Tabel lowongan belum tersedia';

        $vacancyTable = $hasVacancies ? 'job_vacancies' : null;

        $vacancyTitleColumn = $hasVacancies ? 'title' : null;

        $vacancyLocationColumn = $hasVacancies ? 'branch' : null;

        $vacancyStatusColumn = $hasVacancies ? 'status' : null;

        $vacancyActiveColumn = null;

        $vacancyRows = collect();


        // PELAMAR

        $applicantRows = collect();

        $applicantPaginator = null;

        $availableUsers = collect();


        // GRAFIK

        $chartMonths = [];

        $chartMax = 1;


        // ANALISIS

        $branchAnalytics = collect();

        $positionAnalytics = collect();

        $statusAnalytics = collect();

        $typeAnalytics = collect();


        // DRILLDOWN

        $drilldownRows = collect();

        $drilldownTitle = null;

        $drilldownType = $request->query('drilldown');

        $drilldownValue = trim(
            (string) $request->query('value', '')
        );


        // JADWAL

        $totalSchedules = 0;

        $upcomingSchedules = 0;

        $scheduleRows = collect();


        // HASIL SELEKSI

        $totalSelectionResults = 0;

        $selectionResultRows = collect();


        // RIWAYAT

        $totalSelectionHistories = 0;

        $selectionHistoryRows = collect();


        // DOKUMEN

        $totalInternshipDocuments = 0;

        $loaIssuedCount = 0;

        $certificateIssuedCount = 0;

        $emailSentCount = 0;

        $emailFailedCount = 0;

        $internshipDocumentRows = collect();


        // LAPORAN

        $reportSummary = [
            'total' => 0,
            'staff' => 0,
            'internship' => 0,
            'passed' => 0,
            'rejected' => 0,
            'in_process' => 0,
        ];

        $reportRows = collect();

        $reportFrom = $request->query('from');

        $reportTo = $request->query('to');

        $reportBranch = $request->query('branch');

        $reportType = $request->query('job_type');


        /*
        |--------------------------------------------------------------------------
        | G. STATUS KETERSEDIAAN MODUL
        |--------------------------------------------------------------------------
        */

        $scheduleModuleAvailable = $hasSchedules;

        $documentModuleAvailable = $hasInternshipDocuments;

        $resultModuleAvailable = $hasSelectionResults;

        $historyModuleAvailable = $hasSelectionHistories;


        
/*
|--------------------------------------------------------------------------
| 1. AGREGASI DATA PELAMAR UNTUK EXECUTIVE DASHBOARD
|--------------------------------------------------------------------------
*/

if ($hasApplications) {

    $applicationsTable = DB::table('job_applications');

    $hasJobTypeColumn = Schema::hasColumn(
        'job_applications',
        'job_type'
    );

    $hasStatusColumn = Schema::hasColumn(
        'job_applications',
        'status'
    );

    /*
    |--------------------------------------------------------------------------
    | TOTAL PENDAFTAR
    |--------------------------------------------------------------------------
    */

    $totalApplications = (clone $applicationsTable)->count();


    /*
    |--------------------------------------------------------------------------
    | PENDAFTAR HARI INI
    |--------------------------------------------------------------------------
    */

    if (Schema::hasColumn('job_applications', 'created_at')) {

        $todayApplications = (clone $applicationsTable)
            ->where('created_at', '>=', Carbon::today())
            ->where('created_at', '<', Carbon::tomorrow())
            ->count();

    }


    /*
    |--------------------------------------------------------------------------
    | PERBANDINGAN STAFF DAN MAGANG
    |--------------------------------------------------------------------------
    */

    if ($hasJobTypeColumn) {

        $totalStaff = (clone $applicationsTable)
            ->whereRaw(
                "LOWER(TRIM(COALESCE(job_type, ''))) = ?",
                ['staff']
            )
            ->count();

        $totalInternship = (clone $applicationsTable)
            ->whereRaw(
                "LOWER(TRIM(COALESCE(job_type, ''))) = ?",
                ['internship']
            )
            ->count();

    }


    /*
    |--------------------------------------------------------------------------
    | AGREGASI STATUS PELAMAR
    |--------------------------------------------------------------------------
    */

    if ($hasStatusColumn) {

        // Pelamar diterima.
        $passedApplications = $applyStatusFilter(
            clone $applicationsTable,
            'status',
            $passedStatuses
        )->count();


        // Pelamar ditolak.
        $rejectedApplications = $applyStatusFilter(
            clone $applicationsTable,
            'status',
            $rejectedStatuses
        )->count();


        // Pelamar dengan status menunggu.
        $pendingApplications = $applyStatusFilter(
            clone $applicationsTable,
            'status',
            $pendingStatuses
        )->count();


        // Pelamar yang sudah menjalani tahapan seleksi.
        $activeProcessApplications = $applyStatusFilter(
            clone $applicationsTable,
            'status',
            $inProcessStatuses
        )->count();


        /*
        |--------------------------------------------------------------------------
        | TOTAL DALAM PROSES
        |--------------------------------------------------------------------------
        |
        | Status menunggu dan tahapan seleksi aktif digabungkan
        | agar KPI mencerminkan seluruh lamaran yang belum final.
        |
        */

        $inProcessApplications =
            $pendingApplications + $activeProcessApplications;


        /*
        |--------------------------------------------------------------------------
        | PENERIMAAN STAFF DAN MAGANG
        |--------------------------------------------------------------------------
        */

        if ($hasJobTypeColumn) {

            $staffQuery = (clone $applicationsTable)
                ->whereRaw(
                    "LOWER(TRIM(COALESCE(job_type, ''))) = ?",
                    ['staff']
                );

            $internshipQuery = (clone $applicationsTable)
                ->whereRaw(
                    "LOWER(TRIM(COALESCE(job_type, ''))) = ?",
                    ['internship']
                );


            // Staff menunggu.
            $totalPending = $applyStatusFilter(
                clone $staffQuery,
                'status',
                $pendingStatuses
            )->count();


            // Staff diterima.
            $totalPassed = $applyStatusFilter(
                clone $staffQuery,
                'status',
                $passedStatuses
            )->count();


            // Magang diterima.
            $totalInternshipPassed = $applyStatusFilter(
                clone $internshipQuery,
                'status',
                $passedStatuses
            )->count();

        }

    }

}


/*
|--------------------------------------------------------------------------
| CONVERSION RATE
|--------------------------------------------------------------------------
*/

$conversionRate = $totalApplications > 0
    ? round(
        ($passedApplications / $totalApplications) * 100,
        2
    )
    : 0;


/*
|--------------------------------------------------------------------------
| DISTRIBUSI STATUS PELAMAR
|--------------------------------------------------------------------------
*/

$otherApplications = max(
    0,
    $totalApplications
        - $passedApplications
        - $rejectedApplications
        - $inProcessApplications
);


$statusDistribution = [

    [
        'label' => 'Diterima',
        'key' => 'accepted',
        'total' => $passedApplications,
        'percentage' => $totalApplications > 0
            ? round(($passedApplications / $totalApplications) * 100, 1)
            : 0,
    ],

    [
        'label' => 'Dalam Proses',
        'key' => 'in_process',
        'total' => $inProcessApplications,
        'percentage' => $totalApplications > 0
            ? round(($inProcessApplications / $totalApplications) * 100, 1)
            : 0,
    ],

    [
        'label' => 'Ditolak',
        'key' => 'rejected',
        'total' => $rejectedApplications,
        'percentage' => $totalApplications > 0
            ? round(($rejectedApplications / $totalApplications) * 100, 1)
            : 0,
    ],

    [
        'label' => 'Lainnya',
        'key' => 'other',
        'total' => $otherApplications,
        'percentage' => $totalApplications > 0
            ? round(($otherApplications / $totalApplications) * 100, 1)
            : 0,
    ],

];


/*
|--------------------------------------------------------------------------
| PERBANDINGAN PENDAFTAR STAFF DAN MAGANG
|--------------------------------------------------------------------------
*/

$recruitmentTypeComparison = [

    [
        'label' => 'Staff',
        'key' => 'staff',
        'applicants' => $totalStaff,
        'accepted' => $totalPassed,
        'conversion_rate' => $totalStaff > 0
            ? round(($totalPassed / $totalStaff) * 100, 1)
            : 0,
    ],

    [
        'label' => 'Magang',
        'key' => 'internship',
        'applicants' => $totalInternship,
        'accepted' => $totalInternshipPassed,
        'conversion_rate' => $totalInternship > 0
            ? round(($totalInternshipPassed / $totalInternship) * 100, 1)
            : 0,
    ],

];


/*
|--------------------------------------------------------------------------
| KOMPATIBILITAS DATA ANALYTICS
|--------------------------------------------------------------------------
*/

$typeAnalytics = [

    [
        'label' => 'Staff',
        'key' => 'staff',
        'total' => $totalStaff,
    ],

    [
        'label' => 'Magang',
        'key' => 'internship',
        'total' => $totalInternship,
    ],

];

        /*
        |--------------------------------------------------------------------------
        | 2. DATA LOWONGAN KERJA
        |--------------------------------------------------------------------------
        */

        if ($hasVacancies) {

            $vacancyQuery = DB::table('job_vacancies');

            $totalVacancies = (clone $vacancyQuery)->count();


            if (Schema::hasColumn('job_vacancies', 'status')) {

                $activeVacancyQuery = (clone $vacancyQuery)
                    ->where('status', 'published');


                if (Schema::hasColumn('job_vacancies', 'deadline')) {

                    $activeVacancyQuery->where(function ($query) {

                        $query->whereNull('deadline')
                            ->orWhereDate('deadline', '>=', Carbon::today());

                    });

                }


                $activeVacancies = (clone $activeVacancyQuery)->count();


                $draftVacancies = (clone $vacancyQuery)
                    ->where('status', 'draft')
                    ->count();


                $closedVacancies = (clone $vacancyQuery)
                    ->where('status', 'closed')
                    ->count();

            }


            if ($dashboardPage === 'vacancies') {

                $vacancyRows = $vacancyQuery
                    ->orderByDesc('created_at')
                    ->limit(100)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 3. AKUN PELAMAR UNTUK FORM CRUD
        |--------------------------------------------------------------------------
        */

        if ($dashboardPage === 'applicants' && $hasUsers) {

            $availableUsers = User::query()
                ->where('role', 'pelamar')
                ->orderBy('name')
                ->get(['id', 'name', 'email']);

        }


        /*
        |--------------------------------------------------------------------------
        | 4. DATA PELAMAR BERDASARKAN MENU
        |--------------------------------------------------------------------------
        */

        $pagesWithApplicantTable = [
            'home',
            'applicants',
            'internship',
            'results',
        ];


        if (
            $hasApplications &&
            in_array($dashboardPage, $pagesWithApplicantTable, true)
        ) {

            $applicationSelect = [
                'job_applications.id',
                'job_applications.user_id',
                'job_applications.full_name',
                'job_applications.position',
                'job_applications.job_type',
                'job_applications.email',
                'job_applications.phone',
                'job_applications.branch',
                'job_applications.status',
                'job_applications.created_at',
                'account.name as account_name',
            ];


            $optionalColumns = [
                'internship_category',
                'major',
                'university',
                'semester',
                'internship_start_date',
                'internship_end_date',
            ];


            foreach ($optionalColumns as $optionalColumn) {

                if (
                    Schema::hasColumn(
                        'job_applications',
                        $optionalColumn
                    )
                ) {

                    $applicationSelect[] =
                        'job_applications.' . $optionalColumn;

                }

            }


            $query = DB::table('job_applications')
                ->leftJoin(
                    'users as account',
                    'account.id',
                    '=',
                    'job_applications.user_id'
                )
                ->select($applicationSelect);


            if ($dashboardPage === 'applicants') {

                $query->where('job_applications.job_type', 'staff');

            }


            if ($dashboardPage === 'internship') {

                $query->where('job_applications.job_type', 'internship');

            }


            if (
                $dashboardPage === 'results' &&
                Schema::hasColumn('job_applications', 'status')
            ) {

                $query->whereNotIn(
                    DB::raw("LOWER(TRIM(job_applications.status))"),
                    $pendingStatuses
                );

            }


            if (
                in_array($dashboardPage, ['applicants', 'internship'], true) &&
                $request->filled('search')
            ) {

                $search = trim($request->input('search'));

                $query->where(function ($subQuery) use ($search) {

                    $subQuery->where(
                        'job_applications.full_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'job_applications.email',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'job_applications.phone',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'job_applications.position',
                        'like',
                        "%{$search}%"
                    );

                });

            }


            if (
                in_array($dashboardPage, ['applicants', 'internship'], true) &&
                $request->filled('status')
            ) {

                $query->where(
                    'job_applications.status',
                    $request->input('status')
                );

            }


            if (
                in_array($dashboardPage, ['applicants', 'internship'], true) &&
                $request->filled('branch')
            ) {

                $query->where(
                    'job_applications.branch',
                    'like',
                    '%' . trim($request->input('branch')) . '%'
                );

            }


            $query->orderByDesc('job_applications.created_at');


            $perPage = $dashboardPage === 'home' ? 8 : 15;

            $pageName = $dashboardPage . '_applications_page';


            $applicantPaginator = $query->paginate(
                $perPage,
                ['*'],
                $pageName
            );


            $applicantRows = $applicantPaginator
                ->getCollection()
                ->map(function ($row) use ($getStatus) {

                    $rawType = strtolower(
                        trim((string) $row->job_type)
                    );

                    $typeLabel = $rawType === 'staff'
                        ? 'Staff'
                        : (
                            $rawType === 'internship'
                                ? 'Magang'
                                : ucwords(str_replace('_', ' ', $rawType))
                        );


                    return [
                        'id' => $row->id,

                        'user_id' => $row->user_id,

                        'name' => $row->full_name
                            ?: ($row->account_name ?: 'Pelamar #' . $row->id),

                        'type' => $typeLabel,

                        'job_type' => $rawType,

                        'position' => $row->position ?: 'Belum ditentukan',

                        'email' => $row->email ?: '-',

                        'phone' => $row->phone ?: '-',

                        'branch' => $row->branch ?: '-',

                        'status' => $getStatus($row->status),

                        'raw_status' => $row->status,

                        'date' => $row->created_at
                            ? Carbon::parse($row->created_at)->format('d M Y')
                            : '-',

                        'internship_category' => $row->internship_category ?? null,

                        'major' => $row->major ?? null,

                        'university' => $row->university ?? null,

                        'semester' => $row->semester ?? null,

                        'internship_start_date' => $row->internship_start_date ?? null,

                        'internship_end_date' => $row->internship_end_date ?? null,
                    ];

                });


            $applicantPaginator->setCollection($applicantRows);

        }


        /*
        |--------------------------------------------------------------------------
        | 5. GRAFIK PENDAFTARAN ENAM BULAN
        |--------------------------------------------------------------------------
        */

        if (
            $hasApplications &&
            in_array($dashboardPage, ['home', 'reports'], true)
        ) {

            $chartStart = Carbon::now()
                ->startOfMonth()
                ->subMonths(5);


            for ($i = 0; $i < 6; $i++) {

                $month = $chartStart->copy()->addMonths($i);

                $key = $month->format('Y-m');


                $chartMonths[$key] = [
                    'label' => $month->translatedFormat('M Y'),
                    'total' => 0,
                    'passed' => 0,
                    'rejected' => 0,
                    'staff' => 0,
                    'internship' => 0,
                ];

            }


            $monthlyRows = DB::table('job_applications')

                ->selectRaw(
                    "DATE_FORMAT(created_at, '%Y-%m') as month_key"
                )

                ->selectRaw('COUNT(*) as total')

                ->selectRaw(
                    'SUM(
                        CASE
                            WHEN LOWER(TRIM(status)) IN (' .
                            implode(',', array_fill(0, count($passedStatuses), '?')) .
                            ')
                            THEN 1 ELSE 0
                        END
                    ) as passed',
                    $passedStatuses
                )

                ->selectRaw(
                    'SUM(
                        CASE
                            WHEN LOWER(TRIM(status)) IN (' .
                            implode(',', array_fill(0, count($rejectedStatuses), '?')) .
                            ')
                            THEN 1 ELSE 0
                        END
                    ) as rejected',
                    $rejectedStatuses
                )

                ->selectRaw(
                    "SUM(CASE WHEN LOWER(TRIM(job_type)) = 'staff' THEN 1 ELSE 0 END) as staff"
                )

                ->selectRaw(
                    "SUM(CASE WHEN LOWER(TRIM(job_type)) = 'internship' THEN 1 ELSE 0 END) as internship"
                )

                ->where('created_at', '>=', $chartStart)

                ->where('created_at', '<', Carbon::now()->addMonth()->startOfMonth())

                ->groupBy('month_key')

                ->orderBy('month_key')

                ->get();


            foreach ($monthlyRows as $row) {

                if (isset($chartMonths[$row->month_key])) {

                    $chartMonths[$row->month_key]['total'] =
                        (int) $row->total;

                    $chartMonths[$row->month_key]['passed'] =
                        (int) $row->passed;

                    $chartMonths[$row->month_key]['rejected'] =
                        (int) $row->rejected;

                    $chartMonths[$row->month_key]['staff'] =
                        (int) $row->staff;

                    $chartMonths[$row->month_key]['internship'] =
                        (int) $row->internship;

                }

            }


            $chartMax = max(
                1,
                max(array_column($chartMonths, 'total'))
            );

        }


        /*
        |--------------------------------------------------------------------------
        | 6. ANALISIS CABANG, POSISI, DAN STATUS
        |--------------------------------------------------------------------------
        */

        if (
            $hasApplications &&
            in_array($dashboardPage, ['home', 'reports'], true)
        ) {

            $branchAnalytics = DB::table('job_applications')

                ->selectRaw(
                    "COALESCE(NULLIF(TRIM(branch), ''), 'Belum ditentukan') as label"
                )

                ->selectRaw('COUNT(*) as total')

                ->selectRaw(
                    'SUM(
                        CASE
                            WHEN LOWER(TRIM(status)) IN (' .
                            implode(',', array_fill(0, count($passedStatuses), '?')) .
                            ')
                            THEN 1 ELSE 0
                        END
                    ) as passed',
                    $passedStatuses
                )

                ->groupBy('label')

                ->orderByDesc('total')

                ->limit(8)

                ->get();


            $positionAnalytics = DB::table('job_applications')

                ->selectRaw(
                    "COALESCE(NULLIF(TRIM(position), ''), 'Belum ditentukan') as label"
                )

                ->selectRaw('COUNT(*) as total')

                ->selectRaw(
                    'SUM(
                        CASE
                            WHEN LOWER(TRIM(status)) IN (' .
                            implode(',', array_fill(0, count($passedStatuses), '?')) .
                            ')
                            THEN 1 ELSE 0
                        END
                    ) as passed',
                    $passedStatuses
                )

                ->groupBy('label')

                ->orderByDesc('total')

                ->limit(8)

                ->get();


            $statusAnalytics = DB::table('job_applications')

                ->selectRaw(
                    "COALESCE(NULLIF(LOWER(TRIM(status)), ''), 'belum_ditinjau') as status_key"
                )

                ->selectRaw('COUNT(*) as total')

                ->groupBy('status_key')

                ->orderByDesc('total')

                ->get();

        }


        $maxBranchTotal = max(
            1,
            (int) ($branchAnalytics->max('total') ?? 0)
        );

        $maxPositionTotal = max(
            1,
            (int) ($positionAnalytics->max('total') ?? 0)
        );


        /*
        |--------------------------------------------------------------------------
        | 7. DRILLDOWN ANALYSIS
        |--------------------------------------------------------------------------
        */

        if (
            $hasApplications &&
            $dashboardPage === 'home' &&
            $request->filled('drilldown')
        ) {

            $drilldownQuery = DB::table('job_applications as ja')

                ->leftJoin(
                    'users as account',
                    'account.id',
                    '=',
                    'ja.user_id'
                )

                ->select([
                    'ja.id',
                    'ja.full_name',
                    'ja.email',
                    'ja.position',
                    'ja.job_type',
                    'ja.branch',
                    'ja.status',
                    'ja.created_at',
                    'account.name as account_name',
                ]);


            switch ($drilldownType) {

                case 'all':

                    $drilldownTitle = 'Seluruh Data Pelamar';

                    break;


                case 'passed':

                    $drilldownQuery = $applyStatusFilter(
                        $drilldownQuery,
                        'ja.status',
                        $passedStatuses
                    );

                    $drilldownTitle = 'Pelamar Diterima';

                    break;


                case 'rejected':

                    $drilldownQuery = $applyStatusFilter(
                        $drilldownQuery,
                        'ja.status',
                        $rejectedStatuses
                    );

                    $drilldownTitle = 'Pelamar Tidak Diterima';

                    break;


                case 'process':

                    $drilldownQuery = $applyStatusFilter(
                        $drilldownQuery,
                        'ja.status',
                        $inProcessStatuses
                    );

                    $drilldownTitle = 'Pelamar Dalam Proses';

                    break;


                case 'pending':

                    $drilldownQuery = $applyStatusFilter(
                        $drilldownQuery,
                        'ja.status',
                        $pendingStatuses
                    );

                    $drilldownTitle = 'Pelamar Menunggu';

                    break;


                case 'branch':

                    if ($drilldownValue !== '') {

                        $drilldownQuery->whereRaw(
                            "COALESCE(NULLIF(TRIM(ja.branch), ''), 'Belum ditentukan') = ?",
                            [$drilldownValue]
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Berdasarkan Cabang';

                    break;


                case 'position':

                    if ($drilldownValue !== '') {

                        $drilldownQuery->whereRaw(
                            "COALESCE(NULLIF(TRIM(ja.position), ''), 'Belum ditentukan') = ?",
                            [$drilldownValue]
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Berdasarkan Posisi';

                    break;


                case 'type':

                    if (
                        in_array(
                            $drilldownValue,
                            ['staff', 'internship'],
                            true
                        )
                    ) {

                        $drilldownQuery->where(
                            'ja.job_type',
                            $drilldownValue
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Berdasarkan Jenis Lamaran';

                    break;


                default:

                    $drilldownQuery->whereRaw('1 = 0');

                    $drilldownTitle = 'Analisis Tidak Ditemukan';

                    break;

            }


            $drilldownRows = $drilldownQuery

                ->orderByDesc('ja.created_at')

                ->limit(100)

                ->get()

                ->map(function ($row) use ($getStatus) {

                    $rawType = strtolower(
                        trim((string) $row->job_type)
                    );

                    return [

                        'id' => $row->id,

                        'name' => $row->full_name
                            ?: ($row->account_name ?: 'Pelamar #' . $row->id),

                        'email' => $row->email ?: '-',

                        'position' => $row->position ?: '-',

                        'type' => $rawType === 'staff'
                            ? 'Staff'
                            : ($rawType === 'internship' ? 'Magang' : $rawType),

                        'branch' => $row->branch ?: 'Belum ditentukan',

                        'status' => $getStatus($row->status),

                        'date' => $row->created_at
                            ? Carbon::parse($row->created_at)->format('d M Y')
                            : '-',

                    ];

                });

        }


        /*
        |--------------------------------------------------------------------------
        | 8. FILTER DAN RINGKASAN LAPORAN
        |--------------------------------------------------------------------------
        */

        if ($hasApplications) {

            $reportQuery = DB::table('job_applications');


            if ($request->filled('from')) {

                try {

                    $reportFrom = Carbon::parse($reportFrom)->toDateString();

                    $reportQuery->whereDate(
                        'created_at',
                        '>=',
                        $reportFrom
                    );

                } catch (\Throwable $e) {

                    $reportFrom = null;

                }

            }


            if ($request->filled('to')) {

                try {

                    $reportTo = Carbon::parse($reportTo)->toDateString();

                    $reportQuery->whereDate(
                        'created_at',
                        '<=',
                        $reportTo
                    );

                } catch (\Throwable $e) {

                    $reportTo = null;

                }

            }


            if (in_array($reportType, ['staff', 'internship'], true)) {

                $reportQuery->where('job_type', $reportType);

            } else {

                $reportType = '';

            }


            if ($request->filled('branch')) {

                $reportQuery->where(
                    'branch',
                    'like',
                    '%' . trim((string) $reportBranch) . '%'
                );

            }


            $reportSummary['total'] =
                (clone $reportQuery)->count();


            $reportSummary['staff'] =
                (clone $reportQuery)->where('job_type', 'staff')->count();


            $reportSummary['internship'] =
                (clone $reportQuery)->where('job_type', 'internship')->count();


            $reportSummary['passed'] = $applyStatusFilter(
                clone $reportQuery,
                'status',
                $passedStatuses
            )->count();


            $reportSummary['rejected'] = $applyStatusFilter(
                clone $reportQuery,
                'status',
                $rejectedStatuses
            )->count();


            $reportSummary['in_process'] = $applyStatusFilter(
                clone $reportQuery,
                'status',
                $inProcessStatuses
            )->count();


            if ($dashboardPage === 'reports') {

                $reportRows = (clone $reportQuery)
                    ->orderByDesc('created_at')
                    ->limit(100)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 9. JADWAL SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasSchedules) {

            $totalSchedules = DB::table('selection_schedules')->count();


            if (
                Schema::hasColumn(
                    'selection_schedules',
                    'scheduled_at'
                )
            ) {

                $upcomingSchedules = DB::table('selection_schedules')
                    ->where('scheduled_at', '>=', Carbon::now())
                    ->count();

            }


            if (
                in_array(
                    $dashboardPage,
                    ['home', 'schedule'],
                    true
                )
            ) {

                $scheduleQuery = DB::table('selection_schedules as ss');


                if ($hasApplications) {

                    $scheduleQuery->leftJoin(
                        'job_applications as ja',
                        'ja.id',
                        '=',
                        'ss.application_id'
                    );

                    $scheduleQuery->addSelect([
                        'ja.full_name',
                        'ja.position',
                        'ja.email',
                        'ja.job_type',
                    ]);

                }


                $scheduleQuery->addSelect('ss.*');


                if (
                    Schema::hasColumn(
                        'selection_schedules',
                        'scheduled_at'
                    )
                ) {

                    $scheduleQuery->orderBy('ss.scheduled_at', 'asc');

                }


                $scheduleRows = $scheduleQuery
                    ->limit($dashboardPage === 'home' ? 5 : 100)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 10. HASIL SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasSelectionResults) {

            $totalSelectionResults = DB::table('selection_results')
                ->count();


            if ($dashboardPage === 'results') {

                $resultQuery = DB::table('selection_results as sr');


                if ($hasApplications) {

                    $resultQuery->leftJoin(
                        'job_applications as ja',
                        'ja.id',
                        '=',
                        'sr.application_id'
                    );

                    $resultQuery->addSelect([
                        'ja.full_name',
                        'ja.position',
                        'ja.job_type',
                        'ja.email',
                    ]);

                }


                if (
                    $hasUsers &&
                    Schema::hasColumn('selection_results', 'evaluated_by')
                ) {

                    $resultQuery->leftJoin(
                        'users as evaluator',
                        'evaluator.id',
                        '=',
                        'sr.evaluated_by'
                    );

                    $resultQuery->addSelect(
                        'evaluator.name as evaluator_name'
                    );

                }


                $selectionResultRows = $resultQuery
                    ->addSelect('sr.*')
                    ->orderByDesc('sr.evaluated_at')
                    ->limit(100)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 11. RIWAYAT SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasSelectionHistories) {

            $totalSelectionHistories = DB::table('selection_histories')
                ->count();


            if ($dashboardPage === 'results') {

                $historyQuery = DB::table('selection_histories as sh');


                if ($hasApplications) {

                    $historyQuery->leftJoin(
                        'job_applications as ja',
                        'ja.id',
                        '=',
                        'sh.application_id'
                    );

                    $historyQuery->addSelect([
                        'ja.full_name',
                        'ja.position',
                        'ja.email',
                    ]);

                }


                $selectionHistoryRows = $historyQuery
                    ->addSelect('sh.*')
                    ->orderByDesc('sh.created_at')
                    ->limit(100)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 12. DOKUMEN MAGANG
        |--------------------------------------------------------------------------
        */

        if ($hasInternshipDocuments) {

            $documentQuery = DB::table('internship_documents');


            $totalInternshipDocuments = $documentQuery->count();


            if (
                Schema::hasColumn(
                    'internship_documents',
                    'document_type'
                ) &&
                Schema::hasColumn(
                    'internship_documents',
                    'document_status'
                )
            ) {

                $loaIssuedCount = (clone $documentQuery)
                    ->where('document_type', 'loa')
                    ->where('document_status', 'issued')
                    ->count();


                $certificateIssuedCount = (clone $documentQuery)
                    ->whereIn(
                        'document_type',
                        ['certificate', 'sertifikat']
                    )
                    ->where('document_status', 'issued')
                    ->count();

            }


            if (
                Schema::hasColumn(
                    'internship_documents',
                    'email_status'
                )
            ) {

                $emailSentCount = (clone $documentQuery)
                    ->where('email_status', 'sent')
                    ->count();


                $emailFailedCount = (clone $documentQuery)
                    ->where('email_status', 'failed')
                    ->count();

            }


            if (
                in_array(
                    $dashboardPage,
                    ['home', 'internship'],
                    true
                )
            ) {

                $documentsQuery = DB::table('internship_documents as doc');


                if ($hasApplications) {

                    $documentsQuery->leftJoin(
                        'job_applications as ja',
                        'ja.id',
                        '=',
                        'doc.application_id'
                    );

                    $documentsQuery->addSelect([
                        'ja.full_name',
                        'ja.email as application_email',
                    ]);

                }


                if (
                    $dashboardPage === 'home' &&
                    Schema::hasColumn(
                        'internship_documents',
                        'email_status'
                    )
                ) {

                    $documentsQuery->where(
                        'doc.email_status',
                        'failed'
                    );

                }


                $internshipDocumentRows = $documentsQuery
                    ->addSelect('doc.*')
                    ->orderByDesc('doc.created_at')
                    ->limit($dashboardPage === 'home' ? 100 : 150)
                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | 13. ALIAS VARIABEL UNTUK KOMPATIBILITAS BLADE
        |--------------------------------------------------------------------------
        */

        $totalRejected = $rejectedApplications;

        $totalInProcess = $inProcessApplications;

        $documentModuleAvailable = $hasInternshipDocuments;

        $scheduleModuleAvailable = $hasSchedules;

        $failedDocumentCount = $emailFailedCount;


        /*
        |--------------------------------------------------------------------------
        | 14. DATA WHAT-IF ANALYSIS
        |--------------------------------------------------------------------------
        */

        $whatIfBase = [

            'total_applications' => $totalApplications,

            'accepted_applications' => $passedApplications,

            'conversion_rate' => $conversionRate,

            'active_vacancies' => $activeVacancies,

            'total_staff' => $totalStaff,

            'total_internship' => $totalInternship,

        ];


        $whatIfForm = [

            'job_type' => $request->query('whatif_type', 'all'),

            'branch' => $request->query('whatif_branch', ''),

            'target_hires' => max(
                0,
                min(10000, (int) $request->query('whatif_target', 10))
            ),

            'pass_rate' => max(
                1,
                min(
                    100,
                    (float) $request->query(
                        'whatif_pass_rate',
                        $conversionRate > 0 ? $conversionRate : 25
                    )
                )
            ),

        ];


        $whatIfQuery = $hasApplications
            ? DB::table('job_applications')
            : null;


        if ($whatIfQuery) {

            if (
                in_array(
                    $whatIfForm['job_type'],
                    ['staff', 'internship'],
                    true
                )
            ) {

                $whatIfQuery->where(
                    'job_type',
                    $whatIfForm['job_type']
                );

            }


            if ($whatIfForm['branch'] !== '') {

                $whatIfQuery->where(
                    'branch',
                    $whatIfForm['branch']
                );

            }

        }


        $whatIfActualCandidates = $whatIfQuery
            ? (clone $whatIfQuery)->count()
            : 0;


        $whatIfTarget = $whatIfForm['target_hires'];

        $whatIfPassRate = $whatIfForm['pass_rate'];


        $whatIfRequiredCandidates = $whatIfTarget > 0
            ? (int) ceil($whatIfTarget / ($whatIfPassRate / 100))
            : 0;


        $whatIfEstimatedAccepted = (int) round(
            $whatIfActualCandidates * ($whatIfPassRate / 100)
        );


        $whatIfAdditionalCandidates = max(
            0,
            $whatIfRequiredCandidates - $whatIfActualCandidates
        );


        $whatIfResult = [

            'actual_candidates' => $whatIfActualCandidates,

            'estimated_accepted' => $whatIfEstimatedAccepted,

            'required_candidates' => $whatIfRequiredCandidates,

            'additional_candidates' => $whatIfAdditionalCandidates,

        ];


        /*
        |--------------------------------------------------------------------------
        | 15. EXECUTIVE INSIGHTS
        |--------------------------------------------------------------------------
        */

        $executiveInsights = [];


        if ($activeVacancies === 0) {

            $executiveInsights[] = [

                'type' => 'warning',

                'title' => 'Belum ada lowongan aktif',

                'description' => 'Periksa halaman Lowongan Kerja dan publikasikan lowongan yang telah disetujui.',

            ];

        }


        if ($totalApplications === 0) {

            $executiveInsights[] = [

                'type' => 'info',

                'title' => 'Belum ada data pendaftaran',

                'description' => 'Statistik dan analisis akan terbentuk setelah pendaftaran masuk.',

            ];

        } elseif ($passedApplications === 0) {

            $executiveInsights[] = [

                'type' => 'info',

                'title' => 'Belum ada pelamar diterima',

                'description' => 'Periksa proses peninjauan dan pencatatan hasil seleksi.',

            ];

        }


        if ($upcomingSchedules > 0) {

            $executiveInsights[] = [

                'type' => 'success',

                'title' => 'Agenda seleksi mendatang',

                'description' => number_format($upcomingSchedules, 0, ',', '.') .
                    ' jadwal seleksi akan berlangsung.',

            ];

        }


        if ($emailFailedCount > 0) {

            $executiveInsights[] = [

                'type' => 'warning',

                'title' => 'Pengiriman dokumen perlu ditindaklanjuti',

                'description' => number_format($emailFailedCount, 0, ',', '.') .
                    ' pengiriman dokumen gagal.',

            ];

        }


        if (empty($executiveInsights)) {

            $executiveInsights[] = [

                'type' => 'success',

                'title' => 'Data rekrutmen tersedia',

                'description' => 'Gunakan KPI, grafik, dan analisis untuk mengevaluasi kebutuhan rekrutmen.',

            ];

        }


        /*
        |--------------------------------------------------------------------------
        | 16. PEMETAAN RPS SISTEM INFORMASI EKSEKUTIF
        |--------------------------------------------------------------------------
        */

        $sieCourse = [

            'code' => 'SI231208',

            'name' => 'Sistem Informasi Eksekutif',

            'credits' => 3,

            'semester' => 'Gasal',

            'prepared_at' => '30 September 2025',

            'revision' => 0,

        ];


        $sieCpl = [

            [
                'code' => 'CPL-SI-01',
                'outcome' => 'Mampu menguasai bidang komputasi.',
            ],

            [
                'code' => 'CPL-SI-02',
                'outcome' => 'Mampu berpikir kritis dan taat kaidah ilmiah.',
            ],

            [
                'code' => 'CPL-SI-04',
                'outcome' => 'Mampu berkontribusi secara profesional dan sosial.',
            ],

        ];


        $sieCpmks = [

            [
                'code' => '01.1',
                'title' => 'Konsep Sistem Informasi Eksekutif',
                'outcome' => 'Menjelaskan pengertian, karakteristik, manfaat, implikasi, dan pemakaian SIE.',
                'implementation' => 'KPI eksekutif dan ringkasan informasi rekrutmen HRD.',
                'evidence' => 'Executive dashboard.',
            ],

            [
                'code' => '01.2',
                'title' => 'Analisis Kebutuhan dan SDLC',
                'outcome' => 'Menganalisis kebutuhan organisasi berdasarkan tahapan SDLC.',
                'implementation' => 'Pemetaan kebutuhan HRD dan proses bisnis rekrutmen.',
                'evidence' => 'Analisis kebutuhan dan dokumentasi pengembangan.',
            ],

            [
                'code' => '01.3',
                'title' => 'Drilldown dan Integrasi Basis Data',
                'outcome' => 'Menerapkan Drilldown dan menghubungkannya dengan basis data.',
                'implementation' => 'Penelusuran KPI berdasarkan status, cabang, dan posisi.',
                'evidence' => 'KPI, grafik, dan data detail MySQL.',
            ],

            [
                'code' => '02.1',
                'title' => 'Analyst What-If Form',
                'outcome' => 'Menerapkan simulasi What-If dengan data yang terhubung ke basis data.',
                'implementation' => 'Simulasi kebutuhan kandidat berdasarkan target penerimaan.',
                'evidence' => 'What-If Analysis.',
            ],

            [
                'code' => '02.2',
                'title' => 'Report, Laporan, dan ETL',
                'outcome' => 'Menyajikan laporan dengan data yang diperoleh dari basis data.',
                'implementation' => 'Agregasi dan transformasi data rekrutmen.',
                'evidence' => 'Laporan bulanan dan analisis cabang.',
            ],

            [
                'code' => '02.3',
                'title' => 'Integrasi Drilldown dan What-If',
                'outcome' => 'Mengintegrasikan Drilldown dan What-If ke dalam proyek.',
                'implementation' => 'Menggunakan data aktual sebagai dasar simulasi rekrutmen.',
                'evidence' => 'Analisis dan simulasi terintegrasi.',
            ],

            [
                'code' => '04.1',
                'title' => 'Demonstrasi Aplikasi Berbasis SDLC',
                'outcome' => 'Mendemonstrasikan aplikasi sistem informasi dan laporan organisasi.',
                'implementation' => 'Integrasi modul HRD, dashboard, dan laporan.',
                'evidence' => 'Demonstrasi aplikasi dan laporan.',
            ],

        ];


        $sieIndicators = [

            [
                'code' => '01.1.1',
                'cpmk' => '01.1',
                'indicator' => 'Menjelaskan perkembangan aplikasi berbasis SIE.',
                'evidence' => 'Dashboard eksekutif HRD.',
            ],

            [
                'code' => '01.2.1',
                'cpmk' => '01.2',
                'indicator' => 'Menganalisis kebutuhan organisasi berdasarkan SDLC.',
                'evidence' => 'Analisis kebutuhan rekrutmen.',
            ],

            [
                'code' => '01.3.1',
                'cpmk' => '01.3',
                'indicator' => 'Menghubungkan SIE dengan Drilldown.',
                'evidence' => 'KPI dan detail data pelamar.',
            ],

            [
                'code' => '02.1.1',
                'cpmk' => '02.1',
                'indicator' => 'Menerapkan simulasi What-If.',
                'evidence' => 'Simulasi kebutuhan kandidat.',
            ],

            [
                'code' => '02.2.1',
                'cpmk' => '02.2',
                'indicator' => 'Menyajikan laporan berdasarkan basis data.',
                'evidence' => 'Laporan rekrutmen.',
            ],

            [
                'code' => '02.3.1',
                'cpmk' => '02.3',
                'indicator' => 'Mengintegrasikan Drilldown dan What-If.',
                'evidence' => 'Analisis dan simulasi rekrutmen.',
            ],

            [
                'code' => '04.1.1',
                'cpmk' => '04.1',
                'indicator' => 'Mendemonstrasikan aplikasi berbasis SDLC.',
                'evidence' => 'Aplikasi HRD terintegrasi.',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 17. ANALISIS KEBUTUHAN ORGANISASI
        |--------------------------------------------------------------------------
        */

        $organizationalNeeds = [

            [
                'need' => 'Sentralisasi data',
                'problem' => 'Data rekrutmen tersebar.',
                'response' => 'Integrasi data MySQL.',
            ],

            [
                'need' => 'Pemantauan kinerja',
                'problem' => 'HRD membutuhkan ringkasan informasi.',
                'response' => 'KPI dan grafik.',
            ],

            [
                'need' => 'Penelusuran informasi',
                'problem' => 'Angka ringkasan belum menunjukkan detail.',
                'response' => 'Drilldown.',
            ],

            [
                'need' => 'Perencanaan penerimaan',
                'problem' => 'Target penerimaan memerlukan estimasi kandidat.',
                'response' => 'What-If Analysis.',
            ],

            [
                'need' => 'Akuntabilitas',
                'problem' => 'Perubahan status dan dokumen harus tercatat.',
                'response' => 'Riwayat seleksi dan status dokumen.',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 18. TAHAPAN SDLC
        |--------------------------------------------------------------------------
        */

        $sdlcStages = [

            [
                'stage' => 'Perencanaan',
                'detail' => 'Menentukan tujuan, ruang lingkup, dan pengguna sistem.',
            ],

            [
                'stage' => 'Analisis',
                'detail' => 'Mengidentifikasi kebutuhan HRD dan kebutuhan informasi.',
            ],

            [
                'stage' => 'Perancangan',
                'detail' => 'Merancang MVC, relasi database, dan dashboard.',
            ],

            [
                'stage' => 'Implementasi',
                'detail' => 'Membangun model, migration, controller, route, dan view.',
            ],

            [
                'stage' => 'Pengujian',
                'detail' => 'Menguji CRUD, validasi, hak akses, dan integrasi data.',
            ],

            [
                'stage' => 'Pemeliharaan',
                'detail' => 'Memantau dan memperbarui sistem sesuai kebutuhan.',
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 19. ETL METRICS
        |--------------------------------------------------------------------------
        */

        $etlMetrics = [

            [
                'stage' => 'Extract',
                'description' => 'Mengambil data pelamar, lowongan, jadwal, hasil, dan dokumen dari MySQL.',
                'count' => $totalApplications +
                    $totalVacancies +
                    $totalSchedules +
                    $totalSelectionResults +
                    $totalInternshipDocuments,
            ],

            [
                'stage' => 'Transform',
                'description' => 'Menormalisasi status, jenis lamaran, periode, cabang, dan posisi.',
                'count' => $totalApplications,
            ],

            [
                'stage' => 'Load',
                'description' => 'Menyajikan hasil pengolahan sebagai KPI, grafik, dan laporan.',
                'count' => count($chartMonths) +
                    $branchAnalytics->count() +
                    $positionAnalytics->count(),
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | 20. ALIAS UNTUK KOMPATIBILITAS BLADE
        |--------------------------------------------------------------------------
        |
        | Beberapa versi content.blade.php menggunakan nama variabel
        | yang berbeda. Alias ini menjaga kompatibilitas.
        |
        */

        $totalRejected = $rejectedApplications;

        $totalInProcess = $inProcessApplications;

        $documentModuleAvailable = $hasInternshipDocuments;

        $scheduleModuleAvailable = $hasSchedules;

        $resultModuleAvailable = $hasSelectionResults;

        $historyModuleAvailable = $hasSelectionHistories;

        $failedDocumentCount = $emailFailedCount;


        /*
        |--------------------------------------------------------------------------
        | 21. DATA UNTUK VIEW
        |--------------------------------------------------------------------------
        */

        $viewData = compact(

            'user',
            'displayName',
            'avatar',

            'dashboardPage',
            'pageTitle',
            'pageDescription',
            'today',

            'totalApplications',
            'todayApplications',
            'passedApplications',
            'rejectedApplications',
            'inProcessApplications',
            'pendingApplications',
            'otherApplications',
            'statusDistribution',
            'recruitmentTypeComparison',

            'totalRejected',
            'totalInProcess',

            'totalStaff',
            'totalInternship',
            'totalPending',
            'totalPassed',
            'totalInternshipPassed',

            'conversionRate',

            'activeVacancies',
            'totalVacancies',
            'draftVacancies',
            'closedVacancies',
            'vacancyDescription',

            'vacancyTable',
            'vacancyTitleColumn',
            'vacancyLocationColumn',
            'vacancyStatusColumn',
            'vacancyActiveColumn',
            'vacancyRows',

            'applicantRows',
            'applicantPaginator',
            'availableUsers',

            'chartMonths',
            'chartMax',

            'branchAnalytics',
            'positionAnalytics',
            'statusAnalytics',
            'typeAnalytics',

            'maxBranchTotal',
            'maxPositionTotal',

            'drilldownRows',
            'drilldownTitle',
            'drilldownType',
            'drilldownValue',

            'totalSchedules',
            'upcomingSchedules',
            'scheduleRows',

            'totalSelectionResults',
            'selectionResultRows',

            'totalSelectionHistories',
            'selectionHistoryRows',

            'totalInternshipDocuments',
            'loaIssuedCount',
            'certificateIssuedCount',
            'emailSentCount',
            'emailFailedCount',
            'failedDocumentCount',
            'internshipDocumentRows',

            'reportSummary',
            'reportRows',
            'reportFrom',
            'reportTo',
            'reportBranch',
            'reportType',

            'whatIfBase',
            'whatIfForm',
            'whatIfResult',

            'executiveInsights',

            'sieCourse',
            'sieCpl',
            'sieCpmks',
            'sieIndicators',

            'organizationalNeeds',
            'sdlcStages',
            'etlMetrics',

            'hasApplications',
            'hasVacancies',
            'hasSchedules',
            'hasSelectionResults',
            'hasSelectionHistories',
            'hasInternshipDocuments',

            'scheduleModuleAvailable',
            'documentModuleAvailable',
            'resultModuleAvailable',
            'historyModuleAvailable'

        );


        /*
        |--------------------------------------------------------------------------
        | 22. CATATAN PERFORMA
        |--------------------------------------------------------------------------
        */

        if (config('app.debug')) {

            logger()->debug(
                'HRD Executive Dashboard Performance',
                [
                    'page' => $dashboardPage,

                    'execution_ms' => round(
                        (microtime(true) - $startedAt) * 1000,
                        2
                    ),

                    'applications' => $totalApplications,

                    'vacancies' => $totalVacancies,
                ]
            );

        }


        /*
        |--------------------------------------------------------------------------
        | 23. TAMPILKAN DASHBOARD HRD
        |--------------------------------------------------------------------------
        */

        return view('hrd.dashboard', $viewData);
    }


    /*
    |--------------------------------------------------------------------------
    | 3. DASHBOARD PELAMAR
    |--------------------------------------------------------------------------
    */

    public function pelamar()
    {
        $user = Auth::user();

        $application = JobApplication::where(
            'user_id',
            $user->id
        )
            ->latest()
            ->first();

        return view(
            'dashboards.pelamar',
            compact('user', 'application')
        );
    }
}