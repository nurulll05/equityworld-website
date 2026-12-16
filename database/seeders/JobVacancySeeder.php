<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobVacancySeeder extends Seeder
{
    public function run(): void
    {
        $vacancies = [

            // 1. OB (OFFICE BOY)

            [
                'title' => 'OB (Office Boy)',

                'description' =>
                    'Mendukung kebersihan dan kerapian lingkungan kantor agar aktivitas operasional perusahaan berjalan dengan nyaman.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Teliti dan bertanggung jawab',
                    'Disiplin dalam bekerja',
                ]),

                'employment_type' => 'Full-time',
            ],


            // 2. RESEPSIONIS

            [
                'title' => 'Resepsionis',

                'description' =>
                    'Menyambut tamu, memberikan informasi awal, serta membantu kelancaran komunikasi dan pelayanan di lingkungan kantor.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Memiliki kemampuan komunikasi yang baik',
                    'Berpenampilan rapi dan ramah',
                ]),

                'employment_type' => 'Full-time',
            ],


            // 3. ASISTEN WPB

            [
                'title' => 'Asisten WPB (Wakil Pialang Berjangka)',

                'description' =>
                    'Mendukung kegiatan administrasi dan operasional yang berkaitan dengan aktivitas kerja WPB.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA/SMK',
                    'Mampu mengoperasikan komputer',
                    'Teliti dan memiliki kemampuan administrasi',
                ]),

                'employment_type' => 'Full-time',
            ],


            // 4. DRIVER

            [
                'title' => 'Driver',

                'description' =>
                    'Mendukung kebutuhan transportasi dan operasional perusahaan dengan mengutamakan keselamatan, ketepatan waktu, serta pelayanan profesional.',

                'qualifications' => implode("\n", [
                    'Memiliki SIM A aktif',
                    'Teliti dan bertanggung jawab',
                    'Memiliki pengalaman mengemudi',
                ]),

                'employment_type' => 'Full-time',
            ],


            // 5. STAFF

            [
                'title' => 'Staff',

                'description' =>
                    'Mendukung kegiatan operasional dan administrasi perusahaan serta menjalankan tanggung jawab sesuai kebutuhan divisi.',

                'qualifications' => implode("\n", [
                    'Pendidikan minimal SMA',
                    'Memiliki komunikasi yang baik',
                    'Berorientasi pada target',
                ]),

                'employment_type' => 'Full-time',
            ],

        ];


        // SIMPAN LOWONGAN KE DATABASE

        foreach ($vacancies as $vacancy) {

            $exists = DB::table('job_vacancies')
                ->where('title', $vacancy['title'])
                ->exists();

            if (!$exists) {

                DB::table('job_vacancies')->insert([

                    'title' => $vacancy['title'],

                    'description' =>
                        $vacancy['description'],

                    'qualifications' =>
                        $vacancy['qualifications'],

                    'employment_type' =>
                        $vacancy['employment_type'],

                    'deadline' => null,

                    'status' => 'published',

                    'published_at' => now(),

                    'created_by' => null,

                    'created_at' => now(),

                    'updated_at' => now(),

                ]);

            }

        }
    }
}