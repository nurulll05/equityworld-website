<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('job_applications', 'semester')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->unsignedTinyInteger('semester')->nullable()->after('major');
            });
        }
    }

    public function down()
    {
        // Kolom semester sudah ada sebelum migration ini dijalankan
        // pada database bersama. Jangan menghapusnya agar data tetap aman.
    }
};
