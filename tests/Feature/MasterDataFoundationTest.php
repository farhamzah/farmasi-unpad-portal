<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DegreeLevels;
use App\Support\DepartmentScope;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_assigned_multiple_roles(): void
    {
        $this->seed(RoleSeeder::class);

        $user = User::factory()->create();

        $user->assignRole(UserRoles::ADMIN_DEPARTEMEN);
        $user->assignRole(UserRoles::PEMBIMBING);

        $this->assertTrue($user->hasRole(UserRoles::ADMIN_DEPARTEMEN));
        $this->assertTrue($user->hasRole(UserRoles::PEMBIMBING));
        $this->assertTrue($user->hasAnyRole([
            UserRoles::MAHASISWA,
            UserRoles::PEMBIMBING,
        ]));
        $this->assertSame(2, $user->roles()->count());
    }

    public function test_department_admin_can_manage_only_assigned_department(): void
    {
        $this->seed(RoleSeeder::class);

        $department = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $admin = User::factory()->create();
        $admin->assignRole(UserRoles::ADMIN_DEPARTEMEN);

        DepartmentAdmin::factory()->create([
            'department_id' => $department->id,
            'user_id' => $admin->id,
        ]);

        $this->assertTrue(DepartmentScope::canManage($admin, $department));
        $this->assertTrue($admin->can('manage', $department));
        $this->assertFalse(DepartmentScope::canManage($admin, $otherDepartment));
        $this->assertFalse($admin->can('manage', $otherDepartment));
    }

    public function test_super_admin_can_manage_all_active_departments(): void
    {
        $this->seed(RoleSeeder::class);

        $departments = Department::factory()->count(2)->create();
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(UserRoles::SUPER_ADMIN_FAKULTAS);

        $departments->each(function (Department $department) use ($superAdmin): void {
            $this->assertTrue(DepartmentScope::canManage($superAdmin, $department));
        });
    }

    public function test_seeded_master_data_contains_required_relationships(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', ['email' => 'super.admin.fakultas@farmasi-unpad.test']);
        $this->assertDatabaseHas('users', ['email' => 'admin.kimia@farmasi-unpad.test']);
        $this->assertDatabaseHas('users', ['email' => 'kepala.kimia@farmasi-unpad.test']);
        $this->assertDatabaseHas('users', ['email' => 'pembimbing.kimia@farmasi-unpad.test']);
        $this->assertDatabaseHas('users', ['email' => 'mahasiswa.s1@farmasi-unpad.test']);
        $this->assertDatabaseHas('users', ['email' => 'viewer.civitas@farmasi-unpad.test']);

        $admin = User::query()->where('email', 'admin.kimia@farmasi-unpad.test')->firstOrFail();
        $head = User::query()->where('email', 'kepala.kimia@farmasi-unpad.test')->firstOrFail();
        $student = Student::query()->where('student_number', '250110260001')->firstOrFail();

        $this->assertTrue($admin->hasRole(UserRoles::ADMIN_DEPARTEMEN));
        $this->assertTrue($head->hasRole(UserRoles::KEPALA_DEPARTEMEN));
        $this->assertNotNull($admin->departmentAdminAssignments()->where('is_active', true)->first());
        $this->assertNotNull($head->lecturer?->departmentHeadAssignments()->where('is_active', true)->first());
        $this->assertNotNull($student->primarySupervisorAssignment);
        $this->assertSame(SupervisorRoles::PRIMARY, $student->primarySupervisorAssignment->supervisor_role);
    }

    public function test_only_one_active_primary_supervisor_is_allowed_per_student(): void
    {
        $department = Department::factory()->create();
        $studyProgram = StudyProgram::factory()->create([
            'degree_level' => DegreeLevels::S1,
        ]);
        $student = Student::factory()->create([
            'department_id' => $department->id,
            'study_program_id' => $studyProgram->id,
            'degree_level' => DegreeLevels::S1,
        ]);
        $firstLecturer = Lecturer::factory()->create(['department_id' => $department->id]);
        $secondLecturer = Lecturer::factory()->create(['department_id' => $department->id]);

        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $firstLecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'is_active' => true,
        ]);

        $this->expectException(QueryException::class);

        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $secondLecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'is_active' => true,
        ]);
    }

    public function test_student_can_have_primary_and_co_supervisors(): void
    {
        $student = Student::factory()->create();
        $primaryLecturer = Lecturer::factory()->create([
            'department_id' => $student->department_id,
        ]);
        $coLecturer = Lecturer::factory()->create([
            'department_id' => $student->department_id,
        ]);

        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $primaryLecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'order_number' => 1,
        ]);

        StudentSupervisor::factory()->coSupervisor()->create([
            'student_id' => $student->id,
            'lecturer_id' => $coLecturer->id,
            'order_number' => 2,
        ]);

        $this->assertSame(2, $student->supervisors()->count());
        $this->assertSame($primaryLecturer->id, $student->primarySupervisorAssignment->lecturer_id);
    }
}
