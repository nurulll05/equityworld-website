<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hanya menambahkan kolom yang menjadi tanggung jawab
        // migration ini.

        if (!Schema::hasColumn('job_applications', 'internship_category')) {

            Schema::table('job_applications', function (Blueprint $table) {

                $table->string('internship_category', 50)->nullable();

            });

        }

        // Kolom major, semester, internship_start_date,
        // dan internship_end_date sudah dibuat oleh
        // migration 2026_11_23_170947.
        // Tidak perlu ditambahkan kembali.
    }

    public function down(): void
    {
        // Hanya menghapus kolom yang menjadi tanggung jawab
        // migration ini, bukan kolom dari migration sebelumnya.

        if (Schema::hasColumn('job_applications', 'internship_category')) {

            Schema::table('job_applications', function (Blueprint $table) {

                $table->dropColumn('internship_category');

            });

        }
    }
};
