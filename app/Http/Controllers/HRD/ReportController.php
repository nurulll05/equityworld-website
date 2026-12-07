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
    | STATUS REKRUTMEN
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
    | 1. VALIDASI FILTER LAPORAN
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
    | 2. QUERY DASAR LAPORAN
    |--------------------------------------------------------------------------
    */

    private function buildReportQuery(array $filters)
    {
        $query = DB::table('job_applications');

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL AWAL
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['from']) &&
            Schema::hasColumn('job_applications', 'created_at')
        ) {

            $query->whereDate(
                'created_at',
                '>=',
                Carbon::parse($filters['from'])->toDateString()
            );

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL AKHIR
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['to']) &&
            Schema::hasColumn('job_applications', 'created_at')
        ) {

            $query->whereDate(
                'created_at',
                '<=',
                Carbon::parse($filters['to'])->toDateString()
            );

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS LAMARAN
        |--------------------------------------------------------------------------
        */

        if (
            !empty($filters['job_type']) &&
            $filters['job_type'] !== 'all' &&
            Schema::hasColumn('job_applications', 'job_type')
        ) {

            $query->where(
                'job_type',
                $filters['job_type']
            );

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | FILTER CABANG
        |--------------------------------------------------------------------------
        */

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
    | 3. MENGHITUNG STATUS
    |--------------------------------------------------------------------------
    */

    private function countByStatuses(
        $query,
        array $statuses
    ): int {

        if (!Schema::hasColumn('job_applications', 'status')) {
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
    | 4. KOLOM LAPORAN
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
                function ($column) use ($availableColumns) {

                    return in_array(
                        $column,
                        $availableColumns,
                        true
                    );

                }
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 5. HALAMAN LAPORAN DATA PELAMAR
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $hasApplications = Schema::hasTable(
            'job_applications'
        );

        $filters = $this->validateFilters($request);

        $perPage = 20;

        /*
        |--------------------------------------------------------------------------
        | NILAI DEFAULT
        |--------------------------------------------------------------------------
        */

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

        $reportRows = new LengthAwarePaginator(
            collect(),
            0,
            $perPage,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA DARI DATABASE
        |--------------------------------------------------------------------------
        */

        if ($hasApplications) {

            $reportQuery = $this->buildReportQuery(
                $filters
            );

            /*
            |--------------------------------------------------------------------------
            | TOTAL PELAMAR
            |--------------------------------------------------------------------------
            */

            $reportSummary['total'] =
                (clone $reportQuery)->count();

            /*
            |--------------------------------------------------------------------------
            | TOTAL STAFF
            |--------------------------------------------------------------------------
            */

            if (
                Schema::hasColumn(
                    'job_applications',
                    'job_type'
                )
            ) {

                $reportSummary['staff'] =
                    (clone $reportQuery)
                    ->where('job_type', 'staff')
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | TOTAL MAGANG
                |--------------------------------------------------------------------------
                */

                $reportSummary['internship'] =
                    (clone $reportQuery)
                    ->where('job_type', 'internship')
                    ->count();

            }

            /*
            |--------------------------------------------------------------------------
            | STATUS DITERIMA
            |--------------------------------------------------------------------------
            */

            $reportSummary['passed'] =
                $this->countByStatuses(
                    $reportQuery,
                    $this->passedStatuses
                );

            /*
            |--------------------------------------------------------------------------
            | STATUS DITOLAK
            |--------------------------------------------------------------------------
            */

            $reportSummary['rejected'] =
                $this->countByStatuses(
                    $reportQuery,
                    $this->rejectedStatuses
                );

            /*
            |--------------------------------------------------------------------------
            | STATUS MENUNGGU
            |--------------------------------------------------------------------------
            */

            $reportSummary['pending'] =
                $this->countByStatuses(
                    $reportQuery,
                    $this->pendingStatuses
                );

            /*
            |--------------------------------------------------------------------------
            | STATUS DALAM PROSES
            |--------------------------------------------------------------------------
            */

            $reportSummary['in_process'] =
                $this->countByStatuses(
                    $reportQuery,
                    $this->inProcessStatuses
                );

            /*
            |--------------------------------------------------------------------------
            | STATUS LAINNYA
            |--------------------------------------------------------------------------
            */

            $reportSummary['other'] = max(
                0,
                $reportSummary['total']
                    - $reportSummary['passed']
                    - $reportSummary['rejected']
                    - $reportSummary['pending']
                    - $reportSummary['in_process']
            );

            /*
            |--------------------------------------------------------------------------
            | DISTRIBUSI STATUS
            |--------------------------------------------------------------------------
            */

            $statusTotals = [

                'accepted' => $reportSummary['passed'],

                'pending' => $reportSummary['pending'],

                'in_process' => $reportSummary['in_process'],

                'rejected' => $reportSummary['rejected'],

                'other' => $reportSummary['other'],

            ];

            foreach ($statusDistribution as $index => $item) {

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

            /*
            |--------------------------------------------------------------------------
            | DATA TABEL LAPORAN
            |--------------------------------------------------------------------------
            */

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

        return view(
            'hrd.reports.index',
            compact(
                'hasApplications',
                'filters',
                'reportSummary',
                'statusDistribution',
                'reportRows'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. EKSPOR LAPORAN CSV
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        if (!Schema::hasTable('job_applications')) {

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

        $query = $this->buildReportQuery($filters);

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
            function ($column) use ($headers) {
                return $headers[$column] ?? $column;
            },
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

                foreach ($query->select($columns)->cursor() as $row) {

                    $values = [];

                    foreach ($columns as $column) {

                        $value = $row->{$column} ?? '';

                        if ($value instanceof \DateTimeInterface) {
                            $value = $value->format('Y-m-d H:i:s');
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