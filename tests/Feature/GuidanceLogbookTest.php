<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\GuidanceLog;
use App\Models\GuidanceLogDocumentLink;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\User;
use App\Support\GuidanceDocumentTypes;
use App\Support\GuidanceLogStatuses;
use App\Support\GuidanceMeetingModes;
use App\Support\GuidanceReviewDecisions;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GuidanceLogbookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_student_can_create_draft_guidance_log(): void
    {
        [$user, $student] = $this->studentUser();

        $response = $this->actingAs($user)->post(route('guidance-logs.store'), $this->payload());

        $response->assertRedirect();
        $this->assertDatabaseHas('guidance_logs', [
            'student_id' => $student->id,
            'created_by_user_id' => $user->id,
            'topic' => 'Diskusi Proposal Dummy',
            'status' => GuidanceLogStatuses::DRAFT,
        ]);
    }

    public function test_student_can_submit_own_guidance_log(): void
    {
        [$user, $student] = $this->studentUser();
        $log = $this->guidanceLogFor($student, $user, GuidanceLogStatuses::DRAFT);

        $this->actingAs($user)
            ->post(route('guidance-logs.submit', $log))
            ->assertRedirect(route('guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'status' => GuidanceLogStatuses::SUBMITTED,
        ]);
        $this->assertNotNull($log->refresh()->submitted_at);
    }

    public function test_student_cannot_create_guidance_log_for_another_student(): void
    {
        [$user, $student] = $this->studentUser();
        [, $otherStudent] = $this->studentUser();

        $this->actingAs($user)->post(route('guidance-logs.store'), [
            ...$this->payload(),
            'student_id' => $otherStudent->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('guidance_logs', ['student_id' => $student->id]);
        $this->assertDatabaseMissing('guidance_logs', ['student_id' => $otherStudent->id]);
    }

    public function test_student_can_edit_draft_log(): void
    {
        [$user, $student] = $this->studentUser();
        $log = $this->guidanceLogFor($student, $user, GuidanceLogStatuses::DRAFT);

        $this->actingAs($user)->put(route('guidance-logs.update', $log), [
            ...$this->payload(),
            'topic' => 'Updated Draft Topic',
        ])->assertRedirect(route('guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'topic' => 'Updated Draft Topic',
        ]);
    }

    public function test_student_can_edit_revision_requested_log(): void
    {
        [$user, $student] = $this->studentUser();
        $log = $this->guidanceLogFor($student, $user, GuidanceLogStatuses::REVISION_REQUESTED);

        $this->actingAs($user)->put(route('guidance-logs.update', $log), [
            ...$this->payload(),
            'topic' => 'Updated Revision Topic',
        ])->assertRedirect(route('guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'topic' => 'Updated Revision Topic',
        ]);
    }

    public function test_student_cannot_edit_submitted_log(): void
    {
        [$user, $student] = $this->studentUser();
        $log = $this->guidanceLogFor($student, $user, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($user)->get(route('guidance-logs.edit', $log))
            ->assertForbidden();

        $this->actingAs($user)->put(route('guidance-logs.update', $log), [
            ...$this->payload(),
            'topic' => 'Illegal Submitted Update',
        ])->assertForbidden();

        $this->assertDatabaseMissing('guidance_logs', [
            'id' => $log->id,
            'topic' => 'Illegal Submitted Update',
        ]);
    }

    public function test_student_cannot_edit_approved_log(): void
    {
        [$user, $student] = $this->studentUser();
        $log = $this->guidanceLogFor($student, $user, GuidanceLogStatuses::APPROVED);

        $this->actingAs($user)->put(route('guidance-logs.update', $log), [
            ...$this->payload(),
            'topic' => 'Illegal Update',
        ])->assertForbidden();

        $this->assertDatabaseMissing('guidance_logs', [
            'id' => $log->id,
            'topic' => 'Illegal Update',
        ]);
    }

    public function test_student_can_attach_google_drive_document_links(): void
    {
        [$user] = $this->studentUser();

        $this->actingAs($user)->post(route('guidance-logs.store'), [
            ...$this->payload(),
            'document_links' => [[
                'title' => 'Draft Proposal',
                'document_type' => GuidanceDocumentTypes::DRAFT,
                'drive_url' => 'https://drive.google.com/dummy-proposal',
                'notes' => 'Dummy link only.',
                'version_label' => 'v1',
            ]],
        ])->assertRedirect();

        $this->assertDatabaseHas('guidance_log_document_links', [
            'title' => 'Draft Proposal',
            'document_type' => GuidanceDocumentTypes::DRAFT,
            'drive_url' => 'https://drive.google.com/dummy-proposal',
        ]);
    }

    public function test_primary_supervisor_can_view_own_supervisee_submitted_guidance_log(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$supervisorUser, $lecturer] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
        ]);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($supervisorUser)
            ->get(route('supervisor.guidance-logs.show', $log))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Supervisor/GuidanceLogs/Show')
                ->where('guidanceLog.id', $log->id));
    }

    public function test_primary_supervisor_can_approve_submitted_guidance_log(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$supervisorUser, $lecturer] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
        ]);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($supervisorUser)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::APPROVED,
            'review_notes' => 'Approved.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'status' => GuidanceLogStatuses::APPROVED,
            'reviewed_by_lecturer_id' => $lecturer->id,
            'reviewed_by_user_id' => $supervisorUser->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => GuidanceLog::class,
            'auditable_id' => $log->id,
            'action' => 'guidance_log.approved',
        ]);
    }

    public function test_primary_supervisor_can_request_revision_with_notes(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$supervisorUser, $lecturer] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
        ]);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($supervisorUser)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::REVISION_REQUESTED,
            'review_notes' => 'Please clarify the action items.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'status' => GuidanceLogStatuses::REVISION_REQUESTED,
            'review_notes' => 'Please clarify the action items.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => GuidanceLog::class,
            'auditable_id' => $log->id,
            'action' => 'guidance_log.revision_requested',
        ]);
    }

    public function test_revision_requested_log_can_be_edited_resubmitted_and_approved(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$supervisorUser, $lecturer] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
        ]);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($supervisorUser)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::REVISION_REQUESTED,
            'review_notes' => 'Please clarify the action items.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->actingAs($studentUser)->put(route('guidance-logs.update', $log), [
            ...$this->payload(),
            'topic' => 'Revised Proposal Discussion',
        ])->assertRedirect(route('guidance-logs.show', $log));

        $this->actingAs($studentUser)->post(route('guidance-logs.submit', $log))
            ->assertRedirect(route('guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'topic' => 'Revised Proposal Discussion',
            'status' => GuidanceLogStatuses::SUBMITTED,
            'review_notes' => null,
        ]);

        $this->actingAs($supervisorUser)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::APPROVED,
            'review_notes' => 'Approved after revision.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_logs', [
            'id' => $log->id,
            'status' => GuidanceLogStatuses::APPROVED,
            'review_notes' => 'Approved after revision.',
        ]);
    }

    public function test_non_supervisor_cannot_review_guidance_log(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$otherUser] = $this->lecturerUser($student->department);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($otherUser)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::APPROVED,
            'review_notes' => 'Approved.',
        ])->assertForbidden();
    }

    public function test_co_supervisor_can_view_and_comment_if_active(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [$coSupervisorUser, $lecturer] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->coSupervisor()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'is_active' => true,
        ]);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($coSupervisorUser)
            ->get(route('supervisor.guidance-logs.show', $log))
            ->assertOk();

        $this->actingAs($coSupervisorUser)->post(route('supervisor.guidance-logs.comments.store', $log), [
            'comment' => 'Co-supervisor comment.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->assertDatabaseHas('guidance_log_comments', [
            'guidance_log_id' => $log->id,
            'user_id' => $coSupervisorUser->id,
            'lecturer_id' => $lecturer->id,
            'comment' => 'Co-supervisor comment.',
        ]);
    }

    public function test_seeded_co_supervisor_can_comment_but_cannot_approve(): void
    {
        $this->seed(MasterDataSeeder::class);

        $coSupervisor = User::query()->where('email', 'kopembimbing.bio@farmasi-unpad.test')->firstOrFail();
        $log = GuidanceLog::query()->where('topic', 'Bimbingan Proposal Dummy')->firstOrFail();

        $this->actingAs($coSupervisor)
            ->get(route('supervisor.guidance-logs.show', $log))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Supervisor/GuidanceLogs/Show')
                ->where('canReview', false)
                ->where('canComment', true));

        $this->actingAs($coSupervisor)->post(route('supervisor.guidance-logs.comments.store', $log), [
            'comment' => 'Seeded co-supervisor UI verification comment.',
        ])->assertRedirect(route('supervisor.guidance-logs.show', $log));

        $this->actingAs($coSupervisor)->post(route('supervisor.guidance-logs.review', $log), [
            'decision' => GuidanceReviewDecisions::APPROVED,
            'review_notes' => 'Should not be allowed.',
        ])->assertForbidden();
    }

    public function test_dashboard_renders_role_aware_guidance_log_links(): void
    {
        [$studentUser] = $this->studentUser();
        [$supervisorUser] = $this->lecturerUser(Department::factory()->create());
        $admin = $this->adminForDepartment(Department::factory()->create());
        $head = $this->departmentHeadForDepartment(Department::factory()->create());

        $this->actingAs($studentUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks.1.routeName', 'guidance-logs.index'));

        $this->actingAs($supervisorUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks.2.routeName', 'supervisor.guidance-logs.index'));

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks.3.routeName', 'admin.guidance-logs.index'));

        $this->actingAs($head)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks.3.routeName', 'admin.guidance-logs.index'));
    }

    public function test_admin_departemen_can_view_logs_for_own_department_students(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $admin = $this->adminForDepartment($student->department);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($admin)
            ->get(route('admin.guidance-logs.show', $log))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/GuidanceLogs/Show')
                ->where('guidanceLog.id', $log->id));
    }

    public function test_admin_departemen_cannot_view_logs_from_another_department(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $admin = $this->adminForDepartment(Department::factory()->create());
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($admin)
            ->get(route('admin.guidance-logs.show', $log))
            ->assertForbidden();
    }

    public function test_kepala_departemen_can_view_logs_for_own_department_students(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $head = $this->departmentHeadForDepartment($student->department);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($head)
            ->get(route('admin.guidance-logs.show', $log))
            ->assertOk();
    }

    public function test_super_admin_can_view_all_guidance_logs(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($superAdmin)
            ->get(route('admin.guidance-logs.show', $log))
            ->assertOk();
    }

    public function test_sivitas_viewer_cannot_access_private_guidance_logs(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $log = $this->guidanceLogFor($student, $studentUser, GuidanceLogStatuses::SUBMITTED);

        $this->actingAs($viewer)
            ->get(route('guidance-logs.show', $log))
            ->assertForbidden();
    }

    /**
     * @return array{0: User, 1: Student}
     */
    private function studentUser(?Department $department = null): array
    {
        $user = $this->userWithRole(UserRoles::MAHASISWA);
        $student = Student::factory()->create([
            'user_id' => $user->id,
            'department_id' => $department?->id ?? Department::factory(),
            'email' => $user->email,
            'name' => $user->name,
            'is_active' => true,
        ]);

        return [$user, $student];
    }

    /**
     * @return array{0: User, 1: Lecturer}
     */
    private function lecturerUser(Department $department): array
    {
        $user = $this->userWithRole(UserRoles::PEMBIMBING);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'email' => $user->email,
            'name' => $user->name,
            'is_active' => true,
        ]);

        return [$user, $lecturer];
    }

    private function adminForDepartment(Department $department): User
    {
        $admin = $this->userWithRole(UserRoles::ADMIN_DEPARTEMEN);
        DepartmentAdmin::factory()->create([
            'department_id' => $department->id,
            'user_id' => $admin->id,
            'is_active' => true,
        ]);

        return $admin;
    }

    private function departmentHeadForDepartment(Department $department): User
    {
        $head = $this->userWithRole(UserRoles::KEPALA_DEPARTEMEN);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $head->id,
            'department_id' => $department->id,
        ]);
        DepartmentHead::factory()->create([
            'department_id' => $department->id,
            'lecturer_id' => $lecturer->id,
            'is_active' => true,
        ]);

        return $head;
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function guidanceLogFor(Student $student, User $creator, string $status): GuidanceLog
    {
        return GuidanceLog::factory()->create([
            'student_id' => $student->id,
            'created_by_user_id' => $creator->id,
            'status' => $status,
            'submitted_at' => $status === GuidanceLogStatuses::DRAFT ? null : now(),
            'reviewed_at' => in_array($status, [
                GuidanceLogStatuses::APPROVED,
                GuidanceLogStatuses::REVISION_REQUESTED,
            ], true) ? now() : null,
            'review_notes' => $status === GuidanceLogStatuses::REVISION_REQUESTED ? 'Needs revision.' : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(): array
    {
        return [
            'meeting_date' => '2026-07-03',
            'meeting_mode' => GuidanceMeetingModes::HYBRID,
            'topic' => 'Diskusi Proposal Dummy',
            'summary' => 'Ringkasan bimbingan dummy untuk pengujian.',
            'supervisor_direction' => 'Perbaiki bagian metode.',
            'action_items' => 'Revisi bab metode dan kirim draft.',
            'deadline' => '2026-07-10',
        ];
    }
}
