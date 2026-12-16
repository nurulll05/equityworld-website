
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('selection_schedules', function (Blueprint $table) {

            $table->id();

            // RELASI KE DATA PELAMAR
            $table->foreignId('application_id')
                ->constrained('job_applications')
                ->cascadeOnDelete();

            // TAHAPAN SELEKSI
            $table->string('selection_stage', 100)
                ->default('Wawancara');

            // TANGGAL DAN WAKTU
            $table->dateTime('scheduled_at');

            // LOKASI ATAU LINK SELEKSI
            $table->string('location', 255)
                ->nullable();

            // CATATAN HRD
            $table->text('notes')
                ->nullable();

            // STATUS JADWAL
            $table->string('status', 30)
                ->default('scheduled');

            // STATUS EMAIL
            $table->timestamp('notification_sent_at')
                ->nullable();

            // CATATAN EMAIL GAGAL
            $table->text('notification_error')
                ->nullable();

            // HRD PEMBUAT JADWAL
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // INDEX DATABASE
            $table->index([
                'scheduled_at',
                'status'
            ]);

            $table->index('application_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('selection_schedules');
    }
};