
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Periksa apakah kolom semester sudah tersedia.
        // Kolom ini sebelumnya sudah ditambahkan oleh
        // migration 2026_11_23_170947.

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
        // Tidak menghapus kolom semester karena kolom tersebut
        // sudah dimiliki oleh migration sebelumnya.
        // Hal ini untuk menjaga data peserta Magang.
    }
};