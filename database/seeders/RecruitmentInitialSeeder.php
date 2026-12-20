<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RecruitmentInitialSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. DATA AWAL LOWONGAN PEKERJAAN
        // ==========================================

        $vacancies = [

            [
                'title' => 'OB (Office Boy)',

                'description' => 'Mendukung kebersihan dan kerapian lingkungan kantor agar aktivitas operasional perusahaan berjalan dengan nyaman.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Teliti dan bertanggung jawab',
                    'Disiplin dalam bekerja',
                ]),
            ],

            [
                'title' => 'Resepsionis',

                'description' => 'Menyambut tamu, memberikan informasi awal, serta membantu kelancaran komunikasi dan pelayanan di lingkungan kantor.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Memiliki kemampuan komunikasi yang baik',
                    'Berpenampilan rapi dan ramah',
                ]),
            ],

            [
                'title' => 'Asisten WPB (Wakil Pialang Berjangka)',

                'description' => 'Mendukung kegiatan administrasi dan operasional yang berkaitan dengan aktivitas kerja WPB.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Mampu mengoperasikan komputer',
                    'Teliti dan memiliki kemampuan administrasi',
                ]),
            ],

            [
                'title' => 'Driver',

                'description' => 'Mendukung kebutuhan transportasi dan operasional perusahaan dengan mengutamakan keselamatan, ketepatan waktu, serta pelayanan profesional.',

                'qualifications' => implode("\n", [
                    'Memiliki SIM A aktif',
                    'Teliti dan bertanggung jawab',
                    'Memiliki pengalaman mengemudi',
                ]),
            ],

            [
                'title' => 'Staff',

                'description' => 'Mendukung kegiatan operasional dan administrasi perusahaan serta menjalankan tanggung jawab sesuai kebutuhan divisi.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA',
                    'Memiliki komunikasi yang baik',
                    'Berorientasi pada target',
                ]),
            ],

        ];

        // ==========================================
        // 2. DATA AWAL PROGRAM MAGANG
        // ==========================================

        $programs = [

            [
                'name' => 'Magang SMA/SMK',

                'description' => 'Kesempatan bagi siswa SMA/SMK untuk memperoleh pengalaman kerja secara langsung, mengenal lingkungan profesional, serta mengembangkan keterampilan dan kedisiplinan.',

                'requirements' => implode("\n", [
                    'Siswa aktif SMA/SMK atau sederajat',
                    'Memiliki kemauan belajar',
                    'Disiplin dan bertanggung jawab',
                ]),
            ],

            [
                'name' => 'Magang Mahasiswa',

                'description' => 'Program pengembangan mahasiswa untuk memperoleh pengalaman profesional, menerapkan ilmu perkuliahan, serta memahami proses kerja di lingkungan industri jasa keuangan.',

                'requirements' => implode("\n", [
                    'Mahasiswa aktif perguruan tinggi',
                    'Memiliki minat untuk belajar',
                    'Mampu bekerja sama dan bertanggung jawab',
                ]),
            ],

        ];

        // Kompatibilitas database lama.
        // Tidak ada fitur atau pilihan cabang.

        $hasLegacyBranch = Schema::hasColumn(
            'job_vacancies',
            'branch'
        );

        // ==========================================
        // 3. SIMPAN DATA AWAL KE DATABASE
        // ==========================================

        DB::transaction(function () use (
            $vacancies,
            $programs,
            $hasLegacyBranch
        ) {

            $now = now();

            // ======================================
            // SIMPAN LOWONGAN PEKERJAAN
            // ======================================

            foreach ($vacancies as $vacancy) {

                // Jangan menambah data yang sudah ada.
                // Status yang sudah diatur HRD tetap aman.

                if (
                    DB::table('job_vacancies')
                        ->where('title', $vacancy['title'])
                        ->exists()
                ) {

                    continue;

                }

                $data = array_merge($vacancy, [

                    'employment_type' => 'Full-time',

                    'deadline' => null,

                    'status' => 'published',

                    'published_at' => $now,

                    'created_by' => null,

                    'created_at' => $now,

                    'updated_at' => $now,

                ]);

                // Hanya untuk kolom database lama
                // apabila belum dihapus.

                if ($hasLegacyBranch) {

                    $data['branch'] = '';

                }

                DB::table('job_vacancies')
                    ->insert($data);

            }

            // ======================================
            // SIMPAN PROGRAM MAGANG
            // ======================================

            foreach ($programs as $program) {

                // Jangan menambah program yang sudah ada.
                // Pertahankan status yang diatur HRD.

                if (
                    DB::table('internship_programs')
                        ->where('name', $program['name'])
                        ->exists()
                ) {

                    continue;

                }

                DB::table('internship_programs')
                    ->insert(

                        array_merge($program, [

                            'registration_start' => null,

                            'registration_end' => null,

                            'internship_start' => null,

                            'internship_end' => null,

                            'quota' => 0,

                            'status' => 'published',

                            'created_by' => null,

                            'created_at' => $now,

                            'updated_at' => $now,

                        ])

                    );

            }

        });

        // ==========================================
        // 4. NOTIFIKASI BERHASIL
        // ==========================================

        $this->command->info(

            'Data awal rekrutmen berhasil diperiksa dan dilengkapi.'

        );

    }
}