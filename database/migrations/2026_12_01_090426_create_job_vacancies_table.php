<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {

            $table->id();

            // INFORMASI LOWONGAN
            $table->string('title', 150);

            $table->longText('description');

            $table->longText('qualifications');

            // PENEMPATAN
            $table->string('branch', 150);

            // JENIS PEKERJAAN
            $table->string('employment_type', 50)
                ->default('Full-time');

            // BATAS PENDAFTARAN
            $table->date('deadline')->nullable();

            // STATUS PUBLIKASI
            // draft, published, closed
            $table->string('status', 20)
                ->default('draft');

            $table->timestamp('published_at')->nullable();

            // HRD YANG MEMBUAT LOWONGAN
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // WAKTU PEMBUATAN DAN PERUBAHAN
            $table->timestamps();

            // INDEX UNTUK PENCARIAN DAN FILTER
            $table->index('title');

            $table->index('branch');

            $table->index(['status', 'deadline']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};