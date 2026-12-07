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
        $draftVacancies = 0;
        $closedVacancies = 0;

        $vacancyRows = collect();

        if ($hasVacancies) {

            $query = DB::table('job_vacancies');

            $totalVacancies = (clone $query)->count();

            $activeVacancies = (clone $query)
                ->where('status', 'published')
                ->where(function ($builder) {
                    $builder->whereNull('deadline')
                        ->orWhereDate('deadline', '>=', Carbon::today());
                })
                ->count();

            $draftVacancies = (clone $query)
                ->where('status', 'draft')
                ->count();

            $closedVacancies = (clone $query)
                ->where('status', 'closed')
                ->count();

            $vacancyRows = $query
                ->orderByDesc('created_at')
                ->limit(100)
                ->get();

        }

        return view(
            'hrd.programs.vacancies.index',
            compact(
                'hasVacancies',
                'totalVacancies',
                'activeVacancies',
                'draftVacancies',
                'closedVacancies',
                'vacancyRows'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. VALIDASI LOWONGAN
    |--------------------------------------------------------------------------
    */

    private function validateVacancy(Request $request): array
    {
        return $request->validate([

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
                'date',
            ],

        ], [

            'title.required' =>
                'Posisi pekerjaan wajib diisi.',

            'description.required' =>
                'Deskripsi pekerjaan wajib diisi.',

            'qualifications.required' =>
                'Persyaratan pekerjaan wajib diisi.',

            'employment_type.required' =>
                'Jenis pekerjaan wajib dipilih.',

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 3. TAMBAH LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $this->validateVacancy($request);

        $validated['branch'] = '';

        $validated['status'] = 'draft';

        $validated['created_by'] = Auth::id();

        $validated['published_at'] = null;

        $validated['created_at'] = now();

        $validated['updated_at'] = now();

        DB::table('job_vacancies')->insert($validated);

        return redirect()
            ->route('hrd.programs.vacancies.index')
            ->with(
                'success',
                'Lowongan berhasil ditambahkan sebagai Draft.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 4. DETAIL LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(!$vacancy, 404, 'Lowongan tidak ditemukan.');

        return response()->json([

            'success' => true,

            'data' => [

                'id' => $vacancy->id,

                'title' => $vacancy->title,

                'description' => $vacancy->description,

                'qualifications' => $vacancy->qualifications,

                'employment_type' => $vacancy->employment_type,

                'deadline' => $vacancy->deadline,

                'status' => $vacancy->status,

                'published_at' => $vacancy->published_at,

            ],

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 5. EDIT LOWONGAN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(!$vacancy, 404, 'Lowongan tidak ditemukan.');

        if ($vacancy->status === 'archived') {

            return back()->with(
                'error',
                'Lowongan yang sudah diarsipkan tidak dapat diubah.'
            );

        }

        $validated = $this->validateVacancy($request);

        $validated['branch'] = '';

        $validated['updated_at'] = now();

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
    | 6. PUBLIKASI, PENUTUPAN, DAN ARSIP
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([

            'status' => [
                'required',
                'in:draft,published,closed,archived',
            ],

        ]);

        $vacancy = DB::table('job_vacancies')
            ->where('id', $id)
            ->first();

        abort_if(!$vacancy, 404, 'Lowongan tidak ditemukan.');

        $newStatus = $validated['status'];

        if ($vacancy->status === 'archived') {

            return back()->with(
                'error',
                'Lowongan yang sudah diarsipkan tidak dapat diaktifkan kembali.'
            );

        }

        if ($newStatus === 'published') {

            if (
                $vacancy->deadline &&
                Carbon::parse($vacancy->deadline)->lt(Carbon::today())
            ) {

                return back()->with(
                    'error',
                    'Lowongan tidak dapat diterbitkan karena batas pendaftaran telah lewat.'
                );

            }

        }

        if (
            $newStatus === 'archived' &&
            $vacancy->status !== 'closed'
        ) {

            return back()->with(
                'error',
                'Tutup lowongan terlebih dahulu sebelum mengarsipkannya.'
            );

        }

        $publishedAt = $vacancy->published_at;

        if ($newStatus === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        if ($newStatus === 'draft') {
            $publishedAt = null;
        }

        DB::table('job_vacancies')
            ->where('id', $id)
            ->update([

                'status' => $newStatus,

                'published_at' => $publishedAt,

                'updated_at' => now(),

            ]);

        $messages = [

            'draft' => 'Lowongan berhasil dikembalikan menjadi Draft.',

            'published' => 'Lowongan berhasil diterbitkan.',

            'closed' => 'Lowongan berhasil ditutup.',

            'archived' => 'Lowongan berhasil diarsipkan.',

        ];

        return redirect()
            ->route('hrd.programs.vacancies.index')
            ->with('success', $messages[$newStatus]);
    }
}