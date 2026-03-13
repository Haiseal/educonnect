<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instructor_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('action');
            $table->foreignId('course_id')->nullable()->constrained('courses')->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('request_data')->nullable();
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->timestamps();

            $table->index('instructor_id');
            $table->index('course_id');
            $table->index('created_at');
            $table->index(['instructor_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('instructor_audit_logs');
    }
};