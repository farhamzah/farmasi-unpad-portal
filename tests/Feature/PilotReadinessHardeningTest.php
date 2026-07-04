<?php

namespace Tests\Feature;

use App\Models\AttendanceSession;
use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\Event;
use App\Models\GuidanceLog;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\EventModes;
use App\Support\GuidanceLogStatuses;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use App\Support\ZoomReportRowMatchStatuses;
use App\Support\ZoomReportStatuses;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PilotReadinessHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_dashboard_links_are_scoped_by_role(): void
    {
        $student = $this->studentUser()[0];
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        [$admin] = $this->adminForDepartment();
        $head = $this->departmentHeadForDepartment(Department::factory()->create());
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks', fn ($links) => $this->assertWorkflowRoutes(
                    $links,
                    ['events.index', 'guidance-logs.index'],
                    ['admin.events.index', 'admin.reports.index'],
                )));

        $this->actingAs($viewer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('reportSummary', null)
                ->where('workflowLinks', fn ($links) => $this->assertWorkflowRoutes(
                    $links,
                    ['events.index'],
                    ['admin.events.index', 'admin.reports.index'],
                )));

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks', fn ($links) => $this->assertWorkflowRoutes(
                    $links,
                    ['admin.events.index', 'admin.reports.index', 'admin.guidance-logs.index'],
                    ['admin.flyer-templates.index'],
                )));

        $this->actingAs($head)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks', fn ($links) => $this->assertWorkflowRoutes(
                    $links,
                    ['admin.reports.index', 'approvals.department-head.index', 'admin.guidance-logs.index'],
                    ['admin.events.index', 'admin.flyer-templates.index'],
                )));

        $this->actingAs($superAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('workflowLinks', fn ($links) => $this->assertWorkflowRoutes(
                    $links,
                    ['admin.events.index', 'admin.reports.index', 'admin.flyer-templates.index'],
                )));
    }

    public function test_internal_admin_pages_are_blocked_for_mahasiswa_and_sivitas_viewer(): void
    {
        $event = Event::factory()->published()->create(['mode' => EventModes::ONLINE]);
        $student = $this->studentUser()[0];
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);

        $routes = [
            route('admin.events.index'),
            route('admin.events.create'),
            route('admin.events.flyer.show', $event),
            route('admin.events.attendance.show', $event),
            route('admin.events.zoom-report.show', $event),
            route('admin.flyer-templates.index'),
            route('admin.guidance-logs.index'),
            route('admin.reports.index'),
            route('admin.reports.events'),
            route('admin.reports.registrations'),
            route('admin.reports.attendance'),
            route('admin.reports.zoom-attendance'),
            route('admin.reports.guidance-logs'),
        ];

        foreach ([$student, $viewer] as $user) {
            foreach ($routes as $route) {
                $this->actingAs($user)->get($route)->assertForbidden();
            }
        }
    }

    public function test_super_admin_can_open_key_pilot_admin_pages(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $event = Event::factory()->published()->create(['mode' => EventModes::ONLINE]);

        foreach ([
            route('admin.events.index'),
            route('admin.events.create'),
            route('admin.events.flyer.show', $event),
            route('admin.events.attendance.show', $event),
            route('admin.events.zoom-report.show', $event),
            route('admin.flyer-templates.index'),
            route('admin.guidance-logs.index'),
            route('admin.reports.index'),
            route('admin.reports.events'),
            route('admin.reports.registrations'),
            route('admin.reports.attendance'),
            route('admin.reports.zoom-attendance'),
            route('admin.reports.guidance-logs'),
        ] as $route) {
            $this->actingAs($superAdmin)->get($route)->assertOk();
        }
    }

    public function test_admin_guidance_overview_is_department_scoped(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        [$ownStudentUser, $ownStudent] = $this->studentUser($department);
        [$otherStudentUser, $otherStudent] = $this->studentUser(Department::factory()->create());

        GuidanceLog::factory()->submitted()->create([
            'student_id' => $ownStudent->id,
            'created_by_user_id' => $ownStudentUser->id,
            'topic' => 'Own Department Guidance Dummy',
        ]);
        GuidanceLog::factory()->submitted()->create([
            'student_id' => $otherStudent->id,
            'created_by_user_id' => $otherStudentUser->id,
            'topic' => 'Other Department Guidance Dummy',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.guidance-logs.index'))
            ->assertOk()
            ->assertSee('Own Department Guidance Dummy')
            ->assertDontSee('Other Department Guidance Dummy');
    }

    public function test_supervisor_cannot_comment_or_review_unrelated_guidance_log(): void
    {
        [$studentUser, $student] = $this->studentUser();
        [, $assignedLecturer] = $this->lecturerUser($student->department);
        [$otherSupervisor] = $this->lecturerUser($student->department);
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $assignedLecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'is_active' => true,
        ]);
        $log = GuidanceLog::factory()->submitted()->create([
            'student_id' => $student->id,
            'created_by_user_id' => $studentUser->id,
            'status' => GuidanceLogStatuses::SUBMITTED,
        ]);

        $this->actingAs($otherSupervisor)
            ->post(route('supervisor.guidance-logs.comments.store', $log), [
                'comment' => 'Should not be accepted.',
            ])
            ->assertForbidden();

        $this->actingAs($otherSupervisor)
            ->post(route('supervisor.guidance-logs.review', $log), [
                'decision' => GuidanceLogStatuses::APPROVED,
                'review_notes' => 'Should not be accepted.',
            ])
            ->assertForbidden();
    }

    public function test_admin_cannot_manually_match_zoom_row_to_user_outside_event_department(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->published()->create([
            'department_id' => $department->id,
            'mode' => EventModes::ONLINE,
        ]);
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        $report = ZoomAttendanceReport::query()->create([
            'event_id' => $event->id,
            'attendance_session_id' => $session->id,
            'uploaded_by_user_id' => $admin->id,
            'original_filename' => 'pilot-hardening.csv',
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 1,
            'matched_rows' => 0,
            'unmatched_rows' => 1,
        ]);
        $row = ZoomAttendanceReportRow::query()->create([
            'zoom_attendance_report_id' => $report->id,
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'name' => 'Outside Department Participant',
            'email' => 'outside.department@example.test',
            'duration_minutes' => 60,
            'match_status' => ZoomReportRowMatchStatuses::UNMATCHED,
        ]);
        [$outsideUser] = $this->studentUser(Department::factory()->create());

        $this->actingAs($admin)
            ->post(route('admin.zoom-report-rows.match', $row), [
                'user_id' => $outsideUser->id,
                'notes' => 'Cross-department match attempt.',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('zoom_attendance_report_rows', [
            'id' => $row->id,
            'matched_user_id' => null,
            'match_status' => ZoomReportRowMatchStatuses::UNMATCHED,
        ]);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  iterable<int, array<string, mixed>>  $links
     * @param  array<int, string>  $expected
     * @param  array<int, string>  $forbidden
     */
    private function assertWorkflowRoutes(iterable $links, array $expected, array $forbidden = []): bool
    {
        $routeNames = collect($links)->pluck('routeName')->all();

        foreach ($expected as $routeName) {
            $this->assertContains($routeName, $routeNames);
        }

        foreach ($forbidden as $routeName) {
            $this->assertNotContains($routeName, $routeNames);
        }

        return true;
    }

    /**
     * @return array{0: User, 1: Department}
     */
    private function adminForDepartment(?Department $department = null): array
    {
        $department ??= Department::factory()->create();
        $admin = $this->userWithRole(UserRoles::ADMIN_DEPARTEMEN);

        DepartmentAdmin::factory()->create([
            'department_id' => $department->id,
            'user_id' => $admin->id,
            'is_active' => true,
        ]);

        return [$admin, $department];
    }

    private function departmentHeadForDepartment(Department $department): User
    {
        $head = $this->userWithRole(UserRoles::KEPALA_DEPARTEMEN);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $head->id,
            'department_id' => $department->id,
            'is_active' => true,
        ]);
        DepartmentHead::factory()->create([
            'department_id' => $department->id,
            'lecturer_id' => $lecturer->id,
            'is_active' => true,
        ]);

        return $head;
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
}
