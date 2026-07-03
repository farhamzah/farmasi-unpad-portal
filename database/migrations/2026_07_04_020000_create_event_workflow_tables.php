<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('event_type');
            $table->string('schedule_type');
            $table->string('mode');
            $table->string('location')->nullable();
            $table->string('zoom_link')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->dateTime('registration_opens_at')->nullable();
            $table->dateTime('registration_closes_at')->nullable();
            $table->unsignedInteger('presenter_quota')->nullable();
            $table->unsignedInteger('participant_quota')->nullable();
            $table->string('status');
            $table->dateTime('published_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['department_id', 'status']);
            $table->index(['status', 'starts_at']);
        });

        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->string('presentation_type')->nullable();
            $table->string('journal_title')->nullable();
            $table->string('journal_url')->nullable();
            $table->string('doi')->nullable();
            $table->text('abstract')->nullable();
            $table->string('document_drive_link')->nullable();
            $table->string('presentation_drive_link')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('primary_supervisor_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->string('status');
            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('supervisor_approved_at')->nullable();
            $table->dateTime('department_head_approved_at')->nullable();
            $table->timestamps();

            $table->unique(['event_id', 'student_id']);
            $table->index(['primary_supervisor_id', 'status']);
            $table->index(['status', 'submitted_at']);
        });

        Schema::create('event_registration_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_registration_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_user_id')->constrained('users')->restrictOnDelete();
            $table->string('approver_role');
            $table->foreignId('lecturer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('decision');
            $table->text('comments')->nullable();
            $table->dateTime('decided_at');
            $table->timestamps();

            $table->index(['approver_user_id', 'approver_role']);
            $table->index(['decision', 'decided_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registration_approvals');
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('events');
    }
};
