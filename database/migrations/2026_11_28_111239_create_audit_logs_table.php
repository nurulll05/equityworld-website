<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Identitas pengguna
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Snapshot identitas saat aktivitas dilakukan
            $table->string('user_name', 150);
            $table->string('user_role', 50);

            // Informasi aktivitas
            $table->string('action', 50);
            $table->string('module', 100);
            $table->text('description')->nullable();

            // Perubahan data sebelum dan sesudah aktivitas
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Informasi perangkat pengguna
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Waktu aktivitas
            $table->timestamp('created_at')->useCurrent();

            // Index untuk pencarian dan filter
            $table->index('user_id');
            $table->index('action');
            $table->index('module');
            $table->index('user_role');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
