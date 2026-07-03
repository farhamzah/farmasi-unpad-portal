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
        Schema::create('flyer_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->json('layout_config')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_active', 'name']);
        });

        Schema::create('flyers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flyer_template_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('generated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->json('content_snapshot');
            $table->string('status');
            $table->string('file_path')->nullable();
            $table->dateTime('generated_at')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'generated_at']);
            $table->index(['status', 'generated_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flyers');
        Schema::dropIfExists('flyer_templates');
    }
};
