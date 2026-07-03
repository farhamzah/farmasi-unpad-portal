<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guidance_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewed_by_lecturer_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('meeting_date');
            $table->string('meeting_mode');
            $table->string('topic');
            $table->text('summary');
            $table->text('supervisor_direction')->nullable();
            $table->text('action_items')->nullable();
            $table->date('deadline')->nullable();
            $table->string('status')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['meeting_date', 'status']);
        });

        Schema::create('guidance_log_document_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('guidance_log_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('document_type');
            $table->text('drive_url');
            $table->text('notes')->nullable();
            $table->string('version_label')->nullable();
            $table->timestamps();

            $table->index(['guidance_log_id', 'document_type']);
        });

        Schema::create('guidance_log_comments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('guidance_log_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->text('comment');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();

            $table->index(['guidance_log_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guidance_log_comments');
        Schema::dropIfExists('guidance_log_document_links');
        Schema::dropIfExists('guidance_logs');
    }
};
