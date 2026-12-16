<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

class JobVacancyController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DAFTAR LOWONGAN DAN STATISTIK
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $hasVacancies = Schema::hasTable('job_vacancies');

        $totalVacancies = 0;
        $activeVacancies = 0;
        $inactiveVacancies = 0;
        $draftVacancies = 0;
        $closedVacancies = 0;
        $archivedVacancies = 0;

        $vacancyRows = collect();

        if ($hasVacancies) {

            $today = Carbon::today()->toDateString();

            $query = DB::table('job_vacancies');

            // TOTAL SELURUH LOWONGAN

            $totalVacancies = (clone $query)->count();


            // TOTAL LOWONGAN AKTIF

            $activeVacancies = (clone $query)
                ->where('status', 'published')
                ->where(function ($builder) use ($today) {

                    $builder
                        ->whereNull('deadline')
                        ->orWhereDate('deadline', '>=', $today);

                })
                ->count();


            // TOTAL LOWONGAN NONAKTIF

            $inactiveVacancies =
                $totalVacancies - $activeVacancies;


            // TOTAL LOWONGAN DRAFT

            $draftVacancies = (clone $query)
                ->where('status', 'draft')
                ->count();


            // TOTAL LOWONGAN DITUTUP ATAU KEDALUWARSA

            $closedVacancies = (clone $query)
                ->where(function ($builder) use ($today) {

                    $builder
                        ->where('status', 'closed')
                        ->orWhere(function ($subQuery) use ($today) {

                            $subQuery
                                ->where('status', 'published')
                                ->whereNotNull('deadline')
                                ->whereDate('deadline', '<', $today);

                        });

                })
                ->count();


            // TOTAL LOWONGAN DIARSIPKAN

            $archivedVacancies = (clone $query)
                ->where('status', 'archived')
                ->count();


            // DAFTAR LOWONGAN

            $vacancyRows = $query
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
                ->map(function ($vacancy) {

                    $vacancy->is_active =
                        $this->isVacancyActive($vacancy);

                    return $vacancy;

                });

        }

        return view(
            'hrd.programs.vacancies.index',
            compact(
                'hasVacancies',
                'totalVacancies',
                'activeVacancies',
                'inactiveVacancies',
                'draftVacancies',
                'closedVacancies',
                'archivedVacancies',
                'vacancyRows'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. PEMERIKSAAN TABEL LOWONGAN
    |--------------------------------------------------------------------------
    */

    private function ensureVacancyTableExists(): void
    {
        abort_unless(
            Schema::hasTable('job_vacancies'),
            503,
            'Tabel lowongan pekerjaan belum tersedia.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 3. PEMERIKSAAN STATUS AKTIF
    |--------------------------------------------------------------------------
    */

    private function isVacancyActive($vacancy): bool
    {
        if ($vacancy->status !== 'published') {

            return false;

        }

        if (empty($vacancy->deadline)) {

            return true;

        }

        return Carbon::parse($vacancy->deadline)
            ->startOfDay()
            ->gte(Carbon::today());
    }


    /*
    |--------------------------------------------------------------------------
    | 4. VALIDASI DATA LOWONGAN
    |--------------------------------------------------------------------------
    */

    private function validateVacancy(Request $request): array
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'required',
                'string',
            ],

            'qualifications' => [
                'required',
                'string',
            ],

            'employment_type' => [
                'required',
                'string',
                'max:50',
            ],

            'deadline' => [
                'nullable',
                'date_format:Y-m-d',
            ],

        ], [

            'title.required' =>
                'Nama posisi pekerjaan wajib diisi.',

            'title.max' =>
                'Nama posisi maksimal 150 karakter.',

            'description.required' =>
                'Deskripsi pekerjaan wajib diisi.',

            'qualifications.required' =>
                'Kualifikasi pekerjaan wajib diisi.',

            'employment_type.required' =>
                'Jenis pekerjaan wajib dipilih.',

            'employment_type.max' =>
                'Jenis pekerjaan maksimal 50 karakter.',

            'deadline.date_format' =>
                'Format batas pendaftaran tidak valid.',

        ]);

        $validated['title'] =
            trim($validated['title']);

        $validated['description'] =
            trim($validated['description']);

        $validated['qualifications'] =
            trim($validated['qualifications']);

        $validated['employment_type'] =
            trim($validated['employment_type']);

        $validated['deadline'] =
            $validated['deadline'] ?? null;

        return $validated;
    }


    /*
    |--------------------------------------------------------------------------
    | 5. TAMBAH LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->ensureVacancyTableExists();

        $validated = $this->validateVacancy($request);

        $currentTime = now();

        $validated['status'] = 'draft';

        $validated['created_by'] = Auth::id();

        $validated['published_at'] = null;

        $validated['created_at'] = $currentTime;

        $validated['updated_at'] = $currentTime;


        // KOMPATIBILITAS SEMENTARA DENGAN DATABASE LAMA

        if (Schema::hasColumn('job_vacancies', 'branch')) {

            $validated['branch'] = '';

        }


        // SIMPAN DATA LOWONGAN

        DB::table('job_vacancies')
            ->insert($validated);

        return redirect()
            ->route('hrd.programs.vacancies.index')
            ->with(
                'success',
                'Lowongan berhasil ditambahkan. Aktifkan lowongan agar dapat ditampilkan pada website.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 6. DETAIL LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $this->ensureVacancyTableExists();

        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(
            !$vacancy,
            404,
            'Lowongan tidak ditemukan.'
        );

        return response()->json([

            'success' => true,

            'data' => [

                'id' => $vacancy->id,

                'title' => $vacancy->title,

                'description' => $vacancy->description,

                'qualifications' => $vacancy->qualifications,

                'employment_type' => $vacancy->employment_type,

                'deadline' => $vacancy->deadline
                    ? Carbon::parse(
                        $vacancy->deadline
                    )->format('Y-m-d')
                    : null,

                'status' => $vacancy->status,

                'published_at' => $vacancy->published_at,

                'is_active' => $this->isVacancyActive(
                    $vacancy
                ),

            ],

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 7. EDIT LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $this->ensureVacancyTableExists();

        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(
            !$vacancy,
            404,
            'Lowongan tidak ditemukan.'
        );

        if ($vacancy->status === 'archived') {

            return back()->with(
                'error',
                'Lowongan yang sudah diarsipkan tidak dapat diubah.'
            );

        }


        // VALIDASI DATA

        $validated = $this->validateVacancy($request);

        $validated['updated_at'] = now();


        // PERBARUI LOWONGAN

        DB::table('job_vacancies')
            ->where('id', $id)
            ->update($validated);

        return redirect()
            ->route('hrd.programs.vacancies.index')
            ->with(
                'success',
                'Informasi lowongan berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 8. AKTIFKAN DAN NONAKTIFKAN LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $this->ensureVacancyTableExists();

        $validated = $request->validate([

            'status' => [
                'required',
                'in:draft,published,closed,archived',
            ],

        ], [

            'status.required' =>
                'Status lowongan wajib dipilih.',

            'status.in' =>
                'Status lowongan tidak valid.',

        ]);

        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(
            !$vacancy,
            404,
            'Lowongan tidak ditemukan.'
        );

        $newStatus = $validated['status'];


        // CEK LOWONGAN ARSIP

        if ($vacancy->status === 'archived') {

            return back()->with(
                'error',
                'Lowongan yang telah diarsipkan tidak dapat diaktifkan kembali.'
            );

        }


        // CEK BATAS PENDAFTARAN

        if ($newStatus === 'published') {

            if (
                !empty($vacancy->deadline) &&
                Carbon::parse($vacancy->deadline)
                    ->startOfDay()
                    ->lt(Carbon::today())
            ) {

                return back()->with(
                    'error',
                    'Lowongan tidak dapat diaktifkan karena batas pendaftaran telah terlewati. Silakan perbarui tanggal terlebih dahulu.'
                );

            }

        }


        // VALIDASI ARSIP

        if (
            $newStatus === 'archived' &&
            $vacancy->status !== 'closed'
        ) {

            return back()->with(
                'error',
                'Nonaktifkan lowongan terlebih dahulu sebelum mengarsipkannya.'
            );

        }


        // WAKTU PUBLIKASI

        $publishedAt = $vacancy->published_at;

        if (
            $newStatus === 'published' &&
            empty($publishedAt)
        ) {

            $publishedAt = now();

        }

        if ($newStatus === 'draft') {

            $publishedAt = null;

        }


        // SIMPAN STATUS BARU

        DB::table('job_vacancies')
            ->where('id', $id)
            ->update([

                'status' => $newStatus,

                'published_at' => $publishedAt,

                'updated_at' => now(),

            ]);


        // NOTIFIKASI STATUS

        $messages = [

            'draft' =>
                'Lowongan berhasil disimpan sebagai draft.',

            'published' =>
                'Lowongan berhasil diaktifkan.',

            'closed' =>
                'Lowongan berhasil dinonaktifkan.',

            'archived' =>
                'Lowongan berhasil diarsipkan.',

        ];

        return redirect()
            ->route('hrd.programs.vacancies.index')
            ->with(
                'success',
                $messages[$newStatus]
            );
    }
}