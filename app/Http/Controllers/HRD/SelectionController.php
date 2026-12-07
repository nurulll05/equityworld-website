<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class SelectionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER PEMERIKSAAN DATABASE
    |--------------------------------------------------------------------------
    */

    private function hasTable(string $table): bool
    {
        return Schema::hasTable($table);
    }

    private function findColumn(string $table, array $candidates): ?string
    {
        if (!$this->hasTable($table)) {
            return null;
        }

        $columns = Schema::getColumnListing($table);

        foreach ($candidates as $candidate) {
            if (in_array($candidate, $columns, true)) {
                return $candidate;
            }
        }

        return null;
    }

    private function addIfColumn(
        array &$data,
        string $table,
        array $candidates,
        $value
    ): void {
        $column = $this->findColumn($table, $candidates);

        if ($column !== null) {
            $data[$column] = $value;
        }
    }

    private function emptyPaginator(int $perPage = 15): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            collect(),
            0,
            $perPage,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DATA PILIHAN PELAMAR
    |--------------------------------------------------------------------------
    */

    private function getApplicationOptions()
    {
        if (!$this->hasTable('job_applications')) {
            return collect();
        }

        $columns = Schema::getColumnListing('job_applications');

        $select = ['id'];

        foreach ([
            'full_name',
            'email',
            'position',
            'job_type',
            'status',
        ] as $column) {
            if (in_array($column, $columns, true)) {
                $select[] = $column;
            }
        }

        $query = DB::table('job_applications')
            ->select($select);

        if (in_array('created_at', $columns, true)) {
            $query->orderByDesc('created_at');
        }

        return $query->limit(500)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | 1. JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function schedule()
    {
        $hasSchedules = $this->hasTable('selection_schedules');

        $hasApplications = $this->hasTable('job_applications');

        $scheduleRows = $this->emptyPaginator();

        $totalSchedules = 0;

        $upcomingSchedules = 0;

        $applications = $this->getApplicationOptions();

        if ($hasSchedules) {

            $scheduleQuery = DB::table('selection_schedules as ss');

            $scheduleQuery->select('ss.*');

            $applicationColumn = $this->findColumn(
                'selection_schedules',
                ['application_id', 'job_application_id']
            );

            /*
            |------------------------------------------------------------------
            | RELASI PELAMAR
            |------------------------------------------------------------------
            */

            if (
                $hasApplications &&
                $applicationColumn &&
                Schema::hasColumn('job_applications', 'id')
            ) {

                $scheduleQuery->leftJoin(
                    'job_applications as ja',
                    'ja.id',
                    '=',
                    'ss.' . $applicationColumn
                );

                foreach ([
                    'full_name',
                    'email',
                    'position',
                    'job_type',
                ] as $column) {

                    if (Schema::hasColumn('job_applications', $column)) {

                        $scheduleQuery->addSelect(
                            'ja.' . $column . ' as applicant_' . $column
                        );

                    }

                }

            }

            /*
            |------------------------------------------------------------------
            | TOTAL JADWAL
            |------------------------------------------------------------------
            */

            $totalSchedules = DB::table('selection_schedules')->count();

            /*
            |------------------------------------------------------------------
            | JADWAL MENDATANG
            |------------------------------------------------------------------
            */

            $scheduledColumn = $this->findColumn(
                'selection_schedules',
                ['scheduled_at', 'schedule_at', 'interview_at']
            );

            if ($scheduledColumn) {

                $upcomingSchedules = DB::table('selection_schedules')
                    ->where($scheduledColumn, '>=', Carbon::now())
                    ->count();

                $scheduleQuery->orderBy(
                    'ss.' . $scheduledColumn,
                    'asc'
                );

            } elseif (
                Schema::hasColumn('selection_schedules', 'created_at')
            ) {

                $scheduleQuery->orderByDesc('ss.created_at');

            }

            $scheduleRows = $scheduleQuery
                ->paginate(15)
                ->withQueryString();

        }

        return view(
            'hrd.selection.schedule.index',
            compact(
                'hasSchedules',
                'hasApplications',
                'scheduleRows',
                'totalSchedules',
                'upcomingSchedules',
                'applications'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 2. TAMBAH JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function storeSchedule(Request $request)
    {
        if (!$this->hasTable('selection_schedules')) {
            return back()->with(
                'error',
                'Tabel selection_schedules belum tersedia.'
            );
        }

        if (!$this->hasTable('job_applications')) {
            return back()->with(
                'error',
                'Tabel job_applications belum tersedia.'
            );
        }

        $applicationColumn = $this->findColumn(
            'selection_schedules',
            ['application_id', 'job_application_id']
        );

        $scheduledColumn = $this->findColumn(
            'selection_schedules',
            ['scheduled_at', 'schedule_at', 'interview_at']
        );

        if (!$applicationColumn || !$scheduledColumn) {
            return back()->with(
                'error',
                'Struktur tabel jadwal belum memiliki kolom relasi pelamar dan tanggal seleksi.'
            );
        }

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

        ]);

        $data = [];

        $data[$applicationColumn] = $validated['application_id'];

        $data[$scheduledColumn] = Carbon::parse(
            $validated['scheduled_at']
        )->format('Y-m-d H:i:s');

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['selection_stage', 'stage', 'selection_type', 'type'],
            $validated['selection_stage'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['location', 'meeting_location', 'place'],
            $validated['location'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['notes', 'description'],
            $validated['notes'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['created_by', 'scheduled_by'],
            Auth::id()
        );

        if (Schema::hasColumn('selection_schedules', 'created_at')) {
            $data['created_at'] = now();
        }

        if (Schema::hasColumn('selection_schedules', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('selection_schedules')->insert($data);

        return redirect()
            ->route('hrd.selection.schedule')
            ->with('success', 'Jadwal seleksi berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | 3. UPDATE JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function updateSchedule(Request $request, $id)
    {
        if (!$this->hasTable('selection_schedules')) {
            abort(404, 'Tabel jadwal seleksi tidak ditemukan.');
        }

        $schedule = DB::table('selection_schedules')
            ->where('id', $id)
            ->first();

        abort_if(!$schedule, 404, 'Jadwal seleksi tidak ditemukan.');

        $applicationColumn = $this->findColumn(
            'selection_schedules',
            ['application_id', 'job_application_id']
        );

        $scheduledColumn = $this->findColumn(
            'selection_schedules',
            ['scheduled_at', 'schedule_at', 'interview_at']
        );

        if (!$applicationColumn || !$scheduledColumn) {
            return back()->with(
                'error',
                'Kolom wajib jadwal seleksi belum tersedia.'
            );
        }

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'scheduled_at' => [
                'required',
                'date',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

        ]);

        $data = [

            $applicationColumn => $validated['application_id'],

            $scheduledColumn => Carbon::parse(
                $validated['scheduled_at']
            )->format('Y-m-d H:i:s'),

        ];

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['selection_stage', 'stage', 'selection_type', 'type'],
            $validated['selection_stage'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['location', 'meeting_location', 'place'],
            $validated['location'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_schedules',
            ['notes', 'description'],
            $validated['notes'] ?? null
        );

        if (Schema::hasColumn('selection_schedules', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('selection_schedules')
            ->where('id', $id)
            ->update($data);

        return redirect()
            ->route('hrd.selection.schedule')
            ->with('success', 'Jadwal seleksi berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | 4. HAPUS JADWAL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function destroySchedule($id)
    {
        abort_unless(
            $this->hasTable('selection_schedules'),
            404,
            'Tabel jadwal seleksi tidak ditemukan.'
        );

        $schedule = DB::table('selection_schedules')
            ->where('id', $id)
            ->first();

        abort_if(!$schedule, 404, 'Jadwal tidak ditemukan.');

        DB::table('selection_schedules')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('hrd.selection.schedule')
            ->with('success', 'Jadwal seleksi berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | 5. HASIL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function results()
    {
        $hasResults = $this->hasTable('selection_results');

        $hasHistories = $this->hasTable('selection_histories');

        $hasApplications = $this->hasTable('job_applications');

        $hasUsers = $this->hasTable('users');

        $totalResults = 0;

        $totalHistories = 0;

        $resultRows = $this->emptyPaginator();

        $historyRows = collect();

        $applications = $this->getApplicationOptions();

        if ($hasResults) {

            $resultQuery = DB::table('selection_results as sr');

            $resultQuery->select('sr.*');

            /*
            |------------------------------------------------------------------
            | RELASI DATA PELAMAR
            |------------------------------------------------------------------
            */

            $applicationColumn = $this->findColumn(
                'selection_results',
                ['application_id', 'job_application_id']
            );

            if ($hasApplications && $applicationColumn) {

                $resultQuery->leftJoin(
                    'job_applications as ja',
                    'ja.id',
                    '=',
                    'sr.' . $applicationColumn
                );

                foreach ([
                    'full_name',
                    'email',
                    'position',
                    'job_type',
                ] as $column) {

                    if (Schema::hasColumn('job_applications', $column)) {

                        $resultQuery->addSelect(
                            'ja.' . $column . ' as applicant_' . $column
                        );

                    }

                }

            }

            /*
            |------------------------------------------------------------------
            | RELASI HRD PENILAI
            |------------------------------------------------------------------
            */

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

            $totalResults = DB::table('selection_results')->count();

            if (Schema::hasColumn('selection_results', 'evaluated_at')) {

                $resultQuery->orderByDesc('sr.evaluated_at');

            } elseif (
                Schema::hasColumn('selection_results', 'created_at')
            ) {

                $resultQuery->orderByDesc('sr.created_at');

            }

            $resultRows = $resultQuery
                ->paginate(15)
                ->withQueryString();

        }

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT SELEKSI
        |--------------------------------------------------------------------------
        */

        if ($hasHistories) {

            $historyQuery = DB::table('selection_histories as sh');

            $historyQuery->select('sh.*');

            if (
                $hasApplications &&
                Schema::hasColumn('selection_histories', 'application_id')
            ) {

                $historyQuery->leftJoin(
                    'job_applications as ja',
                    'ja.id',
                    '=',
                    'sh.application_id'
                );

                foreach ([
                    'full_name',
                    'position',
                    'email',
                ] as $column) {

                    if (Schema::hasColumn('job_applications', $column)) {

                        $historyQuery->addSelect(
                            'ja.' . $column . ' as applicant_' . $column
                        );

                    }

                }

            }

            $totalHistories = DB::table('selection_histories')->count();

            if (Schema::hasColumn('selection_histories', 'created_at')) {
                $historyQuery->orderByDesc('sh.created_at');
            }

            $historyRows = $historyQuery
                ->limit(100)
                ->get();

        }

        return view(
            'hrd.selection.results.index',
            compact(
                'hasResults',
                'hasHistories',
                'hasApplications',
                'totalResults',
                'totalHistories',
                'resultRows',
                'historyRows',
                'applications'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | 6. MENAMBAHKAN HASIL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function storeResult(Request $request)
    {
        if (!$this->hasTable('selection_results')) {
            return back()->with(
                'error',
                'Tabel selection_results belum tersedia.'
            );
        }

        $applicationColumn = $this->findColumn(
            'selection_results',
            ['application_id', 'job_application_id']
        );

        $resultColumn = $this->findColumn(
            'selection_results',
            ['result', 'result_status', 'decision', 'status']
        );

        if (!$applicationColumn || !$resultColumn) {
            return back()->with(
                'error',
                'Tabel hasil seleksi belum memiliki kolom relasi pelamar dan hasil.'
            );
        }

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'result' => [
                'required',
                'string',
                'max:100',
            ],

            'score' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

        ]);

        $data = [

            $applicationColumn => $validated['application_id'],

            $resultColumn => $validated['result'],

        ];

        $this->addIfColumn(
            $data,
            'selection_results',
            ['selection_stage', 'stage', 'selection_type', 'type'],
            $validated['selection_stage'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['score', 'nilai'],
            $validated['score'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['notes', 'evaluation_notes', 'description'],
            $validated['notes'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['evaluated_by'],
            Auth::id()
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['evaluated_at'],
            now()
        );

        if (Schema::hasColumn('selection_results', 'created_at')) {
            $data['created_at'] = now();
        }

        if (Schema::hasColumn('selection_results', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('selection_results')->insert($data);

        return redirect()
            ->route('hrd.selection.results')
            ->with('success', 'Hasil seleksi berhasil disimpan.');
    }

    /*
    |--------------------------------------------------------------------------
    | 7. MEMPERBARUI HASIL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function updateResult(Request $request, $id)
    {
        abort_unless(
            $this->hasTable('selection_results'),
            404,
            'Tabel hasil seleksi tidak ditemukan.'
        );

        $resultRecord = DB::table('selection_results')
            ->where('id', $id)
            ->first();

        abort_if(!$resultRecord, 404, 'Hasil seleksi tidak ditemukan.');

        $applicationColumn = $this->findColumn(
            'selection_results',
            ['application_id', 'job_application_id']
        );

        $resultColumn = $this->findColumn(
            'selection_results',
            ['result', 'result_status', 'decision', 'status']
        );

        if (!$applicationColumn || !$resultColumn) {
            return back()->with(
                'error',
                'Kolom wajib hasil seleksi belum tersedia.'
            );
        }

        $validated = $request->validate([

            'application_id' => [
                'required',
                'integer',
                'exists:job_applications,id',
            ],

            'selection_stage' => [
                'nullable',
                'string',
                'max:100',
            ],

            'result' => [
                'required',
                'string',
                'max:100',
            ],

            'score' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],

        ]);

        $data = [

            $applicationColumn => $validated['application_id'],

            $resultColumn => $validated['result'],

        ];

        $this->addIfColumn(
            $data,
            'selection_results',
            ['selection_stage', 'stage', 'selection_type', 'type'],
            $validated['selection_stage'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['score', 'nilai'],
            $validated['score'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['notes', 'evaluation_notes', 'description'],
            $validated['notes'] ?? null
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['evaluated_by'],
            Auth::id()
        );

        $this->addIfColumn(
            $data,
            'selection_results',
            ['evaluated_at'],
            now()
        );

        if (Schema::hasColumn('selection_results', 'updated_at')) {
            $data['updated_at'] = now();
        }

        DB::table('selection_results')
            ->where('id', $id)
            ->update($data);

        return redirect()
            ->route('hrd.selection.results')
            ->with('success', 'Hasil seleksi berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | 8. MENGHAPUS HASIL SELEKSI
    |--------------------------------------------------------------------------
    */

    public function destroyResult($id)
    {
        abort_unless(
            $this->hasTable('selection_results'),
            404,
            'Tabel hasil seleksi tidak ditemukan.'
        );

        $resultRecord = DB::table('selection_results')
            ->where('id', $id)
            ->first();

        abort_if(!$resultRecord, 404, 'Hasil seleksi tidak ditemukan.');

        DB::table('selection_results')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('hrd.selection.results')
            ->with('success', 'Hasil seleksi berhasil dihapus.');
    }
}