<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\InternshipProgram;

class HomeController extends Controller
{
    // =====================================================
    // 1. DATA POSISI STAFF UNTUK HALAMAN BERANDA
    // Mengambil lowongan aktif dari database.
    // =====================================================

    public static function staffPositions(): array
    {
        return JobVacancy::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', today());
            })
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($vacancy) {

                // Mengubah kualifikasi menjadi array.
                $qualifications = $vacancy->getRawOriginal(
                    'qualifications'
                );

                if (is_string($qualifications)) {

                    $decoded = json_decode(
                        $qualifications,
                        true
                    );

                    if (is_array($decoded)) {

                        $qualifications = $decoded;

                    } else {

                        $qualifications = preg_split(
                            '/\r\n|\r|\n/',
                            trim($qualifications)
                        );

                    }
                }

                if (!is_array($qualifications)) {
                    $qualifications = [];
                }

                $qualifications = array_values(
                    array_filter(
                        $qualifications,
                        function ($item) {
                            return is_string($item)
                                && trim($item) !== '';
                        }
                    )
                );

                return [

                    'id' => $vacancy->id,

                    'name' => $vacancy->title,

                    'description' => $vacancy->description,

                    'qualifications' => $qualifications,

                    'employment_type' =>
                        $vacancy->employment_type,

                    'deadline' => $vacancy->deadline
                        ? Carbon::parse(
                            $vacancy->deadline
                        )->format('d M Y')
                        : null,

                ];
            })
            ->values()
            ->toArray();
    }


    // =====================================================
    // 2. MENGAMBIL STATUS PROGRAM MAGANG
    // Sinkronisasi pengaturan ON/OFF dari HRD.
    // =====================================================

    public static function internshipStatuses(): array
    {
        // Status awal kedua program adalah OFF.

        $statuses = [

            InternshipProgram::SMA_SMK => false,

            InternshipProgram::MAHASISWA => false,

        ];


        // Mengambil program yang berstatus published
        // dan berada dalam periode pendaftaran.

        $activePrograms = InternshipProgram::query()
            ->openForRegistration()
            ->pluck('name');


        // Mengubah status program yang aktif menjadi ON.

        foreach ($activePrograms as $programName) {

            if (array_key_exists($programName, $statuses)) {

                $statuses[$programName] = true;

            }

        }


        return $statuses;
    }


    // =====================================================
    // 3. MENGAMBIL LAMARAN AKTIF PENGGUNA
    // Digunakan pada halaman Beranda dan Karier.
    // =====================================================

    private function getActiveApplication(): ?JobApplication
    {
        if (
            auth()->check() &&
            auth()->user()->role === 'pelamar'
        ) {

            return JobApplication::where(
                'user_id',
                auth()->id()
            )
                ->whereNotIn('status', [
                    'ditolak',
                    'dibatalkan',
                ])
                ->latest()
                ->first();
        }

        return null;
    }


    // =====================================================
    // 4. HALAMAN BERANDA WEBSITE
    // =====================================================

    public function index()
    {
        // Membaca konten CMS yang disimpan Admin.

        $cmsPath = storage_path('app/cms/website.json');

        $cmsContent = File::exists($cmsPath)
            ? json_decode(File::get($cmsPath), true) ?? []
            : [];


        // Mengambil lamaran aktif pengguna.

        $activeApplication = $this->getActiveApplication();


        // Mengambil status pendaftaran program magang.

        $internshipOpen = self::internshipStatuses();


        // Mengirim data menuju halaman Beranda.

        return view('pages.home', [

            'cmsContent' => $cmsContent,

            'staffPositions' => self::staffPositions(),

            'activeApplication' => $activeApplication,

            'internshipOpen' => $internshipOpen,

        ]);
    }


    // =====================================================
    // 5. HALAMAN KARIER
    // Mengambil lowongan dan status program magang
    // dari database.
    // =====================================================

    public function careers()
    {
        // Mengambil lamaran aktif pengguna.

        $activeApplication = $this->getActiveApplication();


        // Menggunakan sumber data yang sama dengan Beranda.
        // Hanya menampilkan lowongan aktif dan belum kedaluwarsa.

        $staffPositions = collect(
            self::staffPositions()
        );


        // Mengambil status pendaftaran program magang.

        $internshipOpen = self::internshipStatuses();


        // Mengirim data menuju halaman Karier.

        return view('pages.karier', compact(

            'activeApplication',

            'staffPositions',

            'internshipOpen'

        ));
    }
}