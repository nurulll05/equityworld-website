<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('job_applications', 'internship_category')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->string('internship_category', 50)->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('job_applications', 'internship_category')) {
            Schema::table('job_applications', function (Blueprint $table) {
                $table->dropColumn('internship_category');
            });
        }
    }
};
