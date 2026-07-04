<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\DepartmentHead;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\GuidanceLog;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\AttendanceRecordStatuses;
use App\Support\EventRegistrationStatuses;
use App\Support\EventStatuses;
use App\Support\GuidanceLogStatuses;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;
use App\Support\ZoomReportRowMatchStatuses;
use App\Support\ZoomReportStatuses;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ReportingExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RoleSeeder::class);
    }

    public function test_super_admin_can_open_reports_index(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);

        $this->actingAs($superAdmin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Reports/Index')
                ->has('summary'));
    }

    public function test_admin_departemen_can_open_reports_index(): void
    {
        [$admin] = $this->adminForDepartment();

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Reports/Index'));
    }

    public function test_mahasiswa_cannot_access_admin_reports(): void
    {
        $student = $this->userWithRole(UserRoles::MAHASISWA);

        $this->actingAs($student)
            ->get(route('admin.reports.index'))
            ->assertForbidden();
    }

    public function test_sivitas_viewer_cannot_access_admin_reports(): void
    {
        $viewer = $this->userWithRole(UserRoles::SIVITAS_VIEWER);

        $this->actingAs($viewer)
            ->get(route('admin.reports.index'))
            ->assertForbidden();
    }

    public function test_super_admin_event_report_includes_multiple_departments(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $pharmaceutics = Department::factory()->create(['name' => 'Departemen Farmasetika Dummy']);
        $biology = Department::factory()->create(['name' => 'Departemen Biologi Farmasi Dummy']);

        Event::factory()->published()->create([
            'department_id' => $pharmaceutics->id,
            'title' => 'Seminar Farmasetika Dummy',
        ]);
        Event::factory()->published()->create([
            'department_id' => $biology->id,
            'title' => 'Seminar Biologi Farmasi Dummy',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('admin.reports.events'))
            ->assertOk()
            ->assertSee('Seminar Farmasetika Dummy')
            ->assertSee('Seminar Biologi Farmasi Dummy');
    }

    public function test_admin_event_report_is_scoped_to_own_department(): void
    {
        [$admin, $department] = $this->adminForDepartment();
        Event::factory()->published()->create([
            'department_id' => $department->id,
            'title' => 'Seminar Departemen Sendiri Dummy',
        ]);
        Event::factory()->published()->create(['title' => 'Seminar Departemen Lain Dummy']);

        $this->actingAs($admin)
            ->get(route('admin.reports.events'))
            ->assertOk()
            ->assertSee('Seminar Departemen Sendiri Dummy')
            ->assertDontSee('Seminar Departemen Lain Dummy');
    }

    public function test_admin_cannot_export_another_department_data(): void
    {
        [$admin] = $this->adminForDepartment();
        $otherDepartment = Department::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.reports.events.export', ['department_id' => $otherDepartment->id]))
            ->assertForbidden();
    }

    public function test_kepala_departemen_event_report_is_scoped_to_own_department(): void
    {
        $department = Department::factory()->create();
        $head = $this->departmentHeadForDepartment($department);

        Event::factory()->published()->create([
            'department_id' => $department->id,
            'title' => 'Seminar Kadep Own Dummy',
        ]);
        Event::factory()->published()->create(['title' => 'Seminar Kadep Other Dummy']);

        $this->actingAs($head)
            ->get(route('admin.reports.events'))
            ->assertOk()
            ->assertSee('Seminar Kadep Own Dummy')
            ->assertDontSee('Seminar Kadep Other Dummy');
    }

    public function test_events_csv_response_contains_required_header(): void
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        Event::factory()->published()->create(['title' => 'CSV Event Dummy']);

        $response = $this->actingAs($superAdmin)->get(route('admin.reports.events.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            'event_id,title,department,event_type,schedule_type,mode,status,starts_at,ends_at,registration_count',
            $response->streamedContent(),
        );
    }

    public function test_registrations_csv_response_contains_required_header(): void
    {
        [$superAdmin, $department, $event, $student, $lecturer] = $this->reportFixture();
        EventRegistration::factory()->create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'primary_supervisor_id' => $lecturer->id,
            'title' => 'CSV Registration Dummy',
            'status' => EventRegistrationStatuses::SUBMITTED,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.reports.registrations.export'));

        $response->assertOk();
        $content = $response->streamedContent();
        $this->assertStringContainsString(
            'registration_id,event_title,department,student_number,student_name,degree_level,presentation_title,primary_supervisor,status,submitted_at',
            $content,
        );
        $this->assertStringContainsString($department->name, $content);
    }

    public function test_attendance_csv_response_contains_required_header(): void
    {
        [$superAdmin, , $event, $student] = $this->reportFixture();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        AttendanceRecord::factory()->create([
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'user_id' => $student->user_id,
            'student_id' => $student->id,
            'status' => AttendanceRecordStatuses::NEEDS_REVIEW,
            'location_valid' => false,
            'ip_valid' => true,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.reports.attendance.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            'attendance_record_id,event_title,department,user_name,student_number,check_in_at,check_out_at,status,location_valid,ip_valid',
            $response->streamedContent(),
        );
    }

    public function test_zoom_attendance_csv_response_contains_required_header(): void
    {
        [$superAdmin, , $event, $student] = $this->reportFixture();
        $session = AttendanceSession::factory()->open()->create(['event_id' => $event->id]);
        $record = AttendanceRecord::factory()->create([
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'user_id' => $student->user_id,
            'student_id' => $student->id,
            'status' => AttendanceRecordStatuses::VALID,
        ]);
        $report = ZoomAttendanceReport::query()->create([
            'event_id' => $event->id,
            'attendance_session_id' => $session->id,
            'uploaded_by_user_id' => $superAdmin->id,
            'original_filename' => 'dummy-zoom.csv',
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 1,
            'matched_rows' => 1,
            'unmatched_rows' => 0,
            'processed_at' => now(),
        ]);
        ZoomAttendanceReportRow::query()->create([
            'zoom_attendance_report_id' => $report->id,
            'attendance_session_id' => $session->id,
            'event_id' => $event->id,
            'name' => 'Zoom CSV Dummy',
            'email' => $student->email,
            'duration_minutes' => 65,
            'matched_user_id' => $student->user_id,
            'matched_student_id' => $student->id,
            'match_status' => ZoomReportRowMatchStatuses::MATCHED,
            'attendance_record_id' => $record->id,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.reports.zoom-attendance.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            'report_row_id,event_title,department,name,email,duration_minutes,match_status,attendance_record_status',
            $response->streamedContent(),
        );
    }

    public function test_guidance_logs_csv_response_contains_required_header(): void
    {
        [$superAdmin, , , $student, $lecturer] = $this->reportFixture();
        StudentSupervisor::factory()->create([
            'student_id' => $student->id,
            'lecturer_id' => $lecturer->id,
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'is_active' => true,
        ]);
        GuidanceLog::factory()->submitted()->create([
            'student_id' => $student->id,
            'created_by_user_id' => $student->user_id,
            'topic' => 'CSV Guidance Dummy',
            'status' => GuidanceLogStatuses::SUBMITTED,
        ]);

        $response = $this->actingAs($superAdmin)->get(route('admin.reports.guidance-logs.export'));

        $response->assertOk();
        $this->assertStringContainsString(
            'guidance_log_id,student_number,student_name,department,degree_level,topic,meeting_date,meeting_mode,deadline,status,reviewed_at',
            $response->streamedContent(),
        );
    }

    public function test_all_csv_exports_return_downloadable_csv_responses(): void
    {
        [$superAdmin] = $this->reportFixture();

        foreach ([
            route('admin.reports.events.export'),
            route('admin.reports.registrations.export'),
            route('admin.reports.attendance.export'),
            route('admin.reports.zoom-attendance.export'),
            route('admin.reports.guidance-logs.export'),
        ] as $exportRoute) {
            $response = $this->actingAs($superAdmin)->get($exportRoute);

            $response->assertOk();
            $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
            $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
        }
    }

    public function test_admin_csv_exports_do_not_leak_other_department_data(): void
    {
        [$admin, $ownDepartment] = $this->adminForDepartment();
        $otherDepartment = Department::factory()->create(['name' => 'Departemen Leakage Other Dummy']);

        $ownEvent = Event::factory()->published()->create([
            'department_id' => $ownDepartment->id,
            'title' => 'Own Department Export Event Dummy',
        ]);
        $otherEvent = Event::factory()->published()->create([
            'department_id' => $otherDepartment->id,
            'title' => 'Other Department Export Event Dummy',
        ]);

        $ownStudentUser = $this->userWithRole(UserRoles::MAHASISWA);
        $ownStudent = Student::factory()->create([
            'user_id' => $ownStudentUser->id,
            'department_id' => $ownDepartment->id,
            'student_number' => 'OWN-EXPORT-001',
            'name' => 'Own Department Export Student',
            'email' => $ownStudentUser->email,
        ]);
        $otherStudentUser = $this->userWithRole(UserRoles::MAHASISWA);
        $otherStudent = Student::factory()->create([
            'user_id' => $otherStudentUser->id,
            'department_id' => $otherDepartment->id,
            'student_number' => 'OTHER-EXPORT-001',
            'name' => 'Other Department Export Student',
            'email' => $otherStudentUser->email,
        ]);

        $ownLecturer = Lecturer::factory()->create(['department_id' => $ownDepartment->id]);
        $otherLecturer = Lecturer::factory()->create(['department_id' => $otherDepartment->id]);

        EventRegistration::factory()->create([
            'event_id' => $ownEvent->id,
            'student_id' => $ownStudent->id,
            'primary_supervisor_id' => $ownLecturer->id,
            'title' => 'Own Registration Export Dummy',
        ]);
        EventRegistration::factory()->create([
            'event_id' => $otherEvent->id,
            'student_id' => $otherStudent->id,
            'primary_supervisor_id' => $otherLecturer->id,
            'title' => 'Other Registration Export Dummy',
        ]);

        $ownSession = AttendanceSession::factory()->open()->create(['event_id' => $ownEvent->id]);
        $otherSession = AttendanceSession::factory()->open()->create(['event_id' => $otherEvent->id]);
        $ownRecord = AttendanceRecord::factory()->create([
            'attendance_session_id' => $ownSession->id,
            'event_id' => $ownEvent->id,
            'user_id' => $ownStudentUser->id,
            'student_id' => $ownStudent->id,
        ]);
        $otherRecord = AttendanceRecord::factory()->create([
            'attendance_session_id' => $otherSession->id,
            'event_id' => $otherEvent->id,
            'user_id' => $otherStudentUser->id,
            'student_id' => $otherStudent->id,
        ]);

        $ownReport = ZoomAttendanceReport::query()->create([
            'event_id' => $ownEvent->id,
            'attendance_session_id' => $ownSession->id,
            'uploaded_by_user_id' => $admin->id,
            'original_filename' => 'own-export.csv',
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 1,
            'matched_rows' => 1,
            'unmatched_rows' => 0,
        ]);
        $otherReport = ZoomAttendanceReport::query()->create([
            'event_id' => $otherEvent->id,
            'attendance_session_id' => $otherSession->id,
            'uploaded_by_user_id' => $admin->id,
            'original_filename' => 'other-export.csv',
            'status' => ZoomReportStatuses::PROCESSED,
            'total_rows' => 1,
            'matched_rows' => 1,
            'unmatched_rows' => 0,
        ]);
        ZoomAttendanceReportRow::query()->create([
            'zoom_attendance_report_id' => $ownReport->id,
            'attendance_session_id' => $ownSession->id,
            'event_id' => $ownEvent->id,
            'name' => 'Own Zoom Export Dummy',
            'email' => 'own.zoom.export@example.test',
            'duration_minutes' => 60,
            'match_status' => ZoomReportRowMatchStatuses::MATCHED,
            'attendance_record_id' => $ownRecord->id,
        ]);
        ZoomAttendanceReportRow::query()->create([
            'zoom_attendance_report_id' => $otherReport->id,
            'attendance_session_id' => $otherSession->id,
            'event_id' => $otherEvent->id,
            'name' => 'Other Zoom Export Dummy',
            'email' => 'other.zoom.export@example.test',
            'duration_minutes' => 60,
            'match_status' => ZoomReportRowMatchStatuses::MATCHED,
            'attendance_record_id' => $otherRecord->id,
        ]);

        GuidanceLog::factory()->submitted()->create([
            'student_id' => $ownStudent->id,
            'created_by_user_id' => $ownStudentUser->id,
            'topic' => 'Own Guidance Export Dummy',
        ]);
        GuidanceLog::factory()->submitted()->create([
            'student_id' => $otherStudent->id,
            'created_by_user_id' => $otherStudentUser->id,
            'topic' => 'Other Guidance Export Dummy',
        ]);

        $expectations = [
            route('admin.reports.events.export') => ['Own Department Export Event Dummy', 'Other Department Export Event Dummy'],
            route('admin.reports.registrations.export') => ['Own Registration Export Dummy', 'Other Registration Export Dummy'],
            route('admin.reports.attendance.export') => ['OWN-EXPORT-001', 'OTHER-EXPORT-001'],
            route('admin.reports.zoom-attendance.export') => ['Own Zoom Export Dummy', 'Other Zoom Export Dummy'],
            route('admin.reports.guidance-logs.export') => ['Own Guidance Export Dummy', 'Other Guidance Export Dummy'],
        ];

        foreach ($expectations as $exportRoute => [$ownText, $otherText]) {
            $content = $this->actingAs($admin)->get($exportRoute)->streamedContent();

            $this->assertStringContainsString($ownText, $content);
            $this->assertStringNotContainsString($otherText, $content);
        }
    }

    public function test_kepala_departemen_csv_exports_do_not_leak_other_department_data(): void
    {
        $department = Department::factory()->create();
        $head = $this->departmentHeadForDepartment($department);

        Event::factory()->published()->create([
            'department_id' => $department->id,
            'title' => 'Kadep Own Export Event Dummy',
        ]);
        Event::factory()->published()->create([
            'title' => 'Kadep Other Export Event Dummy',
        ]);

        $content = $this->actingAs($head)
            ->get(route('admin.reports.events.export'))
            ->streamedContent();

        $this->assertStringContainsString('Kadep Own Export Event Dummy', $content);
        $this->assertStringNotContainsString('Kadep Other Export Event Dummy', $content);
    }

    public function test_report_filters_do_not_break_pages(): void
    {
        [$superAdmin, $department, $event, $student, $lecturer] = $this->reportFixture();

        $routes = [
            route('admin.reports.events', [
                'department_id' => $department->id,
                'status' => EventStatuses::PUBLISHED,
                'date_from' => '2026-07-01',
                'date_to' => '2026-07-31',
            ]),
            route('admin.reports.registrations', [
                'department_id' => $department->id,
                'event_id' => $event->id,
                'status' => EventRegistrationStatuses::SUBMITTED,
            ]),
            route('admin.reports.attendance', [
                'department_id' => $department->id,
                'event_id' => $event->id,
                'status' => AttendanceRecordStatuses::NEEDS_REVIEW,
            ]),
            route('admin.reports.zoom-attendance', [
                'department_id' => $department->id,
                'event_id' => $event->id,
                'match_status' => ZoomReportRowMatchStatuses::MATCHED,
            ]),
            route('admin.reports.guidance-logs', [
                'department_id' => $department->id,
                'student_id' => $student->id,
                'supervisor_id' => $lecturer->id,
                'status' => GuidanceLogStatuses::SUBMITTED,
            ]),
        ];

        foreach ($routes as $route) {
            $this->actingAs($superAdmin)->get($route)->assertOk();
        }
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
        ]);

        DepartmentHead::factory()->create([
            'department_id' => $department->id,
            'lecturer_id' => $lecturer->id,
            'is_active' => true,
        ]);

        return $head;
    }

    /**
     * @return array{0: User, 1: Department, 2: Event, 3: Student, 4: Lecturer}
     */
    private function reportFixture(): array
    {
        $superAdmin = $this->userWithRole(UserRoles::SUPER_ADMIN_FAKULTAS);
        $department = Department::factory()->create(['name' => 'Departemen Report Dummy']);
        $event = Event::factory()->published()->create([
            'department_id' => $department->id,
            'title' => 'Report Event Dummy',
            'starts_at' => '2026-07-15 09:00:00',
            'ends_at' => '2026-07-15 11:00:00',
        ]);

        $studentUser = $this->userWithRole(UserRoles::MAHASISWA);
        $student = Student::factory()->create([
            'user_id' => $studentUser->id,
            'department_id' => $department->id,
            'email' => $studentUser->email,
            'name' => $studentUser->name,
        ]);

        $lecturerUser = $this->userWithRole(UserRoles::PEMBIMBING);
        $lecturer = Lecturer::factory()->create([
            'user_id' => $lecturerUser->id,
            'department_id' => $department->id,
            'name' => $lecturerUser->name,
        ]);

        return [$superAdmin, $department, $event, $student, $lecturer];
    }
}
