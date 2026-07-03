<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\Event;
use App\Models\Student;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\AttendanceRecordStatuses;
use App\Support\EventModes;
use App\Support\UserRoles;
use App\Support\ZoomReportRowMatchStatuses;
use App\Support\ZoomReportStatuses;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ZoomAttendanceReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
        Storage::fake('local');
    }

    public function test_super_admin_can_upload_zoom_report_for_any_online_or_hybrid_event(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $event = Event::factory()->published()->create(['mode' => EventModes::ONLINE]);

        $response = $this->actingAs($superAdmin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Dummy Participant', 'dummy.participant@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ]);

        $response->assertRedirect(route('admin.events.zoom-report.show', $event));
        $this->assertDatabaseHas('zoom_attendance_reports', [
            'event_id' => $event->id,
            'uploaded_by_user_id' => $superAdmin->id,
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 1,
        ]);
    }

    public function test_admin_departemen_can_upload_zoom_report_only_for_own_department(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $ownEvent = Event::factory()->published()->create([
            'department_id' => $department->id,
            'mode' => EventModes::HYBRID,
        ]);
        $otherEvent = Event::factory()->published()->create(['mode' => EventModes::ONLINE]);

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $ownEvent), [
            'report' => $this->csvUpload($this->csvRows([
                ['Own Participant', 'own.participant@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ])->assertRedirect(route('admin.events.zoom-report.show', $ownEvent));

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $otherEvent), [
            'report' => $this->csvUpload($this->csvRows([
                ['Other Participant', 'other.participant@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ])->assertForbidden();

        $this->assertDatabaseHas('zoom_attendance_reports', ['event_id' => $ownEvent->id]);
        $this->assertDatabaseMissing('zoom_attendance_reports', ['event_id' => $otherEvent->id]);
    }

    public function test_zoom_report_upload_is_rejected_for_offline_only_event(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = Event::factory()->published()->create([
            'department_id' => $department->id,
            'mode' => EventModes::OFFLINE,
        ]);

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Offline Participant', 'offline.participant@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ])->assertForbidden();

        $this->assertDatabaseCount('zoom_attendance_reports', 0);
    }

    public function test_csv_report_is_parsed_matched_by_email_and_combines_duration(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = $this->onlineEvent($department);
        $validUser = $this->studentUserForDepartment($department, 'valid.duration@example.test');
        $shortUser = $this->studentUserForDepartment($department, 'short.duration@example.test');

        $response = $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Valid Duration', $validUser->email, '2026-07-03 09:00:00', '2026-07-03 09:45:00', 45],
                ['Valid Duration', $validUser->email, '2026-07-03 09:50:00', '2026-07-03 10:35:00', 45],
                ['Short Duration', $shortUser->email, '2026-07-03 09:00:00', '2026-07-03 09:30:00', 30],
                ['Unknown Participant', 'unknown.zoom@example.test', '2026-07-03 09:00:00', '2026-07-03 10:30:00', 90],
            ])),
        ]);

        $response->assertRedirect(route('admin.events.zoom-report.show', $event));
        $this->assertDatabaseHas('zoom_attendance_reports', [
            'event_id' => $event->id,
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 4,
            'matched_rows' => 3,
            'unmatched_rows' => 1,
        ]);
        $this->assertDatabaseHas('zoom_attendance_report_rows', [
            'email' => $validUser->email,
            'match_status' => ZoomReportRowMatchStatuses::MATCHED,
        ]);
        $this->assertDatabaseHas('zoom_attendance_report_rows', [
            'email' => 'unknown.zoom@example.test',
            'match_status' => ZoomReportRowMatchStatuses::UNMATCHED,
            'attendance_record_id' => null,
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'event_id' => $event->id,
            'user_id' => $validUser->id,
            'status' => AttendanceRecordStatuses::VALID,
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'event_id' => $event->id,
            'user_id' => $shortUser->id,
            'status' => AttendanceRecordStatuses::NEEDS_REVIEW,
        ]);
        $this->assertSame(2, AttendanceRecord::query()->where('event_id', $event->id)->count());
    }

    public function test_zoom_report_page_renders_latest_summary_and_rows(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = $this->onlineEvent($department);

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Unknown Participant', 'unknown.page@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.events.zoom-report.show', $event))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/ZoomReport')
                ->where('event.id', $event->id)
                ->where('latestReport.total_rows', 1)
                ->where('latestReport.rows.0.email', 'unknown.page@example.test'));
    }

    public function test_admin_departemen_can_open_zoom_report_page_only_for_own_online_or_hybrid_event(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $ownEvent = $this->onlineEvent($department);
        $otherEvent = Event::factory()->published()->create(['mode' => EventModes::ONLINE]);
        $offlineEvent = Event::factory()->published()->create([
            'department_id' => $department->id,
            'mode' => EventModes::OFFLINE,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.events.zoom-report.show', $ownEvent))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Events/ZoomReport')
                ->where('event.id', $ownEvent->id));

        $this->actingAs($admin)
            ->get(route('admin.events.zoom-report.show', $otherEvent))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.events.zoom-report.show', $offlineEvent))
            ->assertForbidden();
    }

    public function test_admin_can_manually_match_unmatched_zoom_row_and_it_is_audited(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = $this->onlineEvent($department);
        $matchedUser = $this->studentUserForDepartment($department, 'manual.match@example.test');

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Manual Candidate', 'unknown.manual@example.test', '2026-07-03 09:00:00', '2026-07-03 10:30:00', 90],
            ])),
        ]);
        $row = ZoomAttendanceReportRow::query()->firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.zoom-report-rows.match', $row), [
            'user_id' => $matchedUser->id,
            'notes' => 'Matched after checking participant identity.',
        ]);

        $response->assertRedirect(route('admin.events.zoom-report.show', $event));
        $this->assertDatabaseHas('zoom_attendance_report_rows', [
            'id' => $row->id,
            'matched_user_id' => $matchedUser->id,
            'match_status' => ZoomReportRowMatchStatuses::MANUALLY_MATCHED,
        ]);
        $this->assertDatabaseHas('attendance_records', [
            'event_id' => $event->id,
            'user_id' => $matchedUser->id,
            'status' => AttendanceRecordStatuses::VALID,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => ZoomAttendanceReportRow::class,
            'auditable_id' => $row->id,
            'user_id' => $admin->id,
            'action' => 'zoom_report_row.manually_matched',
        ]);

        $report = ZoomAttendanceReport::query()->firstOrFail();
        $this->assertSame(1, $report->matched_rows);
        $this->assertSame(0, $report->unmatched_rows);
    }

    public function test_admin_can_ignore_unmatched_zoom_row_and_it_is_audited(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        $event = $this->onlineEvent($department);

        $this->actingAs($admin)->post(route('admin.events.zoom-report.store', $event), [
            'report' => $this->csvUpload($this->csvRows([
                ['Ignored Candidate', 'ignored.zoom@example.test', '2026-07-03 09:00:00', '2026-07-03 10:00:00', 60],
            ])),
        ]);
        $row = ZoomAttendanceReportRow::query()->firstOrFail();

        $this->actingAs($admin)->post(route('admin.zoom-report-rows.ignore', $row), [
            'notes' => 'Not a civitas participant.',
        ])->assertRedirect(route('admin.events.zoom-report.show', $event));

        $this->assertDatabaseHas('zoom_attendance_report_rows', [
            'id' => $row->id,
            'match_status' => ZoomReportRowMatchStatuses::IGNORED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => ZoomAttendanceReportRow::class,
            'auditable_id' => $row->id,
            'user_id' => $admin->id,
            'action' => 'zoom_report_row.ignored',
        ]);
    }

    private function userWithRole(string $role, ?string $email = null): User
    {
        $user = User::factory()->create($email ? ['email' => $email] : []);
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

    private function studentUserForDepartment(Department $department, string $email): User
    {
        $user = $this->userWithRole(UserRoles::MAHASISWA, $email);
        Student::factory()->create([
            'user_id' => $user->id,
            'department_id' => $department->id,
            'email' => $email,
        ]);

        return $user;
    }

    private function onlineEvent(Department $department): Event
    {
        return Event::factory()->published()->create([
            'department_id' => $department->id,
            'mode' => EventModes::ONLINE,
            'starts_at' => '2026-07-03 09:00:00',
            'ends_at' => '2026-07-03 11:00:00',
        ]);
    }

    /**
     * @param array<int, array{0: string, 1: string, 2: string, 3: string, 4: int}> $rows
     */
    private function csvRows(array $rows): string
    {
        $csv = "Name,User Email,Join Time,Leave Time,Duration (Minutes)\n";

        foreach ($rows as $row) {
            $csv .= implode(',', $row)."\n";
        }

        return $csv;
    }

    private function csvUpload(string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'zoom-report-');
        file_put_contents($path, $content);

        return new UploadedFile($path, 'zoom-report.csv', 'text/csv', null, true);
    }
}
