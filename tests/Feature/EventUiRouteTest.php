<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DegreeLevels;
use App\Support\EventRegistrationStatuses;
use App\Support\EventStatuses;
use App\Support\UserRoles;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EventUiRouteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_epic_02_route_names_exist(): void
    {
        foreach ([
            'dashboard',
            'events.index',
            'events.show',
            'events.register.create',
            'events.register.store',
            'admin.events.index',
            'admin.events.create',
            'admin.events.store',
            'approvals.supervisor.index',
            'approvals.supervisor.store',
            'approvals.department-head.index',
            'approvals.department-head.store',
        ] as $routeName) {
            $this->assertTrue(Route::has($routeName), "Route [{$routeName}] is missing.");
        }
    }

    public function test_dashboard_renders_role_aware_workflow_links(): void
    {
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);

        $this->actingAs($viewer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->has('workflowLinks', 1)
                ->where('workflowLinks.0.routeName', 'events.index'));

        [$admin] = $this->adminForDepartment();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('workflowLinks.1.routeName', 'admin.events.index'));
    }

    public function test_authenticated_civitas_can_open_event_index_and_published_detail(): void
    {
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create([
            'title' => 'Published Verification Event',
        ]);

        $this->actingAs($viewer)
            ->get(route('events.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Events/Index')
                ->has('events', 1)
                ->where('events.0.title', 'Published Verification Event'));

        $this->actingAs($viewer)
            ->get(route('events.show', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Events/Show')
                ->where('event.id', $event->id)
                ->where('event.title', 'Published Verification Event'));
    }

    public function test_guest_cannot_access_internal_event_listing(): void
    {
        $this->get(route('events.index'))
            ->assertRedirect(route('login'));
    }

    public function test_student_can_open_registration_page_for_open_event(): void
    {
        [$studentUser, $student] = $this->studentUser();
        $event = Event::factory()->open()->create([
            'department_id' => $student->department_id,
        ]);

        $this->actingAs($studentUser)
            ->get(route('events.register.create', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Events/Register')
                ->where('event.id', $event->id)
                ->where('event.title', $event->title));
    }

    public function test_admin_event_pages_are_role_gated_and_render_for_department_admin(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        Event::factory()->create([
            'department_id' => $department->id,
            'title' => 'Admin Scoped Event',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/Index')
                ->has('events', 1)
                ->where('events.0.title', 'Admin Scoped Event'));

        $this->actingAs($admin)
            ->get(route('admin.events.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/Create')
                ->has('departments', 1)
                ->where('departments.0.id', $department->id));

        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);

        $this->actingAs($viewer)
            ->get(route('admin.events.create'))
            ->assertForbidden();
    }

    public function test_supervisor_approval_page_renders_for_primary_supervisor(): void
    {
        $department = Department::factory()->create();
        [$studentUser, $student] = $this->studentUser($department);
        [$supervisorUser, $supervisor] = $this->lecturerUser(UserRoles::PEMBIMBING, $department);
        $event = Event::factory()->open()->create(['department_id' => $department->id]);

        EventRegistration::factory()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'submitted_by_user_id' => $studentUser->id,
            'primary_supervisor_id' => $supervisor->id,
            'status' => EventRegistrationStatuses::SUBMITTED,
            'title' => 'Supervisor Pending Registration',
        ]);

        $this->actingAs($supervisorUser)
            ->get(route('approvals.supervisor.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Approvals/Supervisor')
                ->has('registrations', 1)
                ->where('registrations.0.title', 'Supervisor Pending Registration'));
    }

    public function test_department_head_approval_page_renders_for_assigned_department_head(): void
    {
        $department = Department::factory()->create();
        [$studentUser, $student] = $this->studentUser($department);
        [, $supervisor] = $this->lecturerUser(UserRoles::PEMBIMBING, $department);
        [$headUser, $headLecturer] = $this->lecturerUser(UserRoles::KEPALA_DEPARTEMEN, $department);
        DepartmentHead::factory()->create([
            'department_id' => $department->id,
            'lecturer_id' => $headLecturer->id,
        ]);
        $event = Event::factory()->open()->create(['department_id' => $department->id]);

        EventRegistration::factory()->departmentHeadReview()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'submitted_by_user_id' => $studentUser->id,
            'primary_supervisor_id' => $supervisor->id,
            'title' => 'Department Head Pending Registration',
        ]);

        $this->actingAs($headUser)
            ->get(route('approvals.department-head.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Approvals/DepartmentHead')
                ->has('registrations', 1)
                ->where('registrations.0.title', 'Department Head Pending Registration'));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    /**
     * @return array{0: User, 1: Department}
     */
    private function adminForDepartment(): array
    {
        $department = Department::factory()->create();
        $admin = $this->userWithRole(UserRoles::ADMIN_DEPARTEMEN);

        DepartmentAdmin::factory()->create([
            'department_id' => $department->id,
            'user_id' => $admin->id,
        ]);

        return [$admin, $department];
    }

    /**
     * @return array{0: User, 1: Student}
     */
    private function studentUser(?Department $department = null): array
    {
        $department ??= Department::factory()->create();
        $studyProgram = StudyProgram::factory()->create(['degree_level' => DegreeLevels::S1]);
        $user = $this->userWithRole(UserRoles::MAHASISWA);
        $student = Student::factory()->create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'study_program_id' => $studyProgram->id,
            'degree_level' => DegreeLevels::S1,
        ]);

        return [$user, $student];
    }

    /**
     * @return array{0: User, 1: Lecturer}
     */
    private function lecturerUser(string $role, Department $department): array
    {
        $user = $this->userWithRole($role);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $user->id,
            'department_id' => $department->id,
        ]);

        return [$user, $lecturer];
    }
}
