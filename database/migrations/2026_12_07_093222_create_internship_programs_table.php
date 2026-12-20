
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up(): void
    {
        Schema::create('internship_programs', function (Blueprint $table) {

            // IDENTITAS PROGRAM
            $table->id();

            $table->string('name', 150);

            $table->longText('description');

            $table->longText('requirements')->nullable();


            // PERIODE PENDAFTARAN
            $table->date('registration_start')->nullable();

            $table->date('registration_end')->nullable();


            // PERIODE PELAKSANAAN MAGANG
            $table->date('internship_start')->nullable();

            $table->date('internship_end')->nullable();


            // KUOTA PESERTA
            $table->unsignedInteger('quota')->default(0);


            // STATUS PROGRAM
            // draft, published, closed, archived
            $table->string('status', 20)
                ->default('draft')
                ->index();


            // HRD PEMBUAT PROGRAM
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();


            // WAKTU PEMBUATAN DAN PERUBAHAN
            $table->timestamps();

        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_programs');
    }
};