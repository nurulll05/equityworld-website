<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom semester sebelumnya sudah ditambahkan oleh
        // migration 2026_11_23_170947.
        //
        // Pemeriksaan ini menjadi pengaman apabila kolom
        // semester belum tersedia pada database.

        if (!Schema::hasColumn('job_applications', 'semester')) {

            Schema::table('job_applications', function (Blueprint $table) {

                $table->unsignedTinyInteger('semester')
                    ->nullable()
                    ->after('major');

            });

        }
    }

    public function down(): void
    {
        // Kolom semester sudah menjadi bagian dari migration
        // sebelumnya, yaitu 2026_11_23_170947.
        //
        // Jangan menghapus kolom semester di sini agar
        // data peserta magang tetap aman.
    }
};