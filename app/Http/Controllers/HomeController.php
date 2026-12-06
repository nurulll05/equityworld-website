<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use App\Models\JobApplication;
use App\Models\JobVacancy;

class HomeController extends Controller
{
    // =====================================================
    // 1. DATA POSISI STAFF UNTUK HALAMAN BERANDA
    // Tetap dipertahankan agar halaman utama tidak terganggu.
    // =====================================================

    public static function staffPositions(): array
    {
        return [
            [
                'name' => 'OB (Office Boy)',
                'description' => 'Mendukung kebersihan dan kerapian lingkungan kantor agar aktivitas operasional perusahaan berjalan dengan nyaman.',
                'qualifications' => [
                    'Pendidikan minimal SMA/SMK',
                    'Teliti dan bertanggung jawab',
                    'Disiplin dalam bekerja',
                ],
            ],
            [
                'name' => 'Resepsionis',
                'description' => 'Menyambut tamu, memberikan informasi awal, serta membantu kelancaran komunikasi dan pelayanan di lingkungan kantor.',
                'qualifications' => [
                    'Pendidikan minimal SMA/SMK',
                    'Memiliki kemampuan komunikasi yang baik',
                    'Berpenampilan rapi dan ramah',
                ],
            ],
            [
                'name' => 'Asisten WPB (Wakil Pialang Berjangka)',
                'description' => 'Mendukung kegiatan administrasi dan operasional yang berkaitan dengan aktivitas kerja WPB.',
                'qualifications' => [
                    'Pendidikan minimal SMA/SMK',
                    'Mampu mengoperasikan komputer',
                    'Teliti dan memiliki kemampuan administrasi',
                ],
            ],
            [
                'name' => 'Driver',
                'description' => 'Mendukung kebutuhan transportasi dan operasional perusahaan dengan mengutamakan keselamatan, ketepatan waktu, serta pelayanan profesional.',
                'qualifications' => [
                    'Memiliki SIM A aktif',
                    'Teliti dan bertanggung jawab',
                    'Memiliki pengalaman mengemudi',
                ],
            ],
            [
                'name' => 'Staff',
                'description' => 'Mendukung kegiatan operasional dan administrasi perusahaan serta menjalankan tanggung jawab sesuai kebutuhan divisi.',
                'qualifications' => [
                    'Pendidikan minimal SMA',
                    'Memiliki komunikasi yang baik',
                    'Berorientasi pada target',
                ],
            ],
        ];
    }


    // =====================================================
    // 2. MENGAMBIL LAMARAN AKTIF PENGGUNA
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
    // 3. HALAMAN BERANDA WEBSITE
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

        return view('pages.home', [
            'cmsContent' => $cmsContent,
            'staffPositions' => self::staffPositions(),
            'activeApplication' => $activeApplication,
        ]);
    }


    // =====================================================
    // 4. HALAMAN KARIER
    // Mengambil lowongan dari database job_vacancies.
    // =====================================================

    public function careers()
    {
        // Mengambil lamaran aktif pengguna.
        $activeApplication = $this->getActiveApplication();

        // Mengambil lowongan yang sudah dipublikasikan
        // dan belum melewati batas pendaftaran.
        $staffPositions = JobVacancy::query()
            ->where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', today());
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($vacancy) {

                // Mengubah kualifikasi menjadi array
                // agar sesuai dengan struktur Blade Karier.
                $qualifications = $vacancy->qualifications;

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
                            return trim((string) $item) !== '';
                        }
                    )
                );

                return [
                    'id' => $vacancy->id,

                    'name' => $vacancy->title,

                    'description' => $vacancy->description,

                    'qualifications' => $qualifications,

                    'branch' => $vacancy->branch,

                    'employment_type' => $vacancy->employment_type,

                    'deadline' => $vacancy->deadline
                        ? $vacancy->deadline->format('d M Y')
                        : null,
                ];
            });

        return view('pages.karier', compact(
            'activeApplication',
            'staffPositions'
        ));
    }
}