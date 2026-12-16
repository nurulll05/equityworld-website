<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {

            // ID LOWONGAN
            $table->id();

            // NAMA POSISI PEKERJAAN
            $table->string('title', 150);

            // DESKRIPSI PEKERJAAN
            $table->longText('description');

            // KUALIFIKASI PEKERJAAN
            $table->longText('qualifications');

            // JENIS PEKERJAAN
            $table->string('employment_type', 50)
                ->default('Full-time');

            // BATAS PENDAFTARAN
            $table->date('deadline')
                ->nullable();

            // STATUS LOWONGAN
            // draft = belum diterbitkan
            // published = aktif (ON)
            // closed = nonaktif (OFF)
            // archived = diarsipkan
            $table->string('status', 20)
                ->default('draft');

            // TANGGAL PUBLIKASI LOWONGAN
            $table->timestamp('published_at')
                ->nullable();

            // HRD PEMBUAT LOWONGAN
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // TANGGAL PEMBUATAN DAN PEMBARUAN
            $table->timestamps();

            // INDEX UNTUK PENCARIAN
            $table->index('title');

            // INDEX UNTUK FILTER LOWONGAN AKTIF
            $table->index(['status', 'deadline']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};