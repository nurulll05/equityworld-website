<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\InternshipProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class JobApplicationController extends Controller
{
    // ==========================================
    // 1. CEK LOWONGAN DAN PROGRAM MAGANG AKTIF
    // ==========================================

    private function findOpenSelection(
        string $jobType,
        $selection,
        bool $lock = false
    ) {
        if (
            !is_string($selection) ||
            trim($selection) === ''
        ) {
            return null;
        }

        if ($jobType === 'staff') {

            $query = JobVacancy::query()
                ->where('title', $selection)
                ->where('status', 'published')
                ->where(function ($builder) {

                    $builder->whereNull('deadline')
                        ->orWhereDate(
                            'deadline',
                            '>=',
                            today()
                        );

                });

        } elseif ($jobType === 'internship') {

            if (
                !in_array(
                    $selection,
                    InternshipProgram::PROGRAM_NAMES,
                    true
                )
            ) {
                return null;
            }

            $query = InternshipProgram::query()
                ->openForRegistration()
                ->where('name', $selection);

        } else {

            return null;

        }

        if ($lock) {

            $query->lockForUpdate();

        }

        $record = $query
            ->orderBy('id')
            ->first();

        // Gunakan nama yang sama persis dengan
        // pilihan di halaman publik.

        if (!$record) {

            return null;

        }

        $recordName = $jobType === 'staff'
            ? $record->title
            : $record->name;

        return $recordName === $selection
            ? $record
            : null;
    }



    // ==========================================
    // 2. CEK LAMARAN AKTIF PELAMAR
    // ==========================================

    private function hasActiveApplication($userId): bool
    {
        return JobApplication::where(
            'user_id',
            $userId
        )
            ->whereNotIn('status', [
                'ditolak',
                'dibatalkan',
            ])
            ->exists();
    }



    // ==========================================
    // 3. REDIRECT JIKA MASIH ADA LAMARAN AKTIF
    // ==========================================

    private function activeApplicationRedirect()
    {
        return redirect()
            ->route('pelamar.dashboard', [
                'tab' => 'lamaran',
            ])
            ->with(
                'info',
                'Anda masih memiliki lamaran aktif. Pantau status lamaran Anda melalui dashboard.'
            );
    }



    // ==========================================
    // 4. PESAN PENDAFTARAN TIDAK TERSEDIA
    // ==========================================

    private function unavailableMessage(
        string $jobType
    ): string
    {
        return $jobType === 'staff'

            ? 'Lowongan yang Anda pilih tidak tersedia atau sudah ditutup. Silakan pilih lowongan yang masih aktif.'

            : 'Program magang yang Anda pilih tidak tersedia atau pendaftarannya sudah ditutup.';
    }



    // ==========================================
    // 5. HALAMAN INFORMASI PERSYARATAN
    // ==========================================

    public function requirements(Request $request)
    {
        $jenis = $request->query(
            'jenis',
            'staff'
        );

        // Pastikan jenis pendaftaran benar.

        if (
            !in_array(
                $jenis,
                ['staff', 'magang'],
                true
            )
        ) {

            return redirect()
                ->route('careers')
                ->with(
                    'error',
                    'Silakan pilih jenis pendaftaran yang tersedia.'
                );

        }


        // Tentukan jenis lamaran.

        $jobType = $jenis === 'staff'
            ? 'staff'
            : 'internship';


        // Ambil posisi atau kategori dari URL.

        $selection = $request->query(
            $jobType === 'staff'
                ? 'posisi'
                : 'kategori'
        );


        // Periksa ketersediaan dari database.

        $record = $this->findOpenSelection(
            $jobType,
            $selection
        );

        if (!$record) {

            return redirect()
                ->route('careers')
                ->with(
                    'error',
                    $this->unavailableMessage($jobType)
                );

        }


        // Cegah pendaftaran jika pelamar masih
        // memiliki lamaran aktif.

        if (
            auth()->check() &&
            auth()->user()->role === 'pelamar' &&
            $this->hasActiveApplication(auth()->id())
        ) {

            return $this->activeApplicationRedirect();

        }


        // Kirim data ke halaman persyaratan.

        return view('pages.persyaratan', [

            'jenis' => $jenis,

            'posisi' => $jobType === 'staff'
                ? $record->title
                : null,

            'kategoriMagang' => $jobType === 'internship'
                ? $record->name
                : null,

        ]);
    }



    // ==========================================
    // 6. HALAMAN FORMULIR STAFF
    // ==========================================

    public function staffForm(Request $request)
    {
        // Cek lamaran aktif.

        if ($this->hasActiveApplication(Auth::id())) {

            return $this->activeApplicationRedirect();

        }


        // Ambil lowongan yang dipilih pelamar.

        $vacancy = $this->findOpenSelection(
            'staff',
            $request->query(
                'posisi',
                $request->query('position')
            )
        );


        // Jika lowongan sudah tidak aktif,
        // kembalikan ke halaman Karier.

        if (!$vacancy) {

            return redirect()
                ->route('careers')
                ->with(
                    'error',
                    $this->unavailableMessage('staff')
                );

        }


        // Kirim posisi lowongan ke Blade.

        return view('pages.form-staff', [

            'selectedPosition' => $vacancy->title,

        ]);
    }



    // ==========================================
    // 7. HALAMAN FORMULIR MAGANG
    // ==========================================

    public function internshipForm(Request $request)
    {
        // Cek lamaran aktif.

        if ($this->hasActiveApplication(Auth::id())) {

            return $this->activeApplicationRedirect();

        }


        // Ambil program magang yang dipilih.

        $program = $this->findOpenSelection(
            'internship',
            $request->query('kategori')
        );


        // Jika program magang tidak aktif,
        // pelamar tidak dapat membuka formulir.

        if (!$program) {

            return redirect()
                ->route('careers')
                ->with(
                    'error',
                    $this->unavailableMessage('internship')
                );

        }


        // Kirim kategori program magang ke Blade.

        return view('pages.form-magang', [

            'selectedCategory' => $program->name,

        ]);
    }



    // ==========================================
    // 8. KOMPATIBILITAS METHOD CREATE LAMA
    // ==========================================

    public function create(Request $request)
    {
        $type = $request->query(
            'type',
            'internship'
        );

        if ($type === 'staff') {

            return $this->staffForm($request);

        }

        if ($type === 'internship') {

            return $this->internshipForm($request);

        }

        abort(404);
    }



    // ==========================================
    // 9. PROSES PENGIRIMAN LAMARAN
    // ==========================================

    public function store(Request $request)
    {
        $userId = Auth::id();



        // ==========================================
        // CEGAH PENGIRIMAN LAMARAN GANDA
        // ==========================================

        if ($this->hasActiveApplication($userId)) {

            return $this->activeApplicationRedirect();

        }



        // ==========================================
        // VALIDASI DATA UMUM
        // ==========================================

        $jobType = $request->input('job_type');

        $rules = [

            'job_type' =>
                'required|in:staff,internship',

            'nama' =>
                'required|string|max:255',

            'tempat_lahir' =>
                'required|string|max:100',

            'tanggal_lahir' =>
                'required|date|before_or_equal:today',

            'jenis_kelamin' =>
                'required|in:Laki-laki,Perempuan',

            'no_hp' => [

                'required',

                'string',

                'max:25',

                'regex:/^08[1-9][0-9]{7,10}$/'

            ],

            'email' =>
                'required|email|max:255',

            'alamat' =>
                'required|string|max:1000',

            'agreement' =>
                'accepted',

            'cv' =>
                'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            'pas_foto' =>
                'required|image|mimes:jpg,jpeg,png|max:5120',

            'dokumen_pendukung' =>
                'nullable|array',

            'dokumen_pendukung.*' =>
                'file|mimes:pdf,jpg,jpeg,png|max:5120',

        ];



        // ==========================================
        // VALIDASI KHUSUS MAGANG
        // ==========================================

        if ($jobType === 'internship') {

            $rules = array_merge($rules, [

                'kategori' => [

                    'required',

                    Rule::in(
                        InternshipProgram::PROGRAM_NAMES
                    ),

                ],

                'jenjang_pendidikan' => [

                    'required',

                    'string',

                    'max:100',

                    Rule::in(

                        $request->input('kategori')
                            === InternshipProgram::SMA_SMK

                            ? ['SMA', 'SMK']

                            : ['D3', 'D4', 'S1', 'S2', 'S3']

                    ),

                ],

                'institusi' =>
                    'required|string|max:150',

                'npm' =>
                    'nullable|string|max:50',

                'jurusan' =>
                    'required|string|max:100',

                'semester' =>
                    'required_if:kategori,Magang Mahasiswa|nullable|integer|min:1|max:8',

                'tanggal_mulai' =>
                    'required|date|after_or_equal:today',

                'tanggal_selesai' =>
                    'required|date|after_or_equal:tanggal_mulai',

                'identitas' =>
                    'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

                'surat_pengantar' =>
                    'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            ]);

        }



        // ==========================================
        // VALIDASI KHUSUS STAFF
        // ==========================================

        elseif ($jobType === 'staff') {

            $rules = array_merge($rules, [

                'domisili' =>
                    'required|string|max:100',

                'posisi' =>
                    'required|string|max:150',

                'education' =>
                    'required|string|max:100',

                'ktp' =>
                    'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

                'ijazah' =>
                    'required|file|mimes:pdf,jpg,jpeg,png|max:5120',

            ]);

        }



        // ==========================================
        // PROSES VALIDASI
        // ==========================================

        $validated = $request->validate($rules);



        // ==========================================
        // CEK ULANG KETERSEDIAAN PENDAFTARAN
        // ==========================================

        // Data readonly dan hidden pada formulir
        // tetap diperiksa melalui database.

        $selection = $jobType === 'staff'
            ? $validated['posisi']
            : $validated['kategori'];

        $record = $this->findOpenSelection(
            $jobType,
            $selection
        );

        if (!$record) {

            return redirect()
                ->route('careers')
                ->with(
                    'error',
                    $this->unavailableMessage($jobType)
                );

        }



        // ==========================================
        // MENENTUKAN DATA BERDASARKAN JENIS LAMARAN
        // ==========================================

        $category = null;

        $major = null;

        $npm = null;

        $semester = null;

        $internshipStart = null;

        $internshipEnd = null;



        // ==========================================
        // DATA MAGANG
        // ==========================================

        if ($jobType === 'internship') {

            $category = $record->name;


            // Kategori magang disimpan sebagai posisi.

            $position = $category;


            // Informasi periode magang.

            $availability =
                'Periode Magang: ' .
                $validated['tanggal_mulai'] .
                ' s.d. ' .
                $validated['tanggal_selesai'];


            // Informasi pendidikan.

            $education =
                $validated['jenjang_pendidikan'];

            $university =
                $validated['institusi'];

            $npm =
                $validated['npm'] ?? null;

            $major =
                $validated['jurusan'];


            // Semester hanya digunakan untuk mahasiswa.

            $semester = $category === InternshipProgram::MAHASISWA

                ? ($validated['semester'] ?? null)

                : null;


            // Periode pelaksanaan magang.

            $internshipStart =
                $validated['tanggal_mulai'];

            $internshipEnd =
                $validated['tanggal_selesai'];

        }



        // ==========================================
        // DATA STAFF
        // ==========================================

        else {

            $position =
                $record->title;

            $availability =
                null;

            $education =
                $validated['education'];

            $university =
                null;

        }



        // ==========================================
        // 10. PENYIMPANAN DOKUMEN
        // ==========================================

        $storedFiles = [];

        try {



            // HELPER PENYIMPANAN DOKUMEN

            $storeFile = function (
                $file,
                $directory
            ) use (&$storedFiles) {

                $path = $file->store(
                    $directory,
                    'local'
                );

                if (!$path) {

                    throw new \RuntimeException(
                        'Dokumen gagal disimpan.'
                    );

                }

                $storedFiles[] = $path;

                return $path;

            };



            // ==========================================
            // DOKUMEN UTAMA
            // ==========================================

            $cvPath = $storeFile(

                $request->file('cv'),

                'applications/cv'

            );

            $photoPath = $storeFile(

                $request->file('pas_foto'),

                'applications/photos'

            );



            // ==========================================
            // DOKUMEN KHUSUS STAFF DAN MAGANG
            // ==========================================

            $ktpPath = null;

            $transcriptPath = null;

            $identityPath = null;

            $coverLetterPath = null;



            // DOKUMEN STAFF

            if ($jobType === 'staff') {

                $ktpPath = $storeFile(

                    $request->file('ktp'),

                    'applications/ktp'

                );

                $transcriptPath = $storeFile(

                    $request->file('ijazah'),

                    'applications/transcripts'

                );

            }



            // DOKUMEN MAGANG

            else {

                $identityPath = $storeFile(

                    $request->file('identitas'),

                    'applications/identities'

                );

                $coverLetterPath = $storeFile(

                    $request->file('surat_pengantar'),

                    'applications/cover_letters'

                );

            }



            // ==========================================
            // DOKUMEN PENDUKUNG OPSIONAL
            // ==========================================

            $supportingDocuments = [];

            foreach (

                ($request->file('dokumen_pendukung') ?? [])

                as $file

            ) {

                $supportingDocuments[] = $storeFile(

                    $file,

                    'applications/supporting'

                );

            }



            // ==========================================
            // 11. SIMPAN DATA KE DATABASE
            // ==========================================

            $application = DB::transaction(
                function () use (

                    $userId,

                    $validated,

                    $jobType,

                    $selection,

                    $position,

                    $category,

                    $availability,

                    $education,

                    $university,

                    $npm,

                    $major,

                    $semester,

                    $internshipStart,

                    $internshipEnd,

                    $cvPath,

                    $photoPath,

                    $ktpPath,

                    $transcriptPath,

                    $identityPath,

                    $coverLetterPath,

                    $supportingDocuments

                ) {



                    // ==========================================
                    // KUNCI DATA AKUN
                    // ==========================================

                    // Mencegah dua permintaan bersamaan
                    // menghasilkan dua lamaran aktif.

                    DB::table('users')
                        ->where('id', $userId)
                        ->lockForUpdate()
                        ->first();



                    // CEK ULANG LAMARAN AKTIF

                    if (
                        $this->hasActiveApplication($userId)
                    ) {

                        throw ValidationException::withMessages([

                            'application' =>
                                'Anda sudah memiliki lamaran aktif.',

                        ]);

                    }



                    // ==========================================
                    // CEK ULANG STATUS LOWONGAN ATAU PROGRAM
                    // ==========================================

                    // Apabila HRD menutup pendaftaran
                    // ketika pelamar mengisi formulir,
                    // proses penyimpanan dibatalkan.

                    if (
                        !$this->findOpenSelection(
                            $jobType,
                            $selection,
                            true
                        )
                    ) {

                        throw ValidationException::withMessages([

                            'selection' =>
                                $this->unavailableMessage($jobType),

                        ]);

                    }



                    // ==========================================
                    // MEMBUAT DATA LAMARAN BARU
                    // ==========================================

                    $application = new JobApplication();



                    // RELASI AKUN PELAMAR

                    $application->user_id =
                        $userId;



                    // INFORMASI LAMARAN

                    $application->job_type =
                        $jobType;


                    // Kompatibilitas database lama.
                    // Tidak ada fitur atau pilihan cabang.

                    if (
                        Schema::hasColumn(
                            'job_applications',
                            'branch'
                        )
                    ) {

                        $application->branch = '';

                    }


                    $application->position =
                        $position;

                    $application->internship_category =
                        $category;

                    $application->availability =
                        $availability;



                    // ==========================================
                    // DATA PRIBADI
                    // ==========================================

                    $application->full_name =
                        $validated['nama'];

                    $application->birth_place =
                        $validated['tempat_lahir'];

                    $application->birth_date =
                        $validated['tanggal_lahir'];

                    $application->gender =
                        $validated['jenis_kelamin'];

                    $application->phone =
                        $validated['no_hp'];

                    $application->email =
                        $validated['email'];

                    $application->domicile =
                        $jobType === 'staff'
                            ? $validated['domisili']
                            : null;

                    $application->address =
                        $validated['alamat'];



                    // ==========================================
                    // DATA PENDIDIKAN
                    // ==========================================

                    $application->education =
                        $education;

                    $application->university =
                        $university;

                    $application->npm =
                        $npm;

                    $application->major =
                        $major;

                    $application->semester =
                        $semester;



                    // ==========================================
                    // PERIODE MAGANG
                    // ==========================================

                    $application->internship_start_date =
                        $internshipStart;

                    $application->internship_end_date =
                        $internshipEnd;



                    // ==========================================
                    // DOKUMEN LAMARAN
                    // ==========================================

                    $application->cv_path =
                        $cvPath;

                    $application->ktp_path =
                        $ktpPath;

                    $application->transcript_path =
                        $transcriptPath;

                    $application->photo_path =
                        $photoPath;

                    $application->identity_path =
                        $identityPath;

                    $application->cover_letter_path =
                        $coverLetterPath;

                    $application->supporting_documents =
                        $supportingDocuments;



                    // ==========================================
                    // PERSETUJUAN DAN STATUS LAMARAN
                    // ==========================================

                    $application->agreement =
                        true;

                    $application->status =
                        'submitted';



                    // SIMPAN KE DATABASE

                    $application->save();

                    return $application;

                }
            );



            // ==========================================
            // 12. LAMARAN BERHASIL DIKIRIM
            // ==========================================

            return redirect()

                ->route('pelamar.dashboard', [
                    'tab' => 'lamaran',
                ])

                ->with(
                    'success',
                    'Lamaran berhasil dikirim dan tersimpan. Silakan pantau status lamaran Anda.'
                );



        } catch (ValidationException $exception) {



            // ==========================================
            // 13. PENANGANAN VALIDASI TRANSAKSI
            // ==========================================

            Storage::disk('local')
                ->delete($storedFiles);


            // Jika pelamar sudah memiliki lamaran aktif.

            if (
                isset($exception->errors()['application'])
            ) {

                return $this->activeApplicationRedirect();

            }


            // Jika lowongan atau program sudah ditutup.

            return redirect()

                ->route('careers')

                ->with(
                    'error',
                    $this->unavailableMessage($jobType)
                );



        } catch (Throwable $exception) {



            // ==========================================
            // 14. PENANGANAN ERROR PENYIMPANAN
            // ==========================================

            // Hapus dokumen apabila penyimpanan gagal.

            Storage::disk('local')
                ->delete($storedFiles);


            // Simpan informasi error pada log Laravel.

            report($exception);


            // Kembalikan pelamar ke formulir.

            return back()

                ->withInput()

                ->with(
                    'error',
                    'Lamaran belum berhasil disimpan. Silakan periksa kembali data dan dokumen Anda.'
                );

        }

    }

}