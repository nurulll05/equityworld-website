<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApplicantController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. HALAMAN DAFTAR PELAMAR STAFF
    |--------------------------------------------------------------------------
    */

    public function indexStaff(Request $request)
    {
        return $this->applicantIndex($request, 'staff');
    }


    /*
    |--------------------------------------------------------------------------
    | 2. HALAMAN DAFTAR PENDAFTAR MAGANG
    |--------------------------------------------------------------------------
    */

    public function indexInternship(Request $request)
    {
        return $this->applicantIndex($request, 'internship');
    }


    /*
    |--------------------------------------------------------------------------
    | 3. PROSES PENCARIAN, FILTER, DAN PAGINATION
    |--------------------------------------------------------------------------
    */

    private function applicantIndex(Request $request, string $jobType)
    {
        $view = $jobType === 'internship'
            ? 'hrd.applicants.internship.index'
            : 'hrd.applicants.staff.index';


        $baseQuery = JobApplication::query()
            ->where('job_type', $jobType);


        // PENCARIAN

        $query = (clone $baseQuery)->with('user');

        if ($request->filled('search')) {

            $search = trim($request->input('search'));

            $query->where(function ($builder) use ($search) {

                $builder->where(
                    'full_name',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'email',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'phone',
                    'like',
                    "%{$search}%"
                )
                ->orWhere(
                    'position',
                    'like',
                    "%{$search}%"
                );

            });

        }


        // FILTER STATUS

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->input('status')
            );

        }


        // FILTER CABANG PENDAFTARAN
        // Tetap dipertahankan untuk data lamaran.

        if ($request->filled('branch')) {

            $query->where(
                'branch',
                'like',
                '%' . trim($request->input('branch')) . '%'
            );

        }


        // DATA PELAMAR

        $applicants = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        // STATUS PENDAFTARAN

        $pendingStatuses = [
            'submitted',
            'pending',
            'menunggu',
            'baru',
            'belum_ditinjau',
        ];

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

        $processStatuses = [
            'diproses',
            'proses',
            'review',
            'screening',
            'administrasi',
            'tes',
            'interview',
            'wawancara',
        ];


        // STATISTIK

        $totalApplicants = (clone $baseQuery)->count();

        $totalPending = (clone $baseQuery)
            ->whereIn('status', $pendingStatuses)
            ->count();

        $totalPassed = (clone $baseQuery)
            ->whereIn('status', $passedStatuses)
            ->count();

        $totalRejected = (clone $baseQuery)
            ->whereIn('status', $rejectedStatuses)
            ->count();

        $totalInProcess = (clone $baseQuery)
            ->whereIn('status', $processStatuses)
            ->count();


        return view($view, [

            'applicants' => $applicants,

            'totalApplicants' => $totalApplicants,

            'totalPending' => $totalPending,

            'totalPassed' => $totalPassed,

            'totalRejected' => $totalRejected,

            'totalInProcess' => $totalInProcess,

            'jobType' => $jobType,

            'pageTitle' => $jobType === 'internship'
                ? 'Pendaftar Magang'
                : 'Pelamar Kerja',

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 4. FORM TAMBAH PELAMAR
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $jobType = $request->query('type', 'staff');

        $jobType = in_array(
            $jobType,
            ['staff', 'internship'],
            true
        ) ? $jobType : 'staff';


        return redirect()
            ->route($this->listingRoute($jobType));
    }


    /*
    |--------------------------------------------------------------------------
    | 5. ATURAN VALIDASI PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function applicantRules(bool $isUpdate = false): array
    {
        $documentRule = $isUpdate
            ? 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
            : 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';


        return [

            'user_id' => $isUpdate
                ? 'sometimes|integer|exists:users,id'
                : 'required|integer|exists:users,id',

            'job_type' => $isUpdate
                ? 'sometimes|in:staff,internship'
                : 'required|in:staff,internship',

            'branch' => 'required|string|max:150',

            // DATA PRIBADI

            'full_name' => 'required|string|max:255',

            'birth_place' => 'nullable|string|max:100',

            'birth_date' => 'nullable|date|before_or_equal:today',

            'gender' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'phone' => 'required|string|max:25',

            'email' => 'required|email|max:255',

            'domicile' => 'nullable|string|max:100',

            'address' => 'nullable|string',

            // INFORMASI LAMARAN

            'position' => 'required|string|max:150',

            'availability' => 'nullable|string|max:100',

            // PENDIDIKAN

            'education' => 'nullable|string|max:100',

            'university' => 'nullable|string|max:150',

            // INFORMASI MAGANG

            'internship_category' => 'nullable|string|max:50',

            'major' => 'nullable|string|max:150',

            'semester' => 'nullable|integer|min:1|max:14',

            'internship_start_date' => 'nullable|date',

            'internship_end_date' => [
                'nullable',
                'date',
                'after_or_equal:internship_start_date',
            ],

            // PERSETUJUAN

            'agreement' => 'nullable|boolean',

            // STATUS

            'status' => 'nullable|string|max:50',

            // DOKUMEN

            'cv' => $documentRule,

            // Transkrip boleh kosong karena kolom database
            // sudah memiliki dukungan nullable.

            'transcript' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'photo' => $isUpdate
                ? 'nullable|image|mimes:jpg,jpeg,png|max:2048'
                : 'required_if:job_type,staff|image|mimes:jpg,jpeg,png|max:2048',

            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'identity' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'cover_letter' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'supporting_documents' => 'nullable|array|max:10',

            'supporting_documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 6. DAFTAR DOKUMEN
    |--------------------------------------------------------------------------
    */

    private function documentInputs(): array
    {
        return [

            'cv' => [
                'column' => 'cv_path',
                'directory' => 'applications/cv',
            ],

            'transcript' => [
                'column' => 'transcript_path',
                'directory' => 'applications/transcripts',
            ],

            'photo' => [
                'column' => 'photo_path',
                'directory' => 'applications/photos',
            ],

            'ktp' => [
                'column' => 'ktp_path',
                'directory' => 'applications/ktp',
            ],

            'identity' => [
                'column' => 'identity_path',
                'directory' => 'applications/identity',
            ],

            'cover_letter' => [
                'column' => 'cover_letter_path',
                'directory' => 'applications/cover-letters',
            ],

        ];
    }


    /*
    |--------------------------------------------------------------------------
    | 7. TAMBAH PELAMAR BARU
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        // DEFAULT STAFF UNTUK FORM LAMA YANG BELUM MEMILIKI job_type.

        $request->merge([

            'job_type' => $request->input('job_type', 'staff'),

        ]);


        $validated = $request->validate(
            $this->applicantRules(false)
        );


        $jobType = $validated['job_type'];

        $storedFiles = [];


        try {

            $data = $validated;


            // HAPUS INPUT FILE DARI DATA MASS ASSIGNMENT.

            foreach (array_keys($this->documentInputs()) as $input) {
                unset($data[$input]);
            }

            unset($data['supporting_documents']);


            // PERSIAPAN DATA

            $data['agreement'] = $request->boolean('agreement');

            $data['status'] = $validated['status'] ?? 'submitted';

            $data['supporting_documents'] = [];


            // SIMPAN DOKUMEN UTAMA

            foreach ($this->documentInputs() as $input => $definition) {

                if ($request->hasFile($input)) {

                    $path = $request->file($input)->store(
                        $definition['directory'],
                        'local'
                    );

                    $storedFiles[] = $path;

                    $data[$definition['column']] = $path;

                }

            }


            // SIMPAN DOKUMEN PENDUKUNG

            $supportingDocuments = [];

            if ($request->hasFile('supporting_documents')) {

                foreach ($request->file('supporting_documents') as $file) {

                    $path = $file->store(
                        'applications/supporting-documents',
                        'local'
                    );

                    $supportingDocuments[] = $path;

                    $storedFiles[] = $path;

                }

            }


            $data['supporting_documents'] = $supportingDocuments;


            // SIMPAN DATABASE

            DB::transaction(function () use ($data) {

                JobApplication::create($data);

            });


        } catch (\Throwable $e) {

            $this->deleteStoredFiles($storedFiles);

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan data pendaftaran. Periksa kembali struktur database dan dokumen.'
                );

        }


        return redirect()
            ->route($this->listingRoute($jobType))
            ->with(
                'success',
                'Data pendaftaran berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 8. DETAIL PELAMAR DAN PENDAFTAR MAGANG
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $applicant = JobApplication::with('user')
            ->findOrFail($id);


        return response()->json([

            'success' => true,

            'data' => [

                'id' => $applicant->id,

                'user_id' => $applicant->user_id,

                'job_type' => $applicant->job_type,

                'branch' => $applicant->branch,

                // DATA PRIBADI

                'full_name' => $applicant->full_name,

                'birth_place' => $applicant->birth_place,

                'birth_date' => $applicant->birth_date?->format('Y-m-d'),

                'gender' => $applicant->gender,

                'phone' => $applicant->phone,

                'email' => $applicant->email,

                'domicile' => $applicant->domicile,

                'address' => $applicant->address,

                // LAMARAN

                'position' => $applicant->position,

                'availability' => $applicant->availability,

                // PENDIDIKAN

                'education' => $applicant->education,

                'university' => $applicant->university,

                // MAGANG

                'internship_category' => $applicant->internship_category,

                'major' => $applicant->major,

                'semester' => $applicant->semester,

                'internship_start_date' =>
                    $applicant->internship_start_date?->format('Y-m-d'),

                'internship_end_date' =>
                    $applicant->internship_end_date?->format('Y-m-d'),

                // STATUS

                'status' => $applicant->status,

                'agreement' => $applicant->agreement,

                // DOKUMEN

                'cv_path' => $applicant->cv_path,

                'transcript_path' => $applicant->transcript_path,

                'photo_path' => $applicant->photo_path,

                'ktp_path' => $applicant->ktp_path,

                'identity_path' => $applicant->identity_path,

                'cover_letter_path' => $applicant->cover_letter_path,

                'supporting_documents' =>
                    $applicant->supporting_documents ?? [],

                'created_at' =>
                    $applicant->created_at?->format('d-m-Y H:i'),

            ],

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | 9. FORM EDIT PELAMAR
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $applicant = JobApplication::findOrFail($id);

        return redirect()
            ->route($this->listingRoute($applicant->job_type))
            ->with('edit_applicant_id', $id);
    }


    /*
    |--------------------------------------------------------------------------
    | 10. MEMPERBARUI DATA PELAMAR
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $applicant = JobApplication::findOrFail($id);


        $validated = $request->validate(
            $this->applicantRules(true)
        );


        $newFiles = [];

        $oldFiles = [];


        try {

            $data = $validated;


            // HAPUS INPUT FILE DARI MASS ASSIGNMENT.

            foreach (array_keys($this->documentInputs()) as $input) {
                unset($data[$input]);
            }

            unset($data['supporting_documents']);

            unset($data['job_type']);

            unset($data['user_id']);


            $data['agreement'] = $request->boolean('agreement');


            // GANTI DOKUMEN UTAMA JIKA DIUNGGAH ULANG.

            foreach ($this->documentInputs() as $input => $definition) {

                if ($request->hasFile($input)) {

                    $column = $definition['column'];

                    $oldPath = $applicant->{$column};

                    if ($oldPath) {
                        $oldFiles[] = $oldPath;
                    }


                    $path = $request->file($input)->store(
                        $definition['directory'],
                        'local'
                    );

                    $newFiles[] = $path;

                    $data[$column] = $path;

                }

            }


            // PERTAHANKAN DOKUMEN PENDUKUNG LAMA.

            $supportingDocuments =
                $applicant->supporting_documents ?? [];


            // TAMBAHKAN DOKUMEN PENDUKUNG BARU.

            if ($request->hasFile('supporting_documents')) {

                foreach ($request->file('supporting_documents') as $file) {

                    $path = $file->store(
                        'applications/supporting-documents',
                        'local'
                    );

                    $supportingDocuments[] = $path;

                    $newFiles[] = $path;

                }

            }


            $data['supporting_documents'] = $supportingDocuments;


            // UPDATE DATABASE.

            DB::transaction(function () use ($applicant, $data) {

                $applicant->update($data);

            });


            // HAPUS DOKUMEN LAMA SETELAH UPDATE BERHASIL.

            $this->deleteStoredFiles($oldFiles);


        } catch (\Throwable $e) {

            // FILE BARU DIHAPUS JIKA UPDATE GAGAL.

            $this->deleteStoredFiles($newFiles);

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui data pendaftaran.'
                );

        }


        return redirect()
            ->route($this->listingRoute($applicant->job_type))
            ->with(
                'success',
                'Data pendaftaran berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 11. MENGHAPUS DATA PENDAFTARAN
    |--------------------------------------------------------------------------
    |
    | Akun User tidak ikut dihapus.
    |
    */

    public function destroy($id)
    {
        $applicant = JobApplication::findOrFail($id);


        $files = [

            $applicant->cv_path,

            $applicant->transcript_path,

            $applicant->photo_path,

            $applicant->ktp_path,

            $applicant->identity_path,

            $applicant->cover_letter_path,

        ];


        foreach ($applicant->supporting_documents ?? [] as $path) {

            $files[] = $path;

        }


        $jobType = $applicant->job_type;


        DB::transaction(function () use ($applicant) {

            $applicant->delete();

        });


        // HAPUS DOKUMEN SETELAH DATA DATABASE TERHAPUS.

        $this->deleteStoredFiles($files);


        return redirect()
            ->route($this->listingRoute($jobType))
            ->with(
                'success',
                'Data pendaftaran berhasil dihapus. Akun pengguna tetap tersimpan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | 12. MELIHAT DOKUMEN PELAMAR
    |--------------------------------------------------------------------------
    */

    public function viewDocument($id, $document)
    {
        $applicant = JobApplication::findOrFail($id);


        $documents = [

            'cv' => $applicant->cv_path,

            'transcript' => $applicant->transcript_path,

            'photo' => $applicant->photo_path,

            'ktp' => $applicant->ktp_path,

            'identity' => $applicant->identity_path,

            'cover-letter' => $applicant->cover_letter_path,

        ];


        // DOKUMEN PENDUKUNG.

        if (
            preg_match(
                '/^supporting-(\d+)$/',
                $document,
                $matches
            )
        ) {

            $index = (int) $matches[1];

            $supportingDocuments =
                $applicant->supporting_documents ?? [];

            $path = $supportingDocuments[$index] ?? null;

        } else {

            if (!array_key_exists($document, $documents)) {

                abort(404, 'Jenis dokumen tidak ditemukan.');

            }

            $path = $documents[$document];

        }


        // VALIDASI PATH.

        if (

            !$path ||

            !is_string($path) ||

            !str_starts_with($path, 'applications/') ||

            str_contains($path, '..') ||

            !Storage::disk('local')->exists($path)

        ) {

            abort(404, 'Dokumen tidak ditemukan.');

        }


        // VALIDASI MIME TYPE.

        $mimeType = Storage::disk('local')->mimeType($path);


        $allowedMimeTypes = [

            'application/pdf',

            'image/jpeg',

            'image/png',

        ];


        if (!in_array($mimeType, $allowedMimeTypes, true)) {

            abort(404, 'Format dokumen tidak didukung.');

        }


        return response()->file(

            Storage::disk('local')->path($path),

            [

                'Content-Type' => $mimeType,

                'Content-Disposition' => 'inline',

                'X-Content-Type-Options' => 'nosniff',

            ]

        );
    }


    /*
    |--------------------------------------------------------------------------
    | 13. ROUTE HALAMAN BERDASARKAN JENIS PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function listingRoute(string $jobType): string
    {
        return $jobType === 'internship'
            ? 'hrd.applicants.internship.index'
            : 'hrd.applicants.staff.index';
    }


    /*
    |--------------------------------------------------------------------------
    | 14. PENGHAPUSAN FILE DOKUMEN DENGAN AMAN
    |--------------------------------------------------------------------------
    */

    private function deleteStoredFiles(array $files): void
    {
        foreach (array_filter($files) as $path) {

            if (

                is_string($path) &&

                str_starts_with($path, 'applications/') &&

                !str_contains($path, '..')

            ) {

                Storage::disk('local')->delete($path);

            }

        }
    }

}