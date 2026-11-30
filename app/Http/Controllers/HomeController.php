<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    // Data posisi Staff untuk halaman Beranda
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

    public function index()
    {
        // Membaca konten CMS yang disimpan Admin
        $cmsPath = storage_path('app/cms/website.json');

        $cmsContent = File::exists($cmsPath)
            ? json_decode(File::get($cmsPath), true) ?? []
            : [];

        // Mengecek lamaran aktif milik user yang sedang login
        $activeApplication = null;

        if (auth()->check() && auth()->user()->role === 'pelamar') {
            $activeApplication = \App\Models\JobApplication::where('user_id', auth()->id())
                ->whereNotIn('status', ['ditolak', 'dibatalkan'])
                ->latest()
                ->first();
        }

        return view('pages.home', [
            'cmsContent' => $cmsContent,
            'staffPositions' => self::staffPositions(),
            'activeApplication' => $activeApplication,
        ]);
    }
}
