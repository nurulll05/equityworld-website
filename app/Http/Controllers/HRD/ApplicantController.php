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
    /**
     * HALAMAN DAFTAR PELAMAR
     * Data yang dikelola pada modul ini adalah Staff.
     */
    public function index(Request $request)
    {
        $query = JobApplication::with('user')
            ->where('job_type', 'staff');

        // PENCARIAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // FILTER CABANG
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        // URUTKAN DAN PAGINATION
        $applicants = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalApplicants = JobApplication::where('job_type', 'staff')
            ->count();

        $totalPending = JobApplication::where('job_type', 'staff')
            ->whereIn('status', ['submitted', 'pending'])
            ->count();

        $totalPassed = JobApplication::where('job_type', 'staff')
            ->whereIn('status', ['lolos', 'lulus', 'diterima'])
            ->count();

        return view('hrd.applicants.index', compact(
            'applicants',
            'totalApplicants',
            'totalPending',
            'totalPassed'
        ));
    }


    /**
     * FORM TAMBAH PELAMAR
     */
    public function create()
    {
        return redirect()
            ->route('hrd.dashboard', ['page' => 'applicants']);
    }


    /**
     * MENYIMPAN PELAMAR BARU
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'branch' => 'required|string|max:150',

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

            'position' => 'required|string|max:150',

            'availability' => 'nullable|string|max:100',

            'education' => 'nullable|string|max:100',

            'university' => 'nullable|string|max:150',

            'agreement' => 'nullable|boolean',

            'status' => [
                'required',
                'string',
                'max:50',
            ],

            'cv' => 'required|file|mimes:pdf|max:5120',

            'transcript' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'supporting_documents' => 'nullable|array|max:10',

            'supporting_documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',

        ], [

            'user_id.required' => 'Akun pelamar wajib dipilih.',

            'user_id.exists' => 'Akun pengguna tidak ditemukan.',

            'full_name.required' => 'Nama lengkap wajib diisi.',

            'email.required' => 'Email wajib diisi.',

            'email.email' => 'Format email tidak valid.',

            'branch.required' => 'Cabang wajib dipilih.',

            'position.required' => 'Posisi pekerjaan wajib diisi.',

            'cv.required' => 'CV wajib diunggah.',

            'transcript.required' => 'Transkrip wajib diunggah.',

            'photo.required' => 'Foto wajib diunggah.',

            'photo.image' => 'File foto harus berupa gambar.',

        ]);

        $storedFiles = [];

        try {

            DB::transaction(function () use (
                $request,
                $validated,
                &$storedFiles
            ) {

                // SIMPAN DOKUMEN
                $cvPath = $request->file('cv')
                    ->store('applications/cv', 'local');

                $transcriptPath = $request->file('transcript')
                    ->store('applications/transcripts', 'local');

                $photoPath = $request->file('photo')
                    ->store('applications/photos', 'local');

                $storedFiles = [
                    $cvPath,
                    $transcriptPath,
                    $photoPath,
                ];

                $ktpPath = null;

                if ($request->hasFile('ktp')) {
                    $ktpPath = $request->file('ktp')
                        ->store('applications/ktp', 'local');

                    $storedFiles[] = $ktpPath;
                }

                // DOKUMEN PENDUKUNG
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

                // SIMPAN DATA PELAMAR
                JobApplication::create([

                    'user_id' => $validated['user_id'],

                    'job_type' => 'staff',

                    'branch' => $validated['branch'],

                    'full_name' => $validated['full_name'],

                    'birth_place' => $validated['birth_place'] ?? null,

                    'birth_date' => $validated['birth_date'] ?? null,

                    'gender' => $validated['gender'] ?? null,

                    'phone' => $validated['phone'],

                    'email' => $validated['email'],

                    'domicile' => $validated['domicile'] ?? null,

                    'address' => $validated['address'] ?? null,

                    'position' => $validated['position'],

                    'availability' => $validated['availability'] ?? null,

                    'education' => $validated['education'] ?? null,

                    'university' => $validated['university'] ?? null,

                    'cv_path' => $cvPath,

                    'transcript_path' => $transcriptPath,

                    'photo_path' => $photoPath,

                    'ktp_path' => $ktpPath,

                    'supporting_documents' => $supportingDocuments,

                    'agreement' => $request->boolean('agreement'),

                    'status' => $validated['status'],

                ]);

            });

        } catch (\Throwable $e) {

            // HAPUS FILE JIKA PENYIMPANAN DATABASE GAGAL
            foreach ($storedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data pelamar.');
        }

        return redirect()
            ->route('hrd.dashboard', ['page' => 'applicants'])
            ->with('success', 'Data pelamar berhasil ditambahkan.');
    }


    /**
     * MELIHAT DETAIL PELAMAR
     */
    public function show($id)
    {
        $applicant = JobApplication::with('user')
            ->where('job_type', 'staff')
            ->findOrFail($id);

        return response()->json([

            'success' => true,

            'data' => [

                'id' => $applicant->id,

                'user_id' => $applicant->user_id,

                'full_name' => $applicant->full_name,

                'birth_place' => $applicant->birth_place,

                'birth_date' => $applicant->birth_date?->format('Y-m-d'),

                'gender' => $applicant->gender,

                'phone' => $applicant->phone,

                'email' => $applicant->email,

                'domicile' => $applicant->domicile,

                'address' => $applicant->address,

                'branch' => $applicant->branch,

                'position' => $applicant->position,

                'availability' => $applicant->availability,

                'education' => $applicant->education,

                'university' => $applicant->university,

                'status' => $applicant->status,

                'agreement' => $applicant->agreement,

                'cv_path' => $applicant->cv_path,

                'transcript_path' => $applicant->transcript_path,

                'photo_path' => $applicant->photo_path,

                'ktp_path' => $applicant->ktp_path,

                'supporting_documents' => $applicant->supporting_documents,

                'created_at' => $applicant->created_at?->format('d-m-Y H:i'),

            ],

        ]);
    }


    /**
     * FORM EDIT PELAMAR
     */
    public function edit($id)
    {
        return redirect()
            ->route('hrd.dashboard', ['page' => 'applicants'])
            ->with('edit_applicant_id', $id);
    }


    /**
     * MEMPERBARUI DATA PELAMAR
     */
    public function update(Request $request, $id)
    {
        $applicant = JobApplication::where('job_type', 'staff')
            ->findOrFail($id);

        $validated = $request->validate([

            'branch' => 'required|string|max:150',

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

            'position' => 'required|string|max:150',

            'availability' => 'nullable|string|max:100',

            'education' => 'nullable|string|max:100',

            'university' => 'nullable|string|max:150',

            'agreement' => 'nullable|boolean',

            'status' => 'required|string|max:50',

            'cv' => 'nullable|file|mimes:pdf|max:5120',

            'transcript' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'supporting_documents' => 'nullable|array|max:10',

            'supporting_documents.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120',

        ]);

        $newFiles = [];

        try {

            DB::transaction(function () use (
                $request,
                $validated,
                $applicant,
                &$newFiles
            ) {

                $data = [

                    'branch' => $validated['branch'],

                    'full_name' => $validated['full_name'],

                    'birth_place' => $validated['birth_place'] ?? null,

                    'birth_date' => $validated['birth_date'] ?? null,

                    'gender' => $validated['gender'] ?? null,

                    'phone' => $validated['phone'],

                    'email' => $validated['email'],

                    'domicile' => $validated['domicile'] ?? null,

                    'address' => $validated['address'] ?? null,

                    'position' => $validated['position'],

                    'availability' => $validated['availability'] ?? null,

                    'education' => $validated['education'] ?? null,

                    'university' => $validated['university'] ?? null,

                    'agreement' => $request->boolean('agreement'),

                    'status' => $validated['status'],

                ];

                // DOKUMEN YANG DIGANTI
                $documentFields = [
                    'cv' => 'cv_path',
                    'transcript' => 'transcript_path',
                    'photo' => 'photo_path',
                    'ktp' => 'ktp_path',
                ];

                foreach ($documentFields as $input => $column) {

                    if ($request->hasFile($input)) {

                        $folder = match ($input) {
                            'cv' => 'cv',
                            'transcript' => 'transcripts',
                            'photo' => 'photos',
                            'ktp' => 'ktp',
                        };

                        $path = $request->file($input)->store(
                            "applications/{$folder}",
                            'local'
                        );

                        $newFiles[] = $path;

                        $data[$column] = $path;
                    }
                }

                // DOKUMEN PENDUKUNG BARU DITAMBAHKAN
                $supportingDocuments = $applicant->supporting_documents ?? [];

                if ($request->hasFile('supporting_documents')) {

                    foreach ($request->file('supporting_documents') as $file) {

                        $path = $file->store(
                            'applications/supporting-documents',
                            'local'
                        );

                        $newFiles[] = $path;

                        $supportingDocuments[] = $path;
                    }
                }

                $data['supporting_documents'] = $supportingDocuments;

                $applicant->update($data);

            });

        } catch (\Throwable $e) {

            foreach ($newFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data pelamar.');
        }

        return redirect()
            ->route('hrd.dashboard', ['page' => 'applicants'])
            ->with('success', 'Data pelamar berhasil diperbarui.');
    }


    /**
     * MENGHAPUS DATA LAMARAN
     * Akun pengguna tidak ikut dihapus.
     */
    public function destroy($id)
    {
        $applicant = JobApplication::where('job_type', 'staff')
            ->findOrFail($id);

        $files = [
            $applicant->cv_path,
            $applicant->transcript_path,
            $applicant->photo_path,
            $applicant->ktp_path,
        ];

        foreach ($applicant->supporting_documents ?? [] as $path) {
            $files[] = $path;
        }

        DB::transaction(function () use ($applicant) {

            $applicant->delete();

        });

        foreach (array_filter($files) as $path) {

            // Hanya hapus file dalam direktori aplikasi.
            if (
                is_string($path) &&
                str_starts_with($path, 'applications/') &&
                !str_contains($path, '..')
            ) {
                Storage::disk('local')->delete($path);
            }

        }

        return redirect()
            ->route('hrd.dashboard', ['page' => 'applicants'])
            ->with('success', 'Data lamaran berhasil dihapus. Akun pengguna tetap tersimpan.');
    }


    /**
     * MELIHAT DOKUMEN PELAMAR
     */
    public function viewDocument($id, $document)
    {
        $applicant = JobApplication::where('job_type', 'staff')
            ->findOrFail($id);

        $documents = [

            'cv' => $applicant->cv_path,

            'transcript' => $applicant->transcript_path,

            'photo' => $applicant->photo_path,

            'ktp' => $applicant->ktp_path,

        ];

        // DOKUMEN PENDUKUNG
        if (preg_match('/^supporting-(\d+)$/', $document, $matches)) {

            $index = (int) $matches[1];

            $supporting = $applicant->supporting_documents ?? [];

            $path = $supporting[$index] ?? null;

        } else {

            if (!array_key_exists($document, $documents)) {
                abort(404, 'Jenis dokumen tidak ditemukan.');
            }

            $path = $documents[$document];
        }

        if (
            !$path ||
            !is_string($path) ||
            str_contains($path, '..') ||
            !Storage::disk('local')->exists($path)
        ) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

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
}