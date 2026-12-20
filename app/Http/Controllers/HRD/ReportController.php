<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR STATUS REKRUTMEN
    |--------------------------------------------------------------------------
    */

    private array $passedStatuses = [
        'lolos',
        'lulus',
        'diterima',
        'accepted',
        'passed',
        'qualified',
    ];

    private array $rejectedStatuses = [
        'ditolak',
        'rejected',
        'gagal',
        'failed',
    ];

    private array $pendingStatuses = [
        'submitted',
        'pending',
        'menunggu',
        'baru',
        'belum_ditinjau',
    ];

    private array $inProcessStatuses = [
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
    | VALIDASI FILTER
    |--------------------------------------------------------------------------
    */

    private function validateFilters(Request $request): array
    {
        return $request->validate([

            'from' => [
                'nullable',
                'date',
            ],

            'to' => [
                'nullable',
                'date',
                'after_or_equal:from',
            ],

            'job_type' => [
                'nullable',
                'in:all,staff,internship',
            ],

            'status' => [
                'nullable',
                'string',
                'max:50',
            ],

            'branch' => [
                'nullable',
                'string',
                'max:150',
            ],

        ], [

            'from.date' =>
                'Tanggal awal laporan tidak valid.',

            'to.date' =>
                'Tanggal akhir laporan tidak valid.',

            'to.after_or_equal' =>
                'Tanggal akhir tidak boleh sebelum tanggal awal.',

            'job_type.in' =>
                'Jenis lamaran tidak valid.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY DASAR LAPORAN
    |--------------------------------------------------------------------------
    */

    private function buildReportQuery(array $filters)
    {
        $query = DB::table('job_applications');

        // FILTER TANGGAL AWAL

        if (
            !empty($filters['from']) &&
            Schema::hasColumn('job_applications', 'created_at')
        ) {

            $query->where(
                'created_at',
                '>=',
                Carbon::parse($filters['from'])->startOfDay()
            );

        }

        // FILTER TANGGAL AKHIR

        if (
            !empty($filters['to']) &&
            Schema::hasColumn('job_applications', 'created_at')
        ) {

            $query->where(
                'created_at',
                '<',
                Carbon::parse($filters['to'])->addDay()->startOfDay()
            );

        }

        // FILTER JENIS LAMARAN

        if (
            !empty($filters['job_type']) &&
            $filters['job_type'] !== 'all' &&
            Schema::hasColumn('job_applications', 'job_type')
        ) {

            $query->whereRaw(
                "LOWER(TRIM(COALESCE(job_type, ''))) = ?",
                [
                    strtolower($filters['job_type'])
                ]
            );

        }

        // FILTER STATUS

        if (
            !empty($filters['status']) &&
            Schema::hasColumn('job_applications', 'status')
        ) {

            $query->whereRaw(
                "LOWER(TRIM(COALESCE(status, ''))) = ?",
                [
                    strtolower(trim($filters['status']))
                ]
            );

        }

        // FILTER CABANG

        if (
            !empty($filters['branch']) &&
            Schema::hasColumn('job_applications', 'branch')
        ) {

            $query->where(
                'branch',
                'like',
                '%' . trim($filters['branch']) . '%'
            );

        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG BERDASARKAN STATUS
    |--------------------------------------------------------------------------
    */

    private function countByStatuses(
        $query,
        array $statuses
    ): int {

        if (
            !Schema::hasColumn('job_applications', 'status') ||
            empty($statuses)
        ) {
            return 0;
        }

        $placeholders = implode(
            ',',
            array_fill(0, count($statuses), '?')
        );

        return (clone $query)
            ->whereRaw(
                "LOWER(TRIM(COALESCE(status, ''))) IN ({$placeholders})",
                $statuses
            )
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | KOLOM DATA LAPORAN
    |--------------------------------------------------------------------------
    */

    private function getReportColumns(): array
    {
        $availableColumns = Schema::getColumnListing(
            'job_applications'
        );

        $preferredColumns = [

            'id',
            'full_name',
            'email',
            'phone',
            'job_type',
            'position',
            'branch',
            'status',
            'created_at',

        ];

        return array_values(
            array_filter(
                $preferredColumns,
                fn ($column) => in_array(
                    $column,
                    $availableColumns,
                    true
                )
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REKAPITULASI PENDAFTARAN BULANAN
    |--------------------------------------------------------------------------
    */

    private function buildMonthlySummary($reportQuery): array
    {
        if (
            !Schema::hasColumn(
                'job_applications',
                'created_at'
            )
        ) {
            return [];
        }

        $query = (clone $reportQuery)

            ->selectRaw(
                'YEAR(created_at) AS report_year'
            )

            ->selectRaw(
                'MONTH(created_at) AS report_month'
            )

            ->selectRaw(
                'COUNT(*) AS total'
            );

        // HITUNG DITERIMA DAN DITOLAK

        if (
            Schema::hasColumn(
                'job_applications',
                'status'
            )
        ) {

            $passedPlaceholders = implode(
                ',',
                array_fill(
                    0,
                    count($this->passedStatuses),
                    '?'
                )
            );

            $rejectedPlaceholders = implode(
                ',',
                array_fill(
                    0,
                    count($this->rejectedStatuses),
                    '?'
                )
            );

            $query->selectRaw(
                "SUM(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ({$passedPlaceholders})
                        THEN 1 ELSE 0
                    END
                ) AS passed",
                $this->passedStatuses
            );

            $query->selectRaw(
                "SUM(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ({$rejectedPlaceholders})
                        THEN 1 ELSE 0
                    END
                ) AS rejected",
                $this->rejectedStatuses
            );

        } else {

            $query->selectRaw('0 AS passed');
            $query->selectRaw('0 AS rejected');

        }

        // HITUNG STAFF DAN MAGANG

        if (
            Schema::hasColumn(
                'job_applications',
                'job_type'
            )
        ) {

            $query->selectRaw(
                "SUM(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(job_type, ''))) = ?
                        THEN 1 ELSE 0
                    END
                ) AS staff",
                ['staff']
            );

            $query->selectRaw(
                "SUM(
                    CASE
                        WHEN LOWER(TRIM(COALESCE(job_type, ''))) = ?
                        THEN 1 ELSE 0
                    END
                ) AS internship",
                ['internship']
            );

        } else {

            $query->selectRaw('0 AS staff');
            $query->selectRaw('0 AS internship');

        }

        return $query

            ->groupByRaw(
                'YEAR(created_at), MONTH(created_at)'
            )

            ->orderByRaw(
                'YEAR(created_at) ASC, MONTH(created_at) ASC'
            )

            ->get()

            ->map(function ($row) {

                $year = (int) $row->report_year;
                $month = (int) $row->report_month;

                return [

                    'label' => Carbon::create(
                        $year,
                        $month,
                        1
                    )->locale('id')->translatedFormat('F Y'),

                    'year' => $year,

                    'month' => $month,

                    'total' => (int) $row->total,

                    'passed' => (int) $row->passed,

                    'rejected' => (int) $row->rejected,

                    'staff' => (int) $row->staff,

                    'internship' => (int) $row->internship,

                ];

            })

            ->values()

            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | KONVERSI STATUS UNTUK EKSPOR
    |--------------------------------------------------------------------------
    */

    private function formatStatusLabel($status): string
    {
        $status = strtolower(
            trim((string) $status)
        );

        if (
            in_array(
                $status,
                $this->passedStatuses,
                true
            )
        ) {
            return 'Diterima';
        }

        if (
            in_array(
                $status,
                $this->rejectedStatuses,
                true
            )
        ) {
            return 'Ditolak';
        }

        if (
            in_array(
                $status,
                $this->pendingStatuses,
                true
            )
        ) {
            return 'Menunggu';
        }

        if (
            in_array(
                $status,
                $this->inProcessStatuses,
                true
            )
        ) {
            return 'Dalam Proses';
        }

        return $status !== ''
            ? ucwords(str_replace('_', ' ', $status))
            : 'Belum ditinjau';
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN LAPORAN DATA PELAMAR
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $hasApplications = Schema::hasTable(
            'job_applications'
        );

        $filters = $this->validateFilters($request);

        // Maksimal 100 data terbaru pada tabel detail.

        $perPage = 100;

        $reportSummary = [

            'total' => 0,

            'staff' => 0,

            'internship' => 0,

            'passed' => 0,

            'rejected' => 0,

            'pending' => 0,

            'in_process' => 0,

            'other' => 0,

        ];

        $statusDistribution = [

            [
                'label' => 'Diterima',
                'key' => 'accepted',
                'total' => 0,
                'percentage' => 0,
            ],

            [
                'label' => 'Menunggu',
                'key' => 'pending',
                'total' => 0,
                'percentage' => 0,
            ],

            [
                'label' => 'Dalam Proses',
                'key' => 'in_process',
                'total' => 0,
                'percentage' => 0,
            ],

            [
                'label' => 'Ditolak',
                'key' => 'rejected',
                'total' => 0,
                'percentage' => 0,
            ],

            [
                'label' => 'Lainnya',
                'key' => 'other',
                'total' => 0,
                'percentage' => 0,
            ],

        ];

        $chartMonths = [];
        $chartMax = 1;

        $reportRows = new LengthAwarePaginator(
            collect(),
            0,
            $perPage,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]
        );

        if ($hasApplications) {

            $reportQuery = $this->buildReportQuery(
                $filters
            );

            // HITUNG STATISTIK PENDAFTAR DALAM SATU QUERY

            $summaryQuery = (clone $reportQuery)
                ->selectRaw("
                    COUNT(*) AS total,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(job_type, ''))) = 'staff'
                        THEN 1 ELSE 0
                    END) AS staff,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(job_type, ''))) = 'internship'
                        THEN 1 ELSE 0
                    END) AS internship,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ('lolos', 'lulus', 'diterima', 'accepted', 'passed', 'qualified')
                        THEN 1 ELSE 0
                    END) AS passed,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ('ditolak', 'rejected', 'gagal', 'failed')
                        THEN 1 ELSE 0
                    END) AS rejected,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ('submitted', 'pending', 'menunggu', 'baru', 'belum_ditinjau')
                        THEN 1 ELSE 0
                    END) AS pending,

                    SUM(CASE
                        WHEN LOWER(TRIM(COALESCE(status, '')))
                        IN ('diproses', 'proses', 'review', 'screening', 'administrasi', 'tes', 'interview', 'wawancara')
                        THEN 1 ELSE 0
                    END) AS in_process
                ")
                ->first();

            $reportSummary['total'] = (int) $summaryQuery->total;
            $reportSummary['staff'] = (int) $summaryQuery->staff;
            $reportSummary['internship'] = (int) $summaryQuery->internship;
            $reportSummary['passed'] = (int) $summaryQuery->passed;
            $reportSummary['rejected'] = (int) $summaryQuery->rejected;
            $reportSummary['pending'] = (int) $summaryQuery->pending;
            $reportSummary['in_process'] = (int) $summaryQuery->in_process;

            // STATUS LAINNYA

            $reportSummary['other'] = max(
                0,
                $reportSummary['total']
                    - $reportSummary['passed']
                    - $reportSummary['rejected']
                    - $reportSummary['pending']
                    - $reportSummary['in_process']
            );

            // DISTRIBUSI STATUS

            $statusTotals = [

                'accepted' => $reportSummary['passed'],

                'pending' => $reportSummary['pending'],

                'in_process' => $reportSummary['in_process'],

                'rejected' => $reportSummary['rejected'],

                'other' => $reportSummary['other'],

            ];

            foreach (
                $statusDistribution as $index => $item
            ) {

                $total = $statusTotals[$item['key']] ?? 0;

                $statusDistribution[$index]['total'] = $total;

                $statusDistribution[$index]['percentage'] =
                    $reportSummary['total'] > 0
                        ? round(
                            ($total / $reportSummary['total']) * 100,
                            1
                        )
                        : 0;

            }

            // DATA GRAFIK DAN REKAP BULANAN

            $chartMonths = $this->buildMonthlySummary(
                $reportQuery
            );

            $chartMax = max(
                1,
                (int) collect($chartMonths)->max('total')
            );

            // DATA DETAIL PELAMAR

            $columns = $this->getReportColumns();

            if (!empty($columns)) {

                $rowsQuery = (clone $reportQuery)
                    ->select($columns);

                if (
                    Schema::hasColumn(
                        'job_applications',
                        'created_at'
                    )
                ) {

                    $rowsQuery->orderByDesc('created_at');

                } else {

                    $rowsQuery->orderByDesc('id');

                }

                $reportRows = $rowsQuery
                    ->paginate($perPage)
                    ->withQueryString();

            }

        }

        $reportFrom = $filters['from'] ?? '';
        $reportTo = $filters['to'] ?? '';
        $reportType = $filters['job_type'] ?? '';

        // DATA STATISTIK UNTUK TAMPILAN KARTU

        $statistics = [
            [
                'label' => 'Total Pendaftar',
                'value' => $reportSummary['total'],
                'color' => '#102b50',
                'description' => 'Seluruh data pendaftaran',
            ],
            [
                'label' => 'Pendaftar Staff',
                'value' => $reportSummary['staff'],
                'color' => '#3975c6',
                'description' => 'Total pendaftar posisi staff',
            ],
            [
                'label' => 'Pendaftar Magang',
                'value' => $reportSummary['internship'],
                'color' => '#f7941d',
                'description' => 'Total pendaftar posisi magang',
            ],
            [
                'label' => 'Diterima',
                'value' => $reportSummary['passed'],
                'color' => '#16865b',
                'description' => 'Pelamar yang diterima',
            ],
            [
                'label' => 'Ditolak',
                'value' => $reportSummary['rejected'],
                'color' => '#c84c4c',
                'description' => 'Pelamar yang ditolak',
            ],
            [
                'label' => 'Menunggu',
                'value' => $reportSummary['pending'],
                'color' => '#c47b16',
                'description' => 'Pendaftaran yang menunggu',
            ],
        ];

        // KELOMPOK STATUS UNTUK TAMPILAN DETAIL PELAMAR

        $statusGroups = [
            'lolos' => $this->passedStatuses,
            'ditolak' => $this->rejectedStatuses,
            'pending' => $this->pendingStatuses,
            'proses' => $this->inProcessStatuses,
        ];

        return view(
            'hrd.reports.index',
            compact(
                'hasApplications',
                'filters',
                'reportSummary',
                'statusDistribution',
                'reportRows',
                'chartMonths',
                'chartMax',
                'reportFrom',
                'reportTo',
                'reportType',
                'statistics',
                'statusGroups'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EKSPOR DETAIL PELAMAR KE CSV
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        if (
            !Schema::hasTable('job_applications')
        ) {

            return back()->with(
                'error',
                'Tabel job_applications belum tersedia.'
            );

        }

        $filters = $this->validateFilters($request);

        $columns = $this->getReportColumns();

        if (empty($columns)) {

            return back()->with(
                'error',
                'Kolom data laporan belum tersedia.'
            );

        }

        $query = $this->buildReportQuery(
            $filters
        );

        $headers = [

            'id' => 'ID',

            'full_name' => 'Nama Pelamar',

            'email' => 'Email',

            'phone' => 'Nomor Telepon',

            'job_type' => 'Jenis Lamaran',

            'position' => 'Posisi',

            'branch' => 'Cabang',

            'status' => 'Status',

            'created_at' => 'Tanggal Pendaftaran',

        ];

        $csvHeaders = array_map(
            fn ($column) => $headers[$column] ?? $column,
            $columns
        );

        $filename = 'laporan-data-pelamar-' .
            now()->format('Y-m-d-His') .
            '.csv';

        return response()->streamDownload(

            function () use (
                $query,
                $columns,
                $csvHeaders
            ) {

                $output = fopen('php://output', 'w');

                // BOM agar Excel membaca UTF-8 dengan benar.

                fwrite($output, "\xEF\xBB\xBF");

                fputcsv(
                    $output,
                    $csvHeaders,
                    ',',
                    '"',
                    '\\'
                );

                if (
                    Schema::hasColumn(
                        'job_applications',
                        'created_at'
                    )
                ) {

                    $query->orderByDesc('created_at');

                } else {

                    $query->orderByDesc('id');

                }

                foreach (
                    $query->select($columns)->cursor() as $row
                ) {

                    $values = [];

                    foreach ($columns as $column) {

                        $value = $row->{$column} ?? '';

                        if ($column === 'job_type') {

                            $type = strtolower(
                                trim((string) $value)
                            );

                            $value = $type === 'internship'
                                ? 'Magang'
                                : (
                                    $type === 'staff'
                                        ? 'Staff'
                                        : $value
                                );

                        } elseif ($column === 'status') {

                            $value = $this->formatStatusLabel(
                                $value
                            );

                        } elseif (
                            $value instanceof \DateTimeInterface
                        ) {

                            $value = $value->format(
                                'Y-m-d H:i:s'
                            );

                        }

                        $values[] = $value;

                    }

                    fputcsv(
                        $output,
                        $values,
                        ',',
                        '"',
                        '\\'
                    );

                }

                fclose($output);

            },

            $filename,

            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'X-Content-Type-Options' => 'nosniff',
            ]

        );
    }
}