<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("
            ALTER TABLE job_applications
            MODIFY transcript_path VARCHAR(255) NULL
        ");
    }

    public function down()
    {
        // Tidak mengembalikan kolom menjadi NOT NULL
        // agar data lamaran Magang tetap aman.
    }
};