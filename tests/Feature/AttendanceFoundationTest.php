<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\Event;
use App\Models\User;
use App\Support\AttendanceRecordStatuses;
use App\Support\AttendanceSessionStatuses;
use App\Support\UserRoles;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AttendanceFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_super_admin_can_create_attendance_session_for_any_published_event(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $event = Event::factory()->published()->create();

        $response = $this->actingAs($superAdmin)->post(route('admin.events.attendance.sessions.store', $event), [
            'title' => 'Presensi Seminar Dummy',
            'opens_at' => now()->subMinutes(10)->format('Y-m-d H:i:s'),
            'closes_at' => now()->addHour()->format('Y-m-d H:i:s'),
            'require_location' => true,
            'latitude' => -6.9175000,
            'longitude' => 107.6191000,
            'radius_meters' => 250,
        ]);

        $response->assertRedirect(route('admin.events.attendance.show', $event));
        $session = AttendanceSession::query()->firstOrFail();

        $this->assertSame($event->id, $session->event_id);
        $this->assertSame($superAdmin->id, $session->created_by_user_id);
        $this->assertNotNull($session->token);
        $this->assertNotNull($session->token_expires_at);
    }

    public function test_admin_departemen_can_create_attendance_session_only_for_own_department(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $ownEvent = Event::factory()->published()->create(['department_id' => $department->id]);
        $otherEvent = Event::factory()->published()->create();

        $this->actingAs($admin)->post(route('admin.events.attendance.sessions.store', $ownEvent), [
            'title' => 'Presensi Departemen Sendiri',
        ])->assertRedirect(route('admin.events.attendance.show', $ownEvent));

        $this->actingAs($admin)->post(route('admin.events.attendance.sessions.store', $otherEvent), [
            'title' => 'Presensi Departemen Lain',
        ])->assertForbidden();

        $this->assertDatabaseHas('attendance_sessions', [
            'event_id' => $ownEvent->id,
            'created_by_user_id' => $admin->id,
        ]);
        $this->assertDatabaseMissing('attendance_sessions', [
            'event_id' => $otherEvent->id,
            'title' => 'Presensi Departemen Lain',
        ]);
    }

    public function test_attendance_pages_render_for_allowed_users(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->published()->create(['department_id' => $department->id]);
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);

        $this->actingAs($admin)
            ->get(route('admin.events.attendance.show', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/Attendance')
                ->where('event.id', $event->id)
                ->where('currentSession.id', $session->id));

        $this->actingAs($viewer)
            ->get(route('events.attendance.show', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Events/Attendance')
                ->where('event.id', $event->id)
                ->where('session.id', $session->id));
    }

    public function test_guest_cannot_check_in(): void
    {
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);

        $this->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ])->assertRedirect(route('login'));
    }

    public function test_user_can_check_in_with_valid_token(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);

        $response = $this->actingAs($user)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ]);

        $response->assertRedirect(route('events.attendance.show', $event));
        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => AttendanceRecordStatuses::CHECKED_IN,
        ]);
    }

    public function test_user_cannot_check_in_with_invalid_or_expired_token(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $invalidTokenSession = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        $expiredTokenSession = AttendanceSession::factory()->open()->create([
            'event_id' => $event->id,
            'token_expires_at' => now()->subMinute(),
        ]);

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $invalidTokenSession), [
            'token' => 'WRONGTOKEN',
        ])->assertSessionHasErrors('token');

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $expiredTokenSession), [
            'token' => $expiredTokenSession->token,
        ])->assertSessionHasErrors('token');

        $this->assertDatabaseCount('attendance_records', 0);
    }

    public function test_user_cannot_check_in_to_closed_session(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->closed()->create(['event_id' => $event->id]);

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ])->assertSessionHasErrors('attendance_session');

        $this->assertDatabaseCount('attendance_records', 0);
    }

    public function test_user_cannot_check_in_twice_for_same_session(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ])->assertRedirect(route('events.attendance.show', $event));

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ])->assertSessionHasErrors('attendance_record');

        $this->assertDatabaseCount('attendance_records', 1);
    }

    public function test_user_can_check_out_after_check_in(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);

        $this->actingAs($user)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ]);

        $response = $this->actingAs($user)->post(route('attendance-sessions.check-out', $session));

        $response->assertRedirect(route('events.attendance.show', $event));
        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'user_id' => $user->id,
            'status' => AttendanceRecordStatuses::CHECKED_OUT,
        ]);
        $this->assertNotNull(AttendanceRecord::query()->firstOrFail()->check_out_at);
    }

    public function test_location_validation_marks_valid_and_needs_review_records(): void
    {
        $validUser = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $missingLocationUser = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create([
            'event_id' => $event->id,
            'require_location' => true,
            'latitude' => -6.9175000,
            'longitude' => 107.6191000,
            'radius_meters' => 250,
        ]);

        $this->actingAs($validUser)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
            'latitude' => -6.9175200,
            'longitude' => 107.6191200,
        ]);

        $this->actingAs($missingLocationUser)->post(route('attendance-sessions.check-in', $session), [
            'token' => $session->token,
        ]);

        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'user_id' => $validUser->id,
            'location_valid' => true,
            'status' => AttendanceRecordStatuses::CHECKED_IN,
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'user_id' => $missingLocationUser->id,
            'location_valid' => false,
            'status' => AttendanceRecordStatuses::NEEDS_REVIEW,
        ]);
    }

    public function test_ip_validation_accepts_allowed_ip_ranges(): void
    {
        $user = $this->userWithRole(UserRoles::SIVITAS_VIEWER);
        $event = Event::factory()->published()->create();
        $session = AttendanceSession::factory()->open()->create([
            'event_id' => $event->id,
            'require_ip' => true,
            'allowed_ip_ranges' => ['10.10.0.0/16', '127.0.0.1'],
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '10.10.25.8'])
            ->actingAs($user)
            ->post(route('attendance-sessions.check-in', $session), [
                'token' => $session->token,
            ])->assertRedirect(route('events.attendance.show', $event));

        $this->assertDatabaseHas('attendance_records', [
            'attendance_session_id' => $session->id,
            'user_id' => $user->id,
            'ip_valid' => true,
            'status' => AttendanceRecordStatuses::CHECKED_IN,
        ]);
    }

    public function test_admin_review_is_scoped_by_department_and_audited(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        [$otherAdmin] = $this->adminForDepartment();
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $event = Event::factory()->published()->create(['department_id' => $department->id]);
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        $record = AttendanceRecord::factory()->create([
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'status' => AttendanceRecordStatuses::NEEDS_REVIEW,
        ]);

        $this->actingAs($admin)->post(route('admin.attendance-records.review', $record), [
            'status' => AttendanceRecordStatuses::MANUAL_VALID,
            'review_notes' => 'Lokasi diverifikasi manual.',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendance_records', [
            'id' => $record->id,
            'status' => AttendanceRecordStatuses::MANUAL_VALID,
            'reviewed_by_user_id' => $admin->id,
            'review_notes' => 'Lokasi diverifikasi manual.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => AttendanceRecord::class,
            'auditable_id' => $record->id,
            'action' => 'attendance_record.reviewed',
            'user_id' => $admin->id,
        ]);

        $this->actingAs($otherAdmin)->post(route('admin.attendance-records.review', $record), [
            'status' => AttendanceRecordStatuses::VALID,
            'review_notes' => 'Tidak boleh lintas departemen.',
        ])->assertForbidden();

        $this->actingAs($superAdmin)->post(route('admin.attendance-records.review', $record), [
            'status' => AttendanceRecordStatuses::INVALID,
            'review_notes' => 'Validasi ulang oleh super admin.',
        ])->assertRedirect();

        $this->assertDatabaseHas('attendance_records', [
            'id' => $record->id,
            'status' => AttendanceRecordStatuses::INVALID,
            'reviewed_by_user_id' => $superAdmin->id,
        ]);
        $this->assertSame(2, AuditLog::query()->where('auditable_id', $record->id)->count());
    }

    public function test_admin_can_open_close_and_rotate_session_token(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->published()->create(['department_id' => $department->id]);
        $session = AttendanceSession::factory()->create([
            'event_id' => $event->id,
            'created_by_user_id' => $admin->id,
            'status' => AttendanceSessionStatuses::DRAFT,
        ]);
        $oldToken = $session->token;

        $this->actingAs($admin)
            ->post(route('admin.attendance-sessions.open', $session))
            ->assertRedirect();
        $this->assertSame(AttendanceSessionStatuses::OPEN, $session->refresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.attendance-sessions.rotate-token', $session))
            ->assertRedirect();
        $this->assertNotSame($oldToken, $session->refresh()->token);

        $this->actingAs($admin)
            ->post(route('admin.attendance-sessions.close', $session))
            ->assertRedirect();
        $this->assertSame(AttendanceSessionStatuses::CLOSED, $session->refresh()->status);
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

}
