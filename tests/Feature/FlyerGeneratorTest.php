<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Flyer;
use App\Models\FlyerTemplate;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DegreeLevels;
use App\Support\EventStatuses;
use App\Support\FlyerStatuses;
use App\Support\UserRoles;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FlyerGeneratorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_super_admin_can_create_flyer_template(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);

        $response = $this->actingAs($superAdmin)->post(route('admin.flyer-templates.store'), [
            'name' => 'Template Seminar Dummy',
            'code' => 'template-seminar-dummy',
            'description' => 'Template dummy.',
            'layout_config' => '{"format":"portrait","accent":"emerald"}',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.flyer-templates.index'));
        $this->assertDatabaseHas('flyer_templates', [
            'code' => 'template-seminar-dummy',
            'created_by_user_id' => $superAdmin->id,
        ]);
    }

    public function test_admin_departemen_cannot_create_flyer_template(): void
    {
        [$admin] = $this->adminForDepartment();

        $this->actingAs($admin)->post(route('admin.flyer-templates.store'), [
            'name' => 'Template Tidak Boleh',
            'code' => 'template-tidak-boleh',
            'layout_config' => '{"format":"portrait"}',
            'is_active' => true,
        ])->assertForbidden();

        $this->assertDatabaseMissing('flyer_templates', [
            'code' => 'template-tidak-boleh',
        ]);
    }

    public function test_flyer_template_and_preview_pages_render_for_allowed_roles(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        FlyerTemplate::factory()->create([
            'name' => 'Template UI Dummy',
            'code' => 'template-ui-dummy',
            'created_by_user_id' => $superAdmin->id,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.flyer-templates.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/FlyerTemplates/Index')
                ->has('templates', 1)
                ->where('templates.0.code', 'template-ui-dummy'));

        $this->actingAs($superAdmin)
            ->get(route('admin.flyer-templates.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/FlyerTemplates/Create'));

        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->open()->create([
            'department_id' => $department->id,
            'mode' => 'hybrid',
            'location' => 'Ruang UI Dummy',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.events.flyer.show', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/Flyer')
                ->where('event.id', $event->id)
                ->where('event.mode', 'hybrid')
                ->where('event.location', 'Ruang UI Dummy'));

        $outsideDepartmentEvent = Event::factory()->open()->create();

        $this->actingAs($admin)
            ->get(route('admin.events.flyer.show', $outsideDepartmentEvent))
            ->assertForbidden();
    }

    public function test_admin_departemen_can_generate_flyer_for_own_department_event(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->open()->create(['department_id' => $department->id]);
        $template = FlyerTemplate::factory()->create(['created_by_user_id' => $admin->id]);

        $response = $this->actingAs($admin)->post(route('admin.events.flyer.generate', $event), [
            'flyer_template_id' => $template->id,
        ]);

        $response->assertRedirect(route('admin.events.flyer.show', $event));
        $this->assertDatabaseHas('flyers', [
            'event_id' => $event->id,
            'flyer_template_id' => $template->id,
            'generated_by_user_id' => $admin->id,
            'status' => FlyerStatuses::GENERATED,
        ]);
    }

    public function test_admin_departemen_cannot_generate_flyer_for_another_department_event(): void
    {
        [$admin] = $this->adminForDepartment();
        $otherDepartment = Department::factory()->create();
        $event = Event::factory()->open()->create(['department_id' => $otherDepartment->id]);
        $template = FlyerTemplate::factory()->create();

        $this->actingAs($admin)->post(route('admin.events.flyer.generate', $event), [
            'flyer_template_id' => $template->id,
        ])->assertForbidden();

        $this->assertDatabaseMissing('flyers', [
            'event_id' => $event->id,
        ]);
    }

    public function test_super_admin_can_generate_flyer_for_any_event(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $event = Event::factory()->published()->create();
        $template = FlyerTemplate::factory()->create(['created_by_user_id' => $superAdmin->id]);

        $this->actingAs($superAdmin)->post(route('admin.events.flyer.generate', $event), [
            'flyer_template_id' => $template->id,
        ])->assertRedirect(route('admin.events.flyer.show', $event));

        $this->assertDatabaseHas('flyers', [
            'event_id' => $event->id,
            'generated_by_user_id' => $superAdmin->id,
        ]);
    }

    public function test_flyer_content_snapshot_includes_event_title_and_department_without_zoom_link(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->open()->create([
            'department_id' => $department->id,
            'title' => 'Seminar Snapshot Dummy',
            'zoom_link' => 'https://zoom.example.test/secret-meeting',
        ]);
        $student = $this->studentForDepartment($department);
        EventRegistration::factory()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'submitted_by_user_id' => $student->user_id,
            'title' => 'Presentasi Snapshot Dummy',
        ]);

        $this->actingAs($admin)->post(route('admin.events.flyer.generate', $event));

        $flyer = Flyer::query()->firstOrFail();
        $snapshot = $flyer->content_snapshot;

        $this->assertSame('Seminar Snapshot Dummy', $snapshot['event']['title']);
        $this->assertSame($department->name, $snapshot['event']['department']);
        $this->assertSame('Presentasi Snapshot Dummy', $snapshot['registration']['presenters'][0]['presentation_title']);
        $this->assertStringNotContainsString('secret-meeting', json_encode($snapshot));
    }

    public function test_flyer_generation_does_not_require_attendance_or_logbook_modules(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->create([
            'department_id' => $department->id,
            'status' => EventStatuses::OPEN,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.events.flyer.generate', $event));

        $response->assertRedirect(route('admin.events.flyer.show', $event));
        $this->assertDatabaseCount('flyers', 1);
        $this->assertTrue(Schema::hasTable('attendance_sessions'));
        $this->assertDatabaseCount('attendance_sessions', 0);
        $this->assertTrue(Schema::hasTable('guidance_logs'));
        $this->assertDatabaseCount('guidance_logs', 0);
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

    private function studentForDepartment(Department $department): Student
    {
        $studyProgram = StudyProgram::factory()->create(['degree_level' => DegreeLevels::S1]);
        $studentUser = $this->userWithRole(UserRoles::MAHASISWA);

        return Student::factory()->create([
            'user_id' => $studentUser->id,
            'department_id' => $department->id,
            'study_program_id' => $studyProgram->id,
            'degree_level' => DegreeLevels::S1,
        ]);
    }
}
