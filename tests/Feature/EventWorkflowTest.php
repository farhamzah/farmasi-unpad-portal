<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\ApprovalDecisions;
use App\Support\ApprovalRoles;
use App\Support\DegreeLevels;
use App\Support\EventModes;
use App\Support\EventRegistrationStatuses;
use App\Support\EventScheduleTypes;
use App\Support\EventStatuses;
use App\Support\EventTypes;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_super_admin_can_create_event_for_any_department(): void
    {
        $this->seed(RoleSeeder::class);

        $department = Department::factory()->create();
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole(UserRoles::SUPER_ADMIN_FAKULTAS);

        $response = $this->actingAs($superAdmin)->post(route('admin.events.store'), $this->eventPayload($department));

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'department_id' => $department->id,
            'title' => 'Seminar Farmasi Dummy',
            'status' => EventStatuses::OPEN,
        ]);
    }

    public function test_admin_departemen_can_create_event_only_for_own_department(): void
    {
        $this->seed(RoleSeeder::class);

        [$admin, $department] = $this->adminForDepartment();

        $response = $this->actingAs($admin)->post(route('admin.events.store'), $this->eventPayload($department));

        $response->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', [
            'department_id' => $department->id,
            'created_by_user_id' => $admin->id,
        ]);
    }

    public function test_admin_departemen_cannot_create_event_for_another_department(): void
    {
        $this->seed(RoleSeeder::class);

        [$admin] = $this->adminForDepartment();
        $otherDepartment = Department::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.events.store'), $this->eventPayload($otherDepartment));

        $response->assertForbidden();
        $this->assertDatabaseMissing('events', [
            'department_id' => $otherDepartment->id,
            'title' => 'Seminar Farmasi Dummy',
        ]);
    }

    public function test_authenticated_civitas_can_view_published_events(): void
    {
        $this->seed(RoleSeeder::class);

        $viewer = User::factory()->create();
        $viewer->assignRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create([
            'title' => 'Kuliah Tamu Published Dummy',
        ]);

        $response = $this->actingAs($viewer)->get(route('events.index'));

        $response->assertOk();
        $response->assertSee('Kuliah Tamu Published Dummy');
        $response->assertDontSee($event->zoom_link);
    }

    public function test_guest_cannot_view_internal_event_listing(): void
    {
        $response = $this->get(route('events.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_student_can_register_for_open_event(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $event = Event::factory()->open()->create([
            'department_id' => $student->department_id,
        ]);

        $response = $this->actingAs($studentUser)->post(route('events.register.store', $event), $this->registrationPayload());

        $response->assertRedirect(route('events.index'));
        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'student_id' => $student->id,
            'primary_supervisor_id' => $supervisor->id,
            'status' => EventRegistrationStatuses::SUBMITTED,
        ]);
    }

    public function test_student_cannot_register_for_cancelled_or_completed_event(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student] = $this->studentWithPrimarySupervisor();
        $cancelled = Event::factory()->cancelled()->create(['department_id' => $student->department_id]);
        $completed = Event::factory()->completed()->create(['department_id' => $student->department_id]);

        $this->actingAs($studentUser)
            ->post(route('events.register.store', $cancelled), $this->registrationPayload())
            ->assertForbidden();

        $this->actingAs($studentUser)
            ->post(route('events.register.store', $completed), $this->registrationPayload())
            ->assertForbidden();
    }

    public function test_student_registration_resolves_primary_supervisor_when_available(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $event = Event::factory()->open()->create([
            'department_id' => $student->department_id,
        ]);

        $this->actingAs($studentUser)->post(route('events.register.store', $event), $this->registrationPayload());

        $registration = EventRegistration::query()->where('event_id', $event->id)->firstOrFail();

        $this->assertSame($supervisor->id, $registration->primary_supervisor_id);
    }

    public function test_primary_supervisor_can_approve_own_students_registration(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $registration = $this->submittedRegistration($studentUser, $student, $supervisor);
        $supervisorUser = $supervisor->user;

        $response = $this->actingAs($supervisorUser)->post(route('approvals.supervisor.store', $registration), [
            'decision' => ApprovalDecisions::APPROVED,
            'comments' => 'Approved by dummy supervisor.',
        ]);

        $response->assertRedirect(route('approvals.supervisor.index'));
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW,
        ]);
        $this->assertDatabaseHas('event_registration_approvals', [
            'event_registration_id' => $registration->id,
            'approver_user_id' => $supervisorUser->id,
            'approver_role' => ApprovalRoles::SUPERVISOR,
            'decision' => ApprovalDecisions::APPROVED,
        ]);
    }

    public function test_non_supervisor_cannot_approve_the_registration(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $registration = $this->submittedRegistration($studentUser, $student, $supervisor);
        $otherUser = User::factory()->create();
        $otherUser->assignRole(UserRoles::PEMBIMBING);
        Lecturer::factory()->create([
            'user_id' => $otherUser->id,
            'department_id' => $student->department_id,
        ]);

        $this->actingAs($otherUser)->post(route('approvals.supervisor.store', $registration), [
            'decision' => ApprovalDecisions::APPROVED,
        ])->assertForbidden();
    }

    public function test_department_head_can_approve_registration_in_own_department(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $registration = $this->submittedRegistration($studentUser, $student, $supervisor, EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW);
        $headUser = $this->departmentHeadForDepartment($student->department);

        $response = $this->actingAs($headUser)->post(route('approvals.department-head.store', $registration), [
            'decision' => ApprovalDecisions::APPROVED,
            'comments' => 'Final approval.',
        ]);

        $response->assertRedirect(route('approvals.department-head.index'));
        $this->assertDatabaseHas('event_registrations', [
            'id' => $registration->id,
            'status' => EventRegistrationStatuses::DEPARTMENT_HEAD_APPROVED,
        ]);
    }

    public function test_department_head_cannot_approve_registration_outside_own_department(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $registration = $this->submittedRegistration($studentUser, $student, $supervisor, EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW);
        $otherDepartment = Department::factory()->create();
        $headUser = $this->departmentHeadForDepartment($otherDepartment);

        $this->actingAs($headUser)->post(route('approvals.department-head.store', $registration), [
            'decision' => ApprovalDecisions::APPROVED,
        ])->assertForbidden();
    }

    public function test_approval_decisions_are_recorded(): void
    {
        $this->seed(RoleSeeder::class);

        [$studentUser, $student, $supervisor] = $this->studentWithPrimarySupervisor();
        $registration = $this->submittedRegistration($studentUser, $student, $supervisor, EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW);
        $headUser = $this->departmentHeadForDepartment($student->department);

        $this->actingAs($headUser)->post(route('approvals.department-head.store', $registration), [
            'decision' => ApprovalDecisions::REVISION_REQUESTED,
            'comments' => 'Please revise.',
        ]);

        $this->assertDatabaseHas('event_registration_approvals', [
            'event_registration_id' => $registration->id,
            'approver_user_id' => $headUser->id,
            'approver_role' => ApprovalRoles::DEPARTMENT_HEAD,
            'decision' => ApprovalDecisions::REVISION_REQUESTED,
            'comments' => 'Please revise.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function eventPayload(Department $department): array
    {
        return [
            'department_id' => $department->id,
            'title' => 'Seminar Farmasi Dummy',
            'description' => 'Event dummy.',
            'event_type' => EventTypes::WEEKLY_SEMINAR,
            'schedule_type' => EventScheduleTypes::WEEKLY,
            'mode' => EventModes::HYBRID,
            'location' => 'Ruang Dummy',
            'zoom_link' => 'https://zoom.example.test/dummy',
            'starts_at' => now()->addWeek()->format('Y-m-d H:i:s'),
            'ends_at' => now()->addWeek()->addHours(2)->format('Y-m-d H:i:s'),
            'registration_opens_at' => now()->subDay()->format('Y-m-d H:i:s'),
            'registration_closes_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'presenter_quota' => 4,
            'participant_quota' => 80,
            'open_registration' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function registrationPayload(): array
    {
        return [
            'title' => 'Judul Presentasi Dummy',
            'presentation_type' => 'paper',
            'journal_title' => 'Jurnal Dummy',
            'journal_url' => 'https://drive.example.test/jurnal',
            'doi' => '10.0000/dummy.test',
            'abstract' => 'Abstrak dummy.',
            'document_drive_link' => 'https://drive.google.com/document-dummy',
            'presentation_drive_link' => 'https://drive.google.com/presentation-dummy',
        ];
    }

    /**
     * @return array{0: User, 1: Department}
     */
    private function adminForDepartment(): array
    {
        $department = Department::factory()->create();
        $admin = User::factory()->create();
        $admin->assignRole(UserRoles::ADMIN_DEPARTEMEN);

        DepartmentAdmin::factory()->create([
            'department_id' => $department->id,
            'user_id' => $admin->id,
        ]);

        return [$admin, $department];
    }

    /**
     * @return array{0: User, 1: Student, 2: Lecturer}
     */
    private function studentWithPrimarySupervisor(): array
    {
        $department = Department::factory()->create();
        $studyProgram = StudyProgram::factory()->create(['degree_level' => DegreeLevels::S1]);

        $studentUser = User::factory()->create();
        $studentUser->assignRole(UserRoles::MAHASISWA);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'department_id' => $department->id,
            'study_program_id' => $studyProgram->id,
            'degree_level' => DegreeLevels::S1,
        ]);

        $supervisorUser = User::factory()->create();
        $supervisorUser->assignRole(UserRoles::PEMBIMBING);
        $supervisor = Lecturer::factory()->create([
            'user_id' => $supervisorUser->id,
            'department_id' => $department->id,
        ]);

        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $supervisor->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'is_active' => true,
        ]);

        return [$studentUser, $student, $supervisor];
    }

    private function submittedRegistration(
        User $studentUser,
        Student $student,
        Lecturer $supervisor,
        string $status = EventRegistrationStatuses::SUBMITTED,
    ): EventRegistration {
        $event = Event::factory()->open()->create(['department_id' => $student->department_id]);

        return EventRegistration::factory()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'submitted_by_user_id' => $studentUser->id,
            'primary_supervisor_id' => $supervisor->id,
            'status' => $status,
            'supervisor_approved_at' => $status === EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW ? now() : null,
        ]);
    }

    private function departmentHeadForDepartment(Department $department): User
    {
        $headUser = User::factory()->create();
        $headUser->assignRole(UserRoles::KEPALA_DEPARTEMEN);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $headUser->id,
            'department_id' => $department->id,
        ]);
        DepartmentHead::factory()->create([
            'department_id' => $department->id,
            'lecturer_id' => $lecturer->id,
        ]);

        return $headUser;
    }
}
