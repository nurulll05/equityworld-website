<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;

class InternshipProgramController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. DAFTAR PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $tableExists = Schema::hasTable('internship_programs');

        $totalPrograms = 0;
        $publishedPrograms = 0;
        $draftPrograms = 0;
        $closedPrograms = 0;
        $archivedPrograms = 0;

        $perPage = 10;

        if ($tableExists) {

            $baseQuery = DB::table('internship_programs');

            // TOTAL PROGRAM
            $totalPrograms = (clone $baseQuery)->count();

            // PROGRAM PUBLISHED
            $publishedPrograms = (clone $baseQuery)
                ->where('status', 'published')
                ->count();

            // PROGRAM DRAFT
            $draftPrograms = (clone $baseQuery)
                ->where('status', 'draft')
                ->count();

            // PROGRAM CLOSED
            $closedPrograms = (clone $baseQuery)
                ->where('status', 'closed')
                ->count();

            // PROGRAM ARCHIVED
            $archivedPrograms = (clone $baseQuery)
                ->where('status', 'archived')
                ->count();


            // QUERY DATA PROGRAM

            $query = DB::table('internship_programs');


            // PENCARIAN

            if ($request->filled('search')) {

                $search = trim($request->input('search'));

                $query->where(function ($builder) use ($search) {

                    $builder->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );

                    $builder->orWhere(
                        'description',
                        'like',
                        "%{$search}%"
                    );

                });

            }


            // FILTER STATUS

            $allowedStatuses = [
                'draft',
                'published',
                'closed',
                'archived',
            ];

            if (
                $request->filled('status') &&
                in_array($request->status, $allowedStatuses, true)
            ) {

                $query->where('status', $request->status);

            }


            // PAGINATION

            $programs = $query
                ->orderByDesc('created_at')
                ->paginate($perPage)
                ->withQueryString();


            /*
            |--------------------------------------------------------------------------
            | KONVERSI TANGGAL
            |--------------------------------------------------------------------------
            |
            | Blade menggunakan format Carbon melalui ->format().
            | Query Builder mengembalikan tanggal dalam bentuk string.
            | Karena itu tanggal dikonversi terlebih dahulu.
            |
            */

            $programs->getCollection()->transform(
                function ($program) {

                    $dateColumns = [
                        'registration_start',
                        'registration_end',
                        'internship_start',
                        'internship_end',
                        'created_at',
                        'updated_at',
                    ];

                    foreach ($dateColumns as $column) {

                        $program->{$column} = !empty($program->{$column})
                            ? Carbon::parse($program->{$column})
                            : null;

                    }

                    return $program;

                }
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | TABEL BELUM TERSEDIA
            |--------------------------------------------------------------------------
            |
            | Menjaga halaman tidak langsung error ketika migration
            | belum diterapkan pada database.
            |
            */

            $programs = new LengthAwarePaginator(
                [],
                0,
                $perPage,
                LengthAwarePaginator::resolveCurrentPage(),
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                ]
            );

        }


        return view(
            'hrd.programs.internship.index',
            compact(
                'programs',
                'totalPrograms',
                'publishedPrograms',
                'draftPrograms',
                'closedPrograms',
                'archivedPrograms',
                'tableExists'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. VALIDASI PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    private function validateProgram(Request $request): array
    {
        return $request->validate([

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'required',
                'string',
            ],

            'requirements' => [
                'nullable',
                'string',
            ],

            'registration_start' => [
                'nullable',
                'date',
            ],

            'registration_end' => [
                'nullable',
                'date',
                'after_or_equal:registration_start',
            ],

            'internship_start' => [
                'nullable',
                'date',
            ],

            'internship_end' => [
                'nullable',
                'date',
                'after_or_equal:internship_start',
            ],

            'quota' => [
                'required',
                'integer',
                'min:0',
                'max:10000',
            ],

        ], [

            'name.required' =>
                'Nama program wajib diisi.',

            'description.required' =>
                'Deskripsi program wajib diisi.',

            'registration_end.after_or_equal' =>
                'Akhir pendaftaran tidak boleh sebelum awal pendaftaran.',

            'internship_end.after_or_equal' =>
                'Akhir pelaksanaan tidak boleh sebelum awal pelaksanaan.',

            'quota.required' =>
                'Kuota peserta wajib diisi.',

            'quota.min' =>
                'Kuota peserta tidak boleh kurang dari nol.',

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 3. TAMBAH PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        if (!Schema::hasTable('internship_programs')) {

            return back()->with(
                'error',
                'Tabel internship_programs belum tersedia. Periksa migration terlebih dahulu.'
            );

        }


        $validated = $this->validateProgram($request);


        $validated['status'] = 'draft';

        $validated['created_by'] = Auth::id();

        $validated['created_at'] = now();

        $validated['updated_at'] = now();


        DB::table('internship_programs')->insert($validated);


        return redirect()
            ->route('hrd.programs.internship.index')
            ->with(
                'success',
                'Program magang berhasil ditambahkan sebagai Draft.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 4. DETAIL PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        abort_unless(
            Schema::hasTable('internship_programs'),
            404,
            'Tabel program magang belum tersedia.'
        );


        $program = DB::table('internship_programs')
            ->where('id', $id)
            ->first();


        abort_if(
            !$program,
            404,
            'Program magang tidak ditemukan.'
        );


        return response()->json([

            'success' => true,

            'data' => [

                'id' => $program->id,

                'name' => $program->name,

                'description' => $program->description,

                'requirements' => $program->requirements,

                'registration_start' => $program->registration_start,

                'registration_end' => $program->registration_end,

                'internship_start' => $program->internship_start,

                'internship_end' => $program->internship_end,

                'quota' => $program->quota,

                'status' => $program->status,

                'created_at' => $program->created_at,

                'updated_at' => $program->updated_at,

            ],

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 5. EDIT PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        abort_unless(
            Schema::hasTable('internship_programs'),
            404,
            'Tabel program magang belum tersedia.'
        );


        $program = DB::table('internship_programs')
            ->where('id', $id)
            ->first();


        abort_if(
            !$program,
            404,
            'Program magang tidak ditemukan.'
        );


        if ($program->status === 'archived') {

            return back()->with(
                'error',
                'Program yang sudah diarsipkan tidak dapat diubah.'
            );

        }


        $validated = $this->validateProgram($request);


        $validated['updated_at'] = now();


        DB::table('internship_programs')
            ->where('id', $id)
            ->update($validated);


        return redirect()
            ->route('hrd.programs.internship.index')
            ->with(
                'success',
                'Informasi program magang berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 6. PUBLIKASI, PENUTUPAN, DAN PENGARSIPAN
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        abort_unless(
            Schema::hasTable('internship_programs'),
            404,
            'Tabel program magang belum tersedia.'
        );


        $validated = $request->validate([

            'status' => [
                'required',
                'in:draft,published,closed,archived',
            ],

        ]);


        $program = DB::table('internship_programs')
            ->where('id', $id)
            ->first();


        abort_if(
            !$program,
            404,
            'Program magang tidak ditemukan.'
        );


        $newStatus = $validated['status'];


        // PROGRAM YANG SUDAH DIARSIPKAN TIDAK DAPAT DIAKTIFKAN

        if ($program->status === 'archived') {

            return back()->with(
                'error',
                'Program yang sudah diarsipkan tidak dapat diaktifkan kembali.'
            );

        }


        // PERIKSA PERIODE PENDAFTARAN

        if (
            $newStatus === 'published' &&
            $program->registration_end &&
            Carbon::parse($program->registration_end)->lt(Carbon::today())
        ) {

            return back()->with(
                'error',
                'Program tidak dapat diterbitkan karena periode pendaftaran telah berakhir.'
            );

        }


        // ARSIP HANYA UNTUK PROGRAM YANG SUDAH DITUTUP

        if (
            $newStatus === 'archived' &&
            $program->status !== 'closed'
        ) {

            return back()->with(
                'error',
                'Tutup program terlebih dahulu sebelum mengarsipkannya.'
            );

        }


        DB::table('internship_programs')
            ->where('id', $id)
            ->update([

                'status' => $newStatus,

                'updated_at' => now(),

            ]);


        $messages = [

            'draft' =>
                'Program berhasil dikembalikan menjadi Draft.',

            'published' =>
                'Program magang berhasil diterbitkan.',

            'closed' =>
                'Program magang berhasil ditutup.',

            'archived' =>
                'Program magang berhasil diarsipkan.',

        ];


        return redirect()
            ->route('hrd.programs.internship.index')
            ->with('success', $messages[$newStatus]);
    }
}