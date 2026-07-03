<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'role_id']);
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('degree_level', 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('employee_number')->nullable()->unique();
            $table->string('nidn')->nullable()->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['department_id', 'is_active']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('study_program_id')->constrained()->restrictOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('student_number')->unique();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('degree_level', 2);
            $table->unsignedSmallInteger('cohort_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['department_id', 'is_active']);
            $table->index(['study_program_id', 'is_active']);
        });

        Schema::create('department_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['department_id', 'user_id']);
        });

        Schema::create('department_heads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['department_id', 'is_active']);
            $table->index(['lecturer_id', 'is_active']);
        });

        Schema::create('student_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->string('supervisor_role');
            $table->unsignedSmallInteger('order_number')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['student_id', 'lecturer_id', 'supervisor_role']);
            $table->index(['student_id', 'is_active']);
            $table->index(['lecturer_id', 'is_active']);
        });

        $this->createPartialUniqueIndexes();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropPartialUniqueIndexes();

        Schema::dropIfExists('student_supervisors');
        Schema::dropIfExists('department_heads');
        Schema::dropIfExists('department_admins');
        Schema::dropIfExists('students');
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('study_programs');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }

    private function createPartialUniqueIndexes(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            DB::statement("CREATE UNIQUE INDEX student_supervisors_one_active_primary ON student_supervisors (student_id) WHERE is_active = true AND supervisor_role = 'primary'");
            DB::statement('CREATE UNIQUE INDEX department_heads_one_active_department ON department_heads (department_id) WHERE is_active = true');
            DB::statement('CREATE UNIQUE INDEX department_heads_one_active_lecturer ON department_heads (lecturer_id) WHERE is_active = true');

            return;
        }

        if ($driver === 'sqlite') {
            DB::statement("CREATE UNIQUE INDEX student_supervisors_one_active_primary ON student_supervisors (student_id) WHERE is_active = 1 AND supervisor_role = 'primary'");
            DB::statement('CREATE UNIQUE INDEX department_heads_one_active_department ON department_heads (department_id) WHERE is_active = 1');
            DB::statement('CREATE UNIQUE INDEX department_heads_one_active_lecturer ON department_heads (lecturer_id) WHERE is_active = 1');
        }
    }

    private function dropPartialUniqueIndexes(): void
    {
        $driver = DB::getDriverName();

        if (! in_array($driver, ['pgsql', 'sqlite'], true)) {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS student_supervisors_one_active_primary');
        DB::statement('DROP INDEX IF EXISTS department_heads_one_active_department');
        DB::statement('DROP INDEX IF EXISTS department_heads_one_active_lecturer');
    }
};
