<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_application_id')
                ->constrained('job_applications')
                ->cascadeOnDelete();

            $table->string('document_type', 30);
            // loa atau certificate

            $table->string('file_path');

            $table->date('issued_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['job_application_id', 'document_type'],
                'internship_documents_application_type_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_documents');
    }
};
