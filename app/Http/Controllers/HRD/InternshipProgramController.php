<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class InternshipProgramController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KATEGORI PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    private const PROGRAM_NAMES = [
        'Magang SMA/SMK',
        'Magang Mahasiswa',
    ];


    /*
    |--------------------------------------------------------------------------
    | PEMERIKSAAN KETERSEDIAAN PROGRAM
    |--------------------------------------------------------------------------
    */

    private function isProgramOpen($program): bool
    {
        if ($program->status !== 'published') {

            return false;

        }

        $today = Carbon::today();

        if (
            !empty($program->registration_start) &&
            Carbon::parse($program->registration_start)
                ->startOfDay()
                ->gt($today)
        ) {

            return false;

        }

        if (
            !empty($program->registration_end) &&
            Carbon::parse($program->registration_end)
                ->startOfDay()
                ->lt($today)
        ) {

            return false;

        }

        return true;
    }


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

        $activePrograms = 0;

        $inactivePrograms = 0;

        $programNames = self::PROGRAM_NAMES;

        $availableProgramNames = $programNames;

        $perPage = 10;


        if ($tableExists) {

            // DATA PROGRAM MAGANG

            $baseQuery = DB::table('internship_programs')
                ->whereIn('name', self::PROGRAM_NAMES);


            // TOTAL PROGRAM

            $totalPrograms = (clone $baseQuery)
                ->count();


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


            // PROGRAM AKTIF

            $today = Carbon::today()->toDateString();

            $activePrograms = (clone $baseQuery)

                ->where('status', 'published')

                ->where(function ($builder) use ($today) {

                    $builder
                        ->whereNull('registration_start')
                        ->orWhereDate(
                            'registration_start',
                            '<=',
                            $today
                        );

                })

                ->where(function ($builder) use ($today) {

                    $builder
                        ->whereNull('registration_end')
                        ->orWhereDate(
                            'registration_end',
                            '>=',
                            $today
                        );

                })

                ->count();


            // PROGRAM NONAKTIF

            $inactivePrograms = max(
                0,
                $totalPrograms - $activePrograms
            );


            // KATEGORI YANG BELUM TERSEDIA

            $existingNames = (clone $baseQuery)
                ->pluck('name')
                ->toArray();

            $availableProgramNames = array_values(
                array_diff(
                    self::PROGRAM_NAMES,
                    $existingNames
                )
            );


            // QUERY DATA PROGRAM

            $query = clone $baseQuery;


            // PENCARIAN

            if ($request->filled('search')) {

                $search = trim(
                    $request->input('search')
                );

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
                in_array(
                    $request->status,
                    $allowedStatuses,
                    true
                )
            ) {

                $query->where(
                    'status',
                    $request->status
                );

            }


            // PAGINATION

            $programs = $query

                ->orderBy('id', 'asc')

                ->paginate($perPage)

                ->withQueryString();


            /*
            |--------------------------------------------------------------------------
            | KONVERSI TANGGAL
            |--------------------------------------------------------------------------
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

                        $program->{$column} =
                            !empty($program->{$column})

                                ? Carbon::parse(
                                    $program->{$column}
                                )

                                : null;

                    }


                    // STATUS AKTIF PADA WEBSITE

                    $program->is_open =
                        $this->isProgramOpen($program);


                    return $program;

                }

            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | TABEL BELUM TERSEDIA
            |--------------------------------------------------------------------------
            */

            $programs = new LengthAwarePaginator(

                [],

                0,

                $perPage,

                LengthAwarePaginator::resolveCurrentPage(),

                [

                    'path' =>
                        LengthAwarePaginator::resolveCurrentPath(),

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

                'activePrograms',

                'inactivePrograms',

                'programNames',

                'availableProgramNames',

                'tableExists'

            )

        );
    }


    /*
    |--------------------------------------------------------------------------
    | 2. VALIDASI PROGRAM MAGANG
    |--------------------------------------------------------------------------
    */

    private function validateProgram(
        Request $request,
        $id = null
    ): array
    {
        $uniqueName = Rule::unique(
            'internship_programs',
            'name'
        );

        if ($id !== null) {

            $uniqueName->ignore($id);

        }


        $registrationEndRules = [

            'nullable',

            'date_format:Y-m-d',

        ];


        if ($request->filled('registration_start')) {

            $registrationEndRules[] =
                'after_or_equal:registration_start';

        }


        $internshipEndRules = [

            'nullable',

            'date_format:Y-m-d',

        ];


        if ($request->filled('internship_start')) {

            $internshipEndRules[] =
                'after_or_equal:internship_start';

        }


        return $request->validate([

            'name' => [

                'required',

                'string',

                'max:150',

                Rule::in(self::PROGRAM_NAMES),

                $uniqueName,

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

                'date_format:Y-m-d',

            ],

            'registration_end' =>
                $registrationEndRules,

            'internship_start' => [

                'nullable',

                'date_format:Y-m-d',

            ],

            'internship_end' =>
                $internshipEndRules,

            'quota' => [

                'required',

                'integer',

                'min:0',

                'max:10000',

            ],

        ], [

            'name.required' =>
                'Nama program wajib diisi.',

            'name.in' =>
                'Program hanya tersedia untuk SMA/SMK dan Mahasiswa.',

            'name.unique' =>
                'Kategori program magang tersebut sudah tersedia.',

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


        // PROGRAM BARU DISIMPAN SEBAGAI DRAFT

        $validated['status'] = 'draft';

        $validated['created_by'] = Auth::id();

        $validated['created_at'] = now();

        $validated['updated_at'] = now();


        // SIMPAN DATA

        DB::table('internship_programs')
            ->insert($validated);


        return redirect()

            ->route('hrd.programs.internship.index')

            ->with(

                'success',

                'Program magang berhasil ditambahkan. Aktifkan program untuk membuka pendaftaran.'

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

            ->whereIn('name', self::PROGRAM_NAMES)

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

                'id' =>
                    $program->id,

                'name' =>
                    $program->name,

                'description' =>
                    $program->description,

                'requirements' =>
                    $program->requirements,

                'registration_start' =>
                    $program->registration_start,

                'registration_end' =>
                    $program->registration_end,

                'internship_start' =>
                    $program->internship_start,

                'internship_end' =>
                    $program->internship_end,

                'quota' =>
                    $program->quota,

                'status' =>
                    $program->status,

                'is_open' =>
                    $this->isProgramOpen($program),

                'created_at' =>
                    $program->created_at,

                'updated_at' =>
                    $program->updated_at,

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

            ->whereIn('name', self::PROGRAM_NAMES)

            ->where('id', $id)

            ->first();


        abort_if(

            !$program,

            404,

            'Program magang tidak ditemukan.'

        );


        // VALIDASI DATA PROGRAM

        $validated = $this->validateProgram(
            $request,
            $id
        );


        // KATEGORI PROGRAM TIDAK BOLEH DIGANTI

        if ($validated['name'] !== $program->name) {

            return back()->with(

                'error',

                'Kategori program magang tidak dapat diganti.'

            );

        }


        $validated['updated_at'] = now();


        // PERBARUI INFORMASI PROGRAM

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
    | 6. AKTIFKAN DAN NONAKTIFKAN PROGRAM MAGANG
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

        ], [

            'status.required' =>
                'Status program magang wajib dipilih.',

            'status.in' =>
                'Status program magang tidak valid.',

        ]);


        $program = DB::table('internship_programs')

            ->whereIn('name', self::PROGRAM_NAMES)

            ->where('id', $id)

            ->first();


        abort_if(

            !$program,

            404,

            'Program magang tidak ditemukan.'

        );


        $newStatus = $validated['status'];


        /*
        |--------------------------------------------------------------------------
        | VALIDASI AKTIVASI PROGRAM
        |--------------------------------------------------------------------------
        */

        if ($newStatus === 'published') {

            $today = Carbon::today();


            // PENDAFTARAN BELUM DIMULAI

            if (
                !empty($program->registration_start) &&
                Carbon::parse($program->registration_start)
                    ->startOfDay()
                    ->gt($today)
            ) {

                return back()->with(

                    'error',

                    'Pendaftaran belum memasuki tanggal mulai. Silakan sesuaikan periode pendaftaran terlebih dahulu.'

                );

            }


            // PENDAFTARAN SUDAH BERAKHIR

            if (
                !empty($program->registration_end) &&
                Carbon::parse($program->registration_end)
                    ->startOfDay()
                    ->lt($today)
            ) {

                return back()->with(

                    'error',

                    'Program tidak dapat diaktifkan karena periode pendaftaran telah berakhir.'

                );

            }


            // MENCEGAH PROGRAM AKTIF DUPLIKAT

            $duplicate = DB::table('internship_programs')

                ->where('name', $program->name)

                ->where('id', '!=', $id)

                ->exists();


            if ($duplicate) {

                return back()->with(

                    'error',

                    'Ditemukan kategori program yang sama. Periksa data program magang terlebih dahulu.'

                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI PENGARSIPAN PROGRAM LAMA
        |--------------------------------------------------------------------------
        */

        if (
            $newStatus === 'archived' &&
            $program->status !== 'closed'
        ) {

            return back()->with(

                'error',

                'Nonaktifkan program terlebih dahulu.'

            );

        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN STATUS PROGRAM
        |--------------------------------------------------------------------------
        */

        DB::table('internship_programs')

            ->where('id', $id)

            ->update([

                'status' => $newStatus,

                'updated_at' => now(),

            ]);


        // NOTIFIKASI

        $messages = [

            'draft' =>
                'Program berhasil disimpan sebagai Draft.',

            'published' =>
                'Program magang berhasil diaktifkan. Pendaftaran dibuka.',

            'closed' =>
                'Program magang berhasil dinonaktifkan. Pendaftaran ditutup.',

            'archived' =>
                'Program magang berhasil diarsipkan.',

        ];


        return redirect()

            ->route('hrd.programs.internship.index')

            ->with(

                'success',

                $messages[$newStatus]

            );
    }
}