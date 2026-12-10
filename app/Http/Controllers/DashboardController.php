<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\InternshipDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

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
    | 2. DASHBOARD HRD BARU
    |--------------------------------------------------------------------------
    |
    | Controller ini hanya bertanggung jawab terhadap Dashboard HRD.
    | Halaman lain menggunakan Controller masing-masing.
    |
    */

    public function hrd(Request $request)
    {
        $startedAt = microtime(true);

        /*
        |--------------------------------------------------------------------------
        | A. IDENTITAS PENGGUNA
        |--------------------------------------------------------------------------
        */

        $user = Auth::user();

        $displayName = $user->name ?? 'HRD';

        $avatar = strtoupper(substr($displayName, 0, 1));

        $dashboardPage = 'home';

        $pageTitle = 'Dashboard HRD';

        $pageDescription =
            'Ringkasan dan analisis rekrutmen Equityworld Futures.';

        $today = Carbon::now()->translatedFormat('d F Y');


        /*
        |--------------------------------------------------------------------------
        | B. DETEKSI TABEL DATABASE
        |--------------------------------------------------------------------------
        */

        $hasApplications = Schema::hasTable('job_applications');

        $hasUsers = Schema::hasTable('users');

        $hasVacancies = Schema::hasTable('job_vacancies');

        $hasInternshipPrograms = Schema::hasTable('internship_programs');

        $hasSchedules = Schema::hasTable('selection_schedules');

        $hasSelectionResults = Schema::hasTable('selection_results');

        $hasSelectionHistories = Schema::hasTable('selection_histories');

        $hasInternshipDocuments = Schema::hasTable('internship_documents');


        /*
        |--------------------------------------------------------------------------
        | C. DETEKSI KOLOM JOB APPLICATIONS
        |--------------------------------------------------------------------------
        */

        $hasApplicationJobType = $hasApplications
            && Schema::hasColumn('job_applications', 'job_type');

        $hasApplicationStatus = $hasApplications
            && Schema::hasColumn('job_applications', 'status');

        $hasApplicationCreatedAt = $hasApplications
            && Schema::hasColumn('job_applications', 'created_at');

        $hasApplicationBranch = $hasApplications
            && Schema::hasColumn('job_applications', 'branch');

        $hasApplicationPosition = $hasApplications
            && Schema::hasColumn('job_applications', 'position');

        $hasApplicationUserId = $hasApplications
            && Schema::hasColumn('job_applications', 'user_id');


        /*
        |--------------------------------------------------------------------------
        | D. DEFINISI STATUS REKRUTMEN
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
        | E. HELPER NORMALISASI STATUS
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
        | F. HELPER FILTER STATUS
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
        | G. NILAI DEFAULT DASHBOARD
        |--------------------------------------------------------------------------
        */

        // IDENTITAS DAN DATA PENDAFTAR

        $totalApplications = 0;

        $todayApplications = 0;

        $totalStaff = 0;

        $totalInternship = 0;

        $passedApplications = 0;

        $rejectedApplications = 0;

        $pendingApplications = 0;

        $activeProcessApplications = 0;

        $inProcessApplications = 0;

        $otherApplications = 0;

        $totalPending = 0;

        $totalPassed = 0;

        $totalInternshipPassed = 0;

        $conversionRate = 0;


        // ALIAS STATISTIK

        $totalRejected = 0;

        $totalInProcess = 0;

        $totalStaffApplications = 0;

        $totalInternshipApplications = 0;

        $totalApplicants = 0;


        // LOWONGAN PEKERJAAN

        $totalVacancies = 0;

        $activeVacancies = 0;

        $draftVacancies = 0;

        $closedVacancies = 0;

        $vacancyDescription = $hasVacancies
            ? 'Lowongan Published yang belum melewati batas pendaftaran'
            : 'Tabel lowongan belum tersedia';

        $vacancyTable = $hasVacancies
            ? 'job_vacancies'
            : null;

        $vacancyTitleColumn = $hasVacancies
            && Schema::hasColumn('job_vacancies', 'title')
                ? 'title'
                : null;

        // Lowongan tidak menggunakan kolom cabang.
        $vacancyLocationColumn = null;

        $vacancyStatusColumn = $hasVacancies
            && Schema::hasColumn('job_vacancies', 'status')
                ? 'status'
                : null;

        $vacancyActiveColumn = null;

        $vacancyRows = collect();


        // PROGRAM MAGANG

        $totalInternshipPrograms = 0;

        $activeInternshipPrograms = 0;

        $publishedInternshipPrograms = 0;

        $draftInternshipPrograms = 0;

        $closedInternshipPrograms = 0;

        $archivedInternshipPrograms = 0;

        $totalPrograms = 0;

        $programModuleAvailable = $hasInternshipPrograms;


        // DATA PELAMAR TERBARU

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

        $maxBranchTotal = 1;

        $maxPositionTotal = 1;


        // DRILLDOWN

        $drilldownRows = collect();

        $drilldownTitle = null;

        $drilldownType = $request->query('drilldown');

        $drilldownValue = trim(
            (string) $request->query('value', '')
        );


        // JADWAL SELEKSI

        $totalSchedules = 0;

        $upcomingSchedules = 0;

        $scheduleRows = collect();


        // HASIL SELEKSI

        $totalSelectionResults = 0;

        $selectionResultRows = collect();


        // RIWAYAT SELEKSI

        $totalSelectionHistories = 0;

        $selectionHistoryRows = collect();


        // DOKUMEN MAGANG

        $totalInternshipDocuments = 0;

        $loaIssuedCount = 0;

        $certificateIssuedCount = 0;

        $emailSentCount = 0;

        $emailFailedCount = 0;

        $failedDocumentCount = 0;

        $internshipDocumentRows = collect();


        // LAPORAN RINGKAS DASHBOARD

        $reportSummary = [
            'total' => 0,
            'staff' => 0,
            'internship' => 0,
            'passed' => 0,
            'rejected' => 0,
            'in_process' => 0,
        ];

        $reportRows = collect();

        $reportFrom = null;

        $reportTo = null;

        $reportBranch = null;

        $reportType = null;


        /*
        |--------------------------------------------------------------------------
        | H. AGREGASI DATA PENDAFTARAN
        |--------------------------------------------------------------------------
        */

        if ($hasApplications) {

            $applicationsTable = DB::table('job_applications');


            // TOTAL PENDAFTAR

            $totalApplications = (clone $applicationsTable)->count();

            $totalApplicants = $totalApplications;


            // PENDAFTAR HARI INI

            if ($hasApplicationCreatedAt) {

                $todayApplications = (clone $applicationsTable)

                    ->where(
                        'created_at',
                        '>=',
                        Carbon::today()
                    )

                    ->where(
                        'created_at',
                        '<',
                        Carbon::tomorrow()
                    )

                    ->count();

            }


            // JUMLAH STAFF DAN MAGANG

            if ($hasApplicationJobType) {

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


            // STATUS PENDAFTAR

            if ($hasApplicationStatus) {

                $passedApplications = $applyStatusFilter(
                    clone $applicationsTable,
                    'status',
                    $passedStatuses
                )->count();


                $rejectedApplications = $applyStatusFilter(
                    clone $applicationsTable,
                    'status',
                    $rejectedStatuses
                )->count();


                $pendingApplications = $applyStatusFilter(
                    clone $applicationsTable,
                    'status',
                    $pendingStatuses
                )->count();


                $activeProcessApplications = $applyStatusFilter(
                    clone $applicationsTable,
                    'status',
                    $inProcessStatuses
                )->count();


                // TOTAL BELUM FINAL

                $inProcessApplications =
                    $pendingApplications + $activeProcessApplications;


                // STATUS STAFF DAN MAGANG

                if ($hasApplicationJobType) {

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


                    $totalPending = $applyStatusFilter(
                        clone $staffQuery,
                        'status',
                        $pendingStatuses
                    )->count();


                    $totalPassed = $applyStatusFilter(
                        clone $staffQuery,
                        'status',
                        $passedStatuses
                    )->count();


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
        | I. ALIAS STATISTIK
        |--------------------------------------------------------------------------
        */

        $totalStaffApplications = $totalStaff;

        $totalInternshipApplications = $totalInternship;

        $totalRejected = $rejectedApplications;

        $totalInProcess = $inProcessApplications;


        /*
        |--------------------------------------------------------------------------
        | J. CONVERSION RATE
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
        | K. DISTRIBUSI STATUS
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
                    ? round(
                        ($passedApplications / $totalApplications) * 100,
                        1
                    )
                    : 0,
            ],

            [
                'label' => 'Dalam Proses',
                'key' => 'in_process',
                'total' => $inProcessApplications,
                'percentage' => $totalApplications > 0
                    ? round(
                        ($inProcessApplications / $totalApplications) * 100,
                        1
                    )
                    : 0,
            ],

            [
                'label' => 'Ditolak',
                'key' => 'rejected',
                'total' => $rejectedApplications,
                'percentage' => $totalApplications > 0
                    ? round(
                        ($rejectedApplications / $totalApplications) * 100,
                        1
                    )
                    : 0,
            ],

            [
                'label' => 'Lainnya',
                'key' => 'other',
                'total' => $otherApplications,
                'percentage' => $totalApplications > 0
                    ? round(
                        ($otherApplications / $totalApplications) * 100,
                        1
                    )
                    : 0,
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | L. PERBANDINGAN STAFF DAN MAGANG
        |--------------------------------------------------------------------------
        */

        $recruitmentTypeComparison = [

            [
                'label' => 'Staff',
                'key' => 'staff',
                'applicants' => $totalStaff,
                'accepted' => $totalPassed,
                'conversion_rate' => $totalStaff > 0
                    ? round(
                        ($totalPassed / $totalStaff) * 100,
                        1
                    )
                    : 0,
            ],

            [
                'label' => 'Magang',
                'key' => 'internship',
                'applicants' => $totalInternship,
                'accepted' => $totalInternshipPassed,
                'conversion_rate' => $totalInternship > 0
                    ? round(
                        ($totalInternshipPassed / $totalInternship) * 100,
                        1
                    )
                    : 0,
            ],

        ];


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
        | M. DATA LOWONGAN PEKERJAAN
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

                            ->orWhereDate(
                                'deadline',
                                '>=',
                                Carbon::today()
                            );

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


            $vacancyActiveColumn = 'status';


            // DATA LOWONGAN TERBARU UNTUK DASHBOARD

            if (Schema::hasColumn('job_vacancies', 'created_at')) {

                $vacancyRows = $vacancyQuery

                    ->orderByDesc('created_at')

                    ->limit(5)

                    ->get();

            } else {

                $vacancyRows = $vacancyQuery

                    ->orderByDesc('id')

                    ->limit(5)

                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | N. DATA PROGRAM MAGANG
        |--------------------------------------------------------------------------
        */

        if ($hasInternshipPrograms) {

            $programQuery = DB::table('internship_programs');


            $totalInternshipPrograms = (clone $programQuery)->count();


            if (
                Schema::hasColumn(
                    'internship_programs',
                    'status'
                )
            ) {

                $publishedInternshipPrograms = (clone $programQuery)

                    ->where('status', 'published')

                    ->count();


                $draftInternshipPrograms = (clone $programQuery)

                    ->where('status', 'draft')

                    ->count();


                $closedInternshipPrograms = (clone $programQuery)

                    ->where('status', 'closed')

                    ->count();


                $archivedInternshipPrograms = (clone $programQuery)

                    ->where('status', 'archived')

                    ->count();


                $activeInternshipPrograms =
                    $publishedInternshipPrograms;

            }

        }


        $totalPrograms = $totalInternshipPrograms;


        /*
        |--------------------------------------------------------------------------
        | O. DATA PELAMAR TERBARU UNTUK DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($hasApplications) {

            $applicantQuery = DB::table('job_applications as ja');


            if ($hasUsers && $hasApplicationUserId) {

                $applicantQuery->leftJoin(
                    'users as account',
                    'account.id',
                    '=',
                    'ja.user_id'
                );

                $applicantQuery->addSelect(
                    'account.name as account_name'
                );

            }


            $applicantQuery->addSelect('ja.*');


            if ($hasApplicationCreatedAt) {

                $applicantQuery->orderByDesc('ja.created_at');

            } else {

                $applicantQuery->orderByDesc('ja.id');

            }


            $applicantPaginator = $applicantQuery->paginate(
                8,
                ['*'],
                'dashboard_applications_page'
            );


            $applicantRows = $applicantPaginator

                ->getCollection()

                ->map(function ($row) use ($getStatus) {

                    $rawType = strtolower(
                        trim((string) ($row->job_type ?? ''))
                    );


                    $typeLabel = $rawType === 'staff'

                        ? 'Staff'

                        : (
                            $rawType === 'internship'

                                ? 'Magang'

                                : ucwords(
                                    str_replace('_', ' ', $rawType)
                                )
                        );


                    return [

                        'id' => $row->id,

                        'user_id' => $row->user_id ?? null,

                        'name' => $row->full_name
                            ?: ($row->account_name ?? 'Pelamar #' . $row->id),

                        'type' => $typeLabel,

                        'job_type' => $rawType,

                        'position' => $row->position
                            ?? 'Belum ditentukan',

                        'email' => $row->email ?? '-',

                        'phone' => $row->phone ?? '-',

                        'branch' => $row->branch ?? '-',

                        'status' => $getStatus(
                            $row->status ?? ''
                        ),

                        'raw_status' => $row->status ?? '',

                        'date' => !empty($row->created_at)

                            ? Carbon::parse(
                                $row->created_at
                            )->format('d M Y')

                            : '-',

                        'internship_category' =>
                            $row->internship_category ?? null,

                        'major' => $row->major ?? null,

                        'university' => $row->university ?? null,

                        'semester' => $row->semester ?? null,

                        'internship_start_date' =>
                            $row->internship_start_date ?? null,

                        'internship_end_date' =>
                            $row->internship_end_date ?? null,

                    ];

                });


            $applicantPaginator->setCollection($applicantRows);

        }


        /*
        |--------------------------------------------------------------------------
        | P. GRAFIK PENDAFTARAN ENAM BULAN
        |--------------------------------------------------------------------------
        */

        if (
            $hasApplications &&
            $hasApplicationCreatedAt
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


            $monthlyQuery = DB::table('job_applications')

                ->selectRaw(
                    "DATE_FORMAT(created_at, '%Y-%m') as month_key"
                )

                ->selectRaw('COUNT(*) as total');


            if ($hasApplicationStatus) {

                $passedPlaceholders = implode(
                    ',',
                    array_fill(0, count($passedStatuses), '?')
                );

                $rejectedPlaceholders = implode(
                    ',',
                    array_fill(0, count($rejectedStatuses), '?')
                );


                $monthlyQuery->selectRaw(
                    "SUM(
                        CASE
                            WHEN LOWER(TRIM(COALESCE(status, '')))
                            IN ({$passedPlaceholders})
                            THEN 1 ELSE 0
                        END
                    ) as passed",
                    $passedStatuses
                );


                $monthlyQuery->selectRaw(
                    "SUM(
                        CASE
                            WHEN LOWER(TRIM(COALESCE(status, '')))
                            IN ({$rejectedPlaceholders})
                            THEN 1 ELSE 0
                        END
                    ) as rejected",
                    $rejectedStatuses
                );

            } else {

                $monthlyQuery->selectRaw(
                    '0 as passed, 0 as rejected'
                );

            }


            if ($hasApplicationJobType) {

                $monthlyQuery->selectRaw(
                    "SUM(
                        CASE
                            WHEN LOWER(TRIM(COALESCE(job_type, ''))) = 'staff'
                            THEN 1 ELSE 0
                        END
                    ) as staff"
                );


                $monthlyQuery->selectRaw(
                    "SUM(
                        CASE
                            WHEN LOWER(TRIM(COALESCE(job_type, ''))) = 'internship'
                            THEN 1 ELSE 0
                        END
                    ) as internship"
                );

            } else {

                $monthlyQuery->selectRaw(
                    '0 as staff, 0 as internship'
                );

            }


            $monthlyRows = $monthlyQuery

                ->where('created_at', '>=', $chartStart)

                ->where(
                    'created_at',
                    '<',
                    Carbon::now()->startOfMonth()->addMonth()
                )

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
        | Q. ANALISIS CABANG, POSISI, DAN STATUS
        |--------------------------------------------------------------------------
        */

        if ($hasApplications) {

            // ANALISIS CABANG LAMARAN
            // Cabang di sini berasal dari job_applications,
            // bukan dari job_vacancies.

            if ($hasApplicationBranch) {

                $branchQuery = DB::table('job_applications')

                    ->selectRaw(
                        "COALESCE(
                            NULLIF(TRIM(branch), ''),
                            'Belum ditentukan'
                        ) as label"
                    )

                    ->selectRaw('COUNT(*) as total');


                if ($hasApplicationStatus) {

                    $branchQuery->selectRaw(
                        'SUM(
                            CASE
                                WHEN LOWER(TRIM(status)) IN (' .
                                implode(
                                    ',',
                                    array_fill(0, count($passedStatuses), '?')
                                ) .
                                ')
                                THEN 1 ELSE 0
                            END
                        ) as passed',
                        $passedStatuses
                    );

                } else {

                    $branchQuery->selectRaw('0 as passed');

                }


                $branchAnalytics = $branchQuery

                    ->groupBy('label')

                    ->orderByDesc('total')

                    ->limit(8)

                    ->get();

            }


            // ANALISIS POSISI

            if ($hasApplicationPosition) {

                $positionQuery = DB::table('job_applications')

                    ->selectRaw(
                        "COALESCE(
                            NULLIF(TRIM(position), ''),
                            'Belum ditentukan'
                        ) as label"
                    )

                    ->selectRaw('COUNT(*) as total');


                if ($hasApplicationStatus) {

                    $positionQuery->selectRaw(
                        'SUM(
                            CASE
                                WHEN LOWER(TRIM(status)) IN (' .
                                implode(
                                    ',',
                                    array_fill(0, count($passedStatuses), '?')
                                ) .
                                ')
                                THEN 1 ELSE 0
                            END
                        ) as passed',
                        $passedStatuses
                    );

                } else {

                    $positionQuery->selectRaw('0 as passed');

                }


                $positionAnalytics = $positionQuery

                    ->groupBy('label')

                    ->orderByDesc('total')

                    ->limit(8)

                    ->get();

            }


            // ANALISIS STATUS

            if ($hasApplicationStatus) {

                $statusAnalytics = DB::table('job_applications')

                    ->selectRaw(
                        "COALESCE(
                            NULLIF(LOWER(TRIM(status)), ''),
                            'belum_ditinjau'
                        ) as status_key"
                    )

                    ->selectRaw('COUNT(*) as total')

                    ->groupBy('status_key')

                    ->orderByDesc('total')

                    ->get();

            }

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
        | R. DRILLDOWN ANALYSIS
        |--------------------------------------------------------------------------
        */

        if (
            $hasApplications &&
            $request->filled('drilldown')
        ) {

            $drilldownQuery = DB::table('job_applications as ja');


            if ($hasUsers && $hasApplicationUserId) {

                $drilldownQuery->leftJoin(
                    'users as account',
                    'account.id',
                    '=',
                    'ja.user_id'
                );

                $drilldownQuery->addSelect(
                    'account.name as account_name'
                );

            }


            $drilldownQuery->addSelect('ja.*');


            switch ($drilldownType) {

                case 'all':

                    $drilldownTitle = 'Seluruh Data Pelamar';

                    break;


                case 'passed':

                    if ($hasApplicationStatus) {

                        $drilldownQuery = $applyStatusFilter(
                            $drilldownQuery,
                            'ja.status',
                            $passedStatuses
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Diterima';

                    break;


                case 'rejected':

                    if ($hasApplicationStatus) {

                        $drilldownQuery = $applyStatusFilter(
                            $drilldownQuery,
                            'ja.status',
                            $rejectedStatuses
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Tidak Diterima';

                    break;


                case 'process':

                    if ($hasApplicationStatus) {

                        $drilldownQuery = $applyStatusFilter(
                            $drilldownQuery,
                            'ja.status',
                            array_merge(
                                $pendingStatuses,
                                $inProcessStatuses
                            )
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Dalam Proses';

                    break;


                case 'pending':

                    if ($hasApplicationStatus) {

                        $drilldownQuery = $applyStatusFilter(
                            $drilldownQuery,
                            'ja.status',
                            $pendingStatuses
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Menunggu';

                    break;


                case 'branch':

                    if (
                        $hasApplicationBranch &&
                        $drilldownValue !== ''
                    ) {

                        $drilldownQuery->whereRaw(
                            "COALESCE(
                                NULLIF(TRIM(ja.branch), ''),
                                'Belum ditentukan'
                            ) = ?",
                            [$drilldownValue]
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Berdasarkan Cabang';

                    break;


                case 'position':

                    if (
                        $hasApplicationPosition &&
                        $drilldownValue !== ''
                    ) {

                        $drilldownQuery->whereRaw(
                            "COALESCE(
                                NULLIF(TRIM(ja.position), ''),
                                'Belum ditentukan'
                            ) = ?",
                            [$drilldownValue]
                        );

                    } else {

                        $drilldownQuery->whereRaw('1 = 0');

                    }

                    $drilldownTitle = 'Pelamar Berdasarkan Posisi';

                    break;


                case 'type':

                    if (
                        $hasApplicationJobType &&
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

                ->orderByDesc('ja.id')

                ->limit(100)

                ->get()

                ->map(function ($row) use ($getStatus) {

                    $rawType = strtolower(
                        trim((string) ($row->job_type ?? ''))
                    );


                    return [

                        'id' => $row->id,

                        'name' => $row->full_name
                            ?: ($row->account_name ?? 'Pelamar #' . $row->id),

                        'email' => $row->email ?? '-',

                        'position' => $row->position ?? '-',

                        'type' => $rawType === 'staff'
                            ? 'Staff'
                            : (
                                $rawType === 'internship'
                                    ? 'Magang'
                                    : $rawType
                            ),

                        'branch' => $row->branch ?? '-',

                        'status' => $getStatus(
                            $row->status ?? ''
                        ),

                        'date' => !empty($row->created_at)
                            ? Carbon::parse($row->created_at)->format('d M Y')
                            : '-',

                    ];

                });

        }


        /*
        |--------------------------------------------------------------------------
        | S. JADWAL SELEKSI UNTUK RINGKASAN DASHBOARD
        |--------------------------------------------------------------------------
        */

        if ($hasSchedules) {

            $scheduleQuery = DB::table('selection_schedules');


            $totalSchedules = (clone $scheduleQuery)->count();


            $hasScheduledAt = Schema::hasColumn(
                'selection_schedules',
                'scheduled_at'
            );


            if ($hasScheduledAt) {

                $upcomingSchedules = (clone $scheduleQuery)

                    ->where(
                        'scheduled_at',
                        '>=',
                        Carbon::now()
                    )

                    ->count();

            }


            // JADWAL TERBARU

            $scheduleRows = DB::table('selection_schedules as ss');


            $scheduleRows->select('ss.*');


            if (
                $hasApplications &&
                Schema::hasColumn(
                    'selection_schedules',
                    'application_id'
                )
            ) {

                $scheduleRows->leftJoin(
                    'job_applications as ja',
                    'ja.id',
                    '=',
                    'ss.application_id'
                );


                foreach (
                    ['full_name', 'position', 'email', 'job_type']
                    as $column
                ) {

                    if (
                        Schema::hasColumn(
                            'job_applications',
                            $column
                        )
                    ) {

                        $scheduleRows->addSelect(
                            "ja.{$column} as {$column}"
                        );

                    }

                }

            }


            if ($hasScheduledAt) {

                $scheduleRows->orderBy('ss.scheduled_at', 'asc');

            } elseif (
                Schema::hasColumn('selection_schedules', 'created_at')
            ) {

                $scheduleRows->orderByDesc('ss.created_at');

            } else {

                $scheduleRows->orderByDesc('ss.id');

            }


            $scheduleRows = $scheduleRows

                ->limit(5)

                ->get();

        }


        /*
        |--------------------------------------------------------------------------
        | T. RINGKASAN HASIL SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasSelectionResults) {

            $totalSelectionResults = DB::table('selection_results')
                ->count();

        }


        /*
        |--------------------------------------------------------------------------
        | U. RINGKASAN RIWAYAT SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasSelectionHistories) {

            $totalSelectionHistories = DB::table('selection_histories')
                ->count();

        }


        /*
        |--------------------------------------------------------------------------
        | V. DOKUMEN MAGANG
        |--------------------------------------------------------------------------
        */

        if ($hasInternshipDocuments) {

            $documentQuery = DB::table('internship_documents');


            $totalInternshipDocuments = (clone $documentQuery)->count();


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


            $failedDocumentCount = $emailFailedCount;


            // DOKUMEN GAGAL TERKIRIM UNTUK RINGKASAN DASHBOARD

            if (
                Schema::hasColumn(
                    'internship_documents',
                    'email_status'
                )
            ) {

                $documentsQuery = DB::table('internship_documents as doc');


                if (
                    $hasApplications &&
                    Schema::hasColumn(
                        'internship_documents',
                        'application_id'
                    )
                ) {

                    $documentsQuery->leftJoin(
                        'job_applications as ja',
                        'ja.id',
                        '=',
                        'doc.application_id'
                    );


                    if (
                        Schema::hasColumn(
                            'job_applications',
                            'full_name'
                        )
                    ) {

                        $documentsQuery->addSelect(
                            'ja.full_name'
                        );

                    }


                    if (
                        Schema::hasColumn(
                            'job_applications',
                            'email'
                        )
                    ) {

                        $documentsQuery->addSelect(
                            'ja.email as application_email'
                        );

                    }

                }


                $documentsQuery->where(
                    'doc.email_status',
                    'failed'
                );


                $documentsQuery->addSelect('doc.*');


                if (
                    Schema::hasColumn(
                        'internship_documents',
                        'created_at'
                    )
                ) {

                    $documentsQuery->orderByDesc('doc.created_at');

                }


                $internshipDocumentRows = $documentsQuery

                    ->limit(5)

                    ->get();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | W. RINGKASAN LAPORAN DASHBOARD
        |--------------------------------------------------------------------------
        */

        $reportSummary = [

            'total' => $totalApplications,

            'staff' => $totalStaff,

            'internship' => $totalInternship,

            'passed' => $passedApplications,

            'rejected' => $rejectedApplications,

            'in_process' => $inProcessApplications,

        ];


        /*
        |--------------------------------------------------------------------------
        | X. WHAT-IF ANALYSIS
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


        $whatIfJobType = $request->query(
            'whatif_type',
            'all'
        );


        if (!in_array(
            $whatIfJobType,
            ['all', 'staff', 'internship'],
            true
        )) {

            $whatIfJobType = 'all';

        }


        $whatIfForm = [

            'job_type' => $whatIfJobType,

            'branch' => $hasApplicationBranch
                ? trim((string) $request->query('whatif_branch', ''))
                : '',

            'target_hires' => max(
                0,
                min(
                    10000,
                    (int) $request->query('whatif_target', 10)
                )
            ),

            'pass_rate' => max(
                1,
                min(
                    100,
                    (float) $request->query(
                        'whatif_pass_rate',
                        $conversionRate > 0
                            ? $conversionRate
                            : 25
                    )
                )
            ),

        ];


        $whatIfActualCandidates = 0;


        if ($hasApplications) {

            $whatIfQuery = DB::table('job_applications');


            if (
                $hasApplicationJobType &&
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


            if (
                $hasApplicationBranch &&
                $whatIfForm['branch'] !== ''
            ) {

                $whatIfQuery->where(
                    'branch',
                    $whatIfForm['branch']
                );

            }


            $whatIfActualCandidates = $whatIfQuery->count();

        }


        $whatIfTarget = $whatIfForm['target_hires'];

        $whatIfPassRate = $whatIfForm['pass_rate'];


        $whatIfRequiredCandidates = $whatIfTarget > 0

            ? (int) ceil(
                $whatIfTarget / ($whatIfPassRate / 100)
            )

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
        | Y. EXECUTIVE INSIGHTS
        |--------------------------------------------------------------------------
        */

        $executiveInsights = [];


        if ($activeVacancies === 0) {

            $executiveInsights[] = [

                'type' => 'warning',

                'title' => 'Belum ada lowongan aktif',

                'description' =>
                    'Periksa halaman Lowongan Pekerjaan dan publikasikan lowongan yang telah disetujui.',

            ];

        }


        if ($totalApplications === 0) {

            $executiveInsights[] = [

                'type' => 'info',

                'title' => 'Belum ada data pendaftaran',

                'description' =>
                    'Statistik dan analisis akan terbentuk setelah pendaftaran masuk.',

            ];

        } elseif ($passedApplications === 0) {

            $executiveInsights[] = [

                'type' => 'info',

                'title' => 'Belum ada pelamar diterima',

                'description' =>
                    'Periksa proses peninjauan dan pencatatan hasil seleksi.',

            ];

        }


        if ($upcomingSchedules > 0) {

            $executiveInsights[] = [

                'type' => 'success',

                'title' => 'Agenda seleksi mendatang',

                'description' =>
                    number_format($upcomingSchedules, 0, ',', '.') .
                    ' jadwal seleksi akan berlangsung.',

            ];

        }


        if ($emailFailedCount > 0) {

            $executiveInsights[] = [

                'type' => 'warning',

                'title' => 'Pengiriman dokumen perlu ditindaklanjuti',

                'description' =>
                    number_format($emailFailedCount, 0, ',', '.') .
                    ' pengiriman dokumen gagal.',

            ];

        }


        if (empty($executiveInsights)) {

            $executiveInsights[] = [

                'type' => 'success',

                'title' => 'Data rekrutmen tersedia',

                'description' =>
                    'Gunakan KPI, grafik, dan analisis untuk mengevaluasi kebutuhan rekrutmen.',

            ];

        }


        /*
        |--------------------------------------------------------------------------
        | Z. PEMETAAN RPS SISTEM INFORMASI EKSEKUTIF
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
        | AA. ANALISIS KEBUTUHAN ORGANISASI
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
        | AB. TAHAPAN SDLC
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
        | AC. RINGKASAN ETL
        |--------------------------------------------------------------------------
        */

        $etlMetrics = [

            [
                'stage' => 'Extract',

                'description' =>
                    'Mengambil data pelamar, lowongan, program, jadwal, hasil, dan dokumen dari MySQL.',

                'count' => $totalApplications
                    + $totalVacancies
                    + $totalInternshipPrograms
                    + $totalSchedules
                    + $totalSelectionResults
                    + $totalInternshipDocuments,
            ],

            [
                'stage' => 'Transform',

                'description' =>
                    'Menormalisasi status, jenis lamaran, periode, cabang, dan posisi.',

                'count' => $totalApplications,
            ],

            [
                'stage' => 'Load',

                'description' =>
                    'Menyajikan hasil pengolahan sebagai KPI, grafik, dan laporan.',

                'count' => count($chartMonths)
                    + $branchAnalytics->count()
                    + $positionAnalytics->count(),
            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | AD. STATUS KETERSEDIAAN MODUL
        |--------------------------------------------------------------------------
        */

        $scheduleModuleAvailable = $hasSchedules;

        $documentModuleAvailable = $hasInternshipDocuments;

        $resultModuleAvailable = $hasSelectionResults;

        $historyModuleAvailable = $hasSelectionHistories;


        /*
        |--------------------------------------------------------------------------
        | AE. DATA UNTUK DASHBOARD INDEX BARU
        |--------------------------------------------------------------------------
        */

        $viewData = compact(

            // IDENTITAS

            'user',
            'displayName',
            'avatar',
            'dashboardPage',
            'pageTitle',
            'pageDescription',
            'today',


            // PENDAFTAR

            'totalApplications',
            'totalApplicants',
            'todayApplications',

            'totalStaff',
            'totalInternship',

            'totalStaffApplications',
            'totalInternshipApplications',

            'passedApplications',
            'rejectedApplications',
            'pendingApplications',
            'activeProcessApplications',
            'inProcessApplications',
            'otherApplications',

            'totalRejected',
            'totalInProcess',

            'totalPending',
            'totalPassed',
            'totalInternshipPassed',

            'conversionRate',

            'statusDistribution',
            'recruitmentTypeComparison',


            // LOWONGAN

            'totalVacancies',
            'activeVacancies',
            'draftVacancies',
            'closedVacancies',

            'vacancyDescription',
            'vacancyTable',
            'vacancyTitleColumn',
            'vacancyLocationColumn',
            'vacancyStatusColumn',
            'vacancyActiveColumn',
            'vacancyRows',


            // PROGRAM MAGANG

            'totalInternshipPrograms',
            'totalPrograms',
            'activeInternshipPrograms',
            'publishedInternshipPrograms',
            'draftInternshipPrograms',
            'closedInternshipPrograms',
            'archivedInternshipPrograms',
            'programModuleAvailable',


            // PELAMAR TERBARU

            'applicantRows',
            'applicantPaginator',
            'availableUsers',


            // GRAFIK

            'chartMonths',
            'chartMax',


            // ANALISIS

            'branchAnalytics',
            'positionAnalytics',
            'statusAnalytics',
            'typeAnalytics',

            'maxBranchTotal',
            'maxPositionTotal',


            // DRILLDOWN

            'drilldownRows',
            'drilldownTitle',
            'drilldownType',
            'drilldownValue',


            // JADWAL SELEKSI

            'totalSchedules',
            'upcomingSchedules',
            'scheduleRows',


            // HASIL SELEKSI

            'totalSelectionResults',
            'selectionResultRows',


            // RIWAYAT SELEKSI

            'totalSelectionHistories',
            'selectionHistoryRows',


            // DOKUMEN MAGANG

            'totalInternshipDocuments',
            'loaIssuedCount',
            'certificateIssuedCount',
            'emailSentCount',
            'emailFailedCount',
            'failedDocumentCount',
            'internshipDocumentRows',


            // LAPORAN RINGKAS

            'reportSummary',
            'reportRows',
            'reportFrom',
            'reportTo',
            'reportBranch',
            'reportType',


            // WHAT-IF

            'whatIfBase',
            'whatIfForm',
            'whatIfResult',


            // EXECUTIVE INSIGHTS

            'executiveInsights',


            // SIE

            'sieCourse',
            'sieCpl',
            'sieCpmks',
            'sieIndicators',


            // ORGANISASI DAN SDLC

            'organizationalNeeds',
            'sdlcStages',


            // ETL

            'etlMetrics',


            // STATUS TABEL DATABASE

            'hasApplications',
            'hasUsers',
            'hasVacancies',
            'hasInternshipPrograms',
            'hasSchedules',
            'hasSelectionResults',
            'hasSelectionHistories',
            'hasInternshipDocuments',


            // KETERSEDIAAN MODUL

            'scheduleModuleAvailable',
            'documentModuleAvailable',
            'resultModuleAvailable',
            'historyModuleAvailable'

        );


        /*
        |--------------------------------------------------------------------------
        | AF. CATATAN PERFORMA DASHBOARD
        |--------------------------------------------------------------------------
        */

        if (config('app.debug')) {

            logger()->debug(
                'HRD Dashboard Performance',
                [

                    'execution_ms' => round(
                        (microtime(true) - $startedAt) * 1000,
                        2
                    ),

                    'applications' => $totalApplications,

                    'staff' => $totalStaff,

                    'internship' => $totalInternship,

                    'vacancies' => $totalVacancies,

                    'internship_programs' => $totalInternshipPrograms,

                ]
            );

        }


        /*
        |--------------------------------------------------------------------------
        | AG. TAMPILKAN DASHBOARD HRD BARU
        |--------------------------------------------------------------------------
        |
        | Tidak ada lagi pemanggilan hrd.dashboard yang lama.
        | Dashboard selalu menggunakan folder dan file baru.
        |
        */

        return view(
            'hrd.dashboard.index',
            $viewData
        );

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

        // Cek dokumen LoA milik lamaran pelamar.
        $loaDocument = null;

        // Cek dokumen sertifikat milik lamaran pelamar.
        $certificateDocument = null;

        if (
            $application &&
            $application->job_type === 'internship' &&
            $application->status === 'lolos'
        ) {
            $loaDocument = InternshipDocument::where(
                'job_application_id',
                $application->id
            )
                ->where('document_type', 'loa')
                ->first();

            $certificateDocument = InternshipDocument::where(
                'job_application_id',
                $application->id
            )
                ->where('document_type', 'certificate')
                ->first();
        }

        return view(
            'dashboards.pelamar',
            compact(
                'user',
                'application',
                'loaDocument',
                'certificateDocument'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 4. DOWNLOAD LoA UNTUK PELAMAR
    |--------------------------------------------------------------------------
    */

    public function downloadLoa($id)
    {
        // Ambil lamaran milik pengguna yang sedang login.
        $application = JobApplication::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('job_type', 'internship')
            ->where('status', 'lolos')
            ->firstOrFail();

        // Ambil dokumen LoA milik lamaran tersebut.
        $document = InternshipDocument::where(
            'job_application_id',
            $application->id
        )
            ->where('document_type', 'loa')
            ->firstOrFail();

        // Pastikan file tersedia di penyimpanan privat.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'Dokumen LoA tidak ditemukan.'
        );

        // Unduh dokumen.
        return $disk->download(
            $document->file_path,
            'LoA-' . $application->id . '.pdf'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. DOWNLOAD SERTIFIKAT MAGANG UNTUK PELAMAR
    |--------------------------------------------------------------------------
    */

    public function downloadCertificate($id)
    {
        // Ambil lamaran milik pengguna yang sedang login.
        $application = JobApplication::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('job_type', 'internship')
            ->where('status', 'lolos')
            ->firstOrFail();

        // Pastikan tanggal akhir magang tersedia.
        abort_unless(
            $application->internship_end_date,
            404,
            'Tanggal akhir magang tidak ditemukan.'
        );

        // Unduhan sertifikat hanya tersedia mulai H-3.
        $downloadAvailableDate = Carbon::parse(
            $application->internship_end_date
        )->startOfDay()->subDays(3);

        abort_if(
            Carbon::today()->lt($downloadAvailableDate),
            403,
            'Sertifikat magang baru dapat diunduh mulai H-3 sebelum magang berakhir.'
        );

        // Ambil sertifikat milik lamaran tersebut.
        $document = InternshipDocument::where(
            'job_application_id',
            $application->id
        )
            ->where('document_type', 'certificate')
            ->firstOrFail();

        // Pastikan file tersedia di penyimpanan privat.
        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($document->file_path),
            404,
            'File sertifikat tidak ditemukan.'
        );

        // Unduh sertifikat.
        return $disk->download(
            $document->file_path,
            'Sertifikat-Magang-' . $application->id . '.pdf'
        );
    }
}