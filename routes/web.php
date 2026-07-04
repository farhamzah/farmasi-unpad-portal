<?php

use App\Http\Controllers\Admin\AttendanceRecordReviewController;
use App\Http\Controllers\Admin\AttendanceSessionController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\EventAttendanceController as AdminEventAttendanceController;
use App\Http\Controllers\Admin\EventFlyerController;
use App\Http\Controllers\Admin\EventZoomReportController;
use App\Http\Controllers\Admin\FlyerTemplateController;
use App\Http\Controllers\Admin\GuidanceLogController as AdminGuidanceLogController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReportExportController;
use App\Http\Controllers\Admin\ZoomReportRowController;
use App\Http\Controllers\Approval\DepartmentHeadApprovalController;
use App\Http\Controllers\Approval\SupervisorApprovalController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\GuidanceLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Supervisor\GuidanceLogController as SupervisorGuidanceLogController;
use App\Models\Department;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Support\OperationalReports;
use App\Support\UserRoles;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user()->load('roles');
    $workflowLinks = [
        [
            'label' => 'Published events',
            'routeName' => 'events.index',
            'description' => 'Browse events visible to authenticated civitas users.',
        ],
    ];

    if ($user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])) {
        $workflowLinks[] = [
            'label' => 'Admin events',
            'routeName' => 'admin.events.index',
            'description' => 'Create and manage events for your department scope.',
        ];
    }

    if ($user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN, UserRoles::KEPALA_DEPARTEMEN])) {
        $workflowLinks[] = [
            'label' => 'Operational reports',
            'routeName' => 'admin.reports.index',
            'description' => 'Review operational recaps and export scoped CSV reports.',
        ];
    }

    if ($user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
        $workflowLinks[] = [
            'label' => 'Flyer templates',
            'routeName' => 'admin.flyer-templates.index',
            'description' => 'Manage reusable faculty-style flyer templates.',
        ];
    }

    if ($user->hasRole(UserRoles::PEMBIMBING)) {
        $workflowLinks[] = [
            'label' => 'Supervisor approvals',
            'routeName' => 'approvals.supervisor.index',
            'description' => 'Review submitted registrations from supervised students.',
        ];
        $workflowLinks[] = [
            'label' => 'Guidance reviews',
            'routeName' => 'supervisor.guidance-logs.index',
            'description' => 'Review and comment on supervisee guidance logbooks.',
        ];
    }

    if ($user->hasRole(UserRoles::KEPALA_DEPARTEMEN)) {
        $workflowLinks[] = [
            'label' => 'Department head approvals',
            'routeName' => 'approvals.department-head.index',
            'description' => 'Complete final department review for registrations.',
        ];
        $workflowLinks[] = [
            'label' => 'Department guidance logs',
            'routeName' => 'admin.guidance-logs.index',
            'description' => 'View guidance logbooks in your department scope.',
        ];
    }

    if ($user->hasRole(UserRoles::MAHASISWA)) {
        $workflowLinks[] = [
            'label' => 'My guidance logbook',
            'routeName' => 'guidance-logs.index',
            'description' => 'Create, submit, and track your supervision logbook.',
        ];
    }

    if ($user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])) {
        $workflowLinks[] = [
            'label' => 'Guidance log overview',
            'routeName' => 'admin.guidance-logs.index',
            'description' => 'Read guidance logs within your department scope.',
        ];
    }

    return Inertia::render('Dashboard', [
        'masterData' => [
            'roles' => Role::query()->count(),
            'departments' => Department::query()->count(),
            'studyPrograms' => StudyProgram::query()->count(),
            'lecturers' => Lecturer::query()->count(),
            'students' => Student::query()->count(),
            'events' => Event::query()->count(),
            'registrations' => EventRegistration::query()->count(),
        ],
        'userRoles' => $user->roles
            ->map(fn (Role $role) => [
                'code' => $role->code,
                'name' => $role->name,
            ])
            ->values(),
        'manageableDepartmentIds' => $user->manageableDepartmentIds(),
        'reportSummary' => $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN, UserRoles::KEPALA_DEPARTEMEN])
            ? OperationalReports::summary($user)
            : null,
        'workflowLinks' => $workflowLinks,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/attendance', [EventAttendanceController::class, 'show'])->name('events.attendance.show');
    Route::get('/events/{event}/register', [EventRegistrationController::class, 'create'])->name('events.register.create');
    Route::post('/events/{event}/register', [EventRegistrationController::class, 'store'])->name('events.register.store');
    Route::post('/attendance-sessions/{session}/check-in', [EventAttendanceController::class, 'checkIn'])->name('attendance-sessions.check-in');
    Route::post('/attendance-sessions/{session}/check-out', [EventAttendanceController::class, 'checkOut'])->name('attendance-sessions.check-out');

    Route::get('/guidance-logs', [GuidanceLogController::class, 'index'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.index');
    Route::get('/guidance-logs/create', [GuidanceLogController::class, 'create'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.create');
    Route::post('/guidance-logs', [GuidanceLogController::class, 'store'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.store');
    Route::get('/guidance-logs/{guidanceLog}', [GuidanceLogController::class, 'show'])
        ->name('guidance-logs.show');
    Route::get('/guidance-logs/{guidanceLog}/edit', [GuidanceLogController::class, 'edit'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.edit');
    Route::put('/guidance-logs/{guidanceLog}', [GuidanceLogController::class, 'update'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.update');
    Route::post('/guidance-logs/{guidanceLog}/submit', [GuidanceLogController::class, 'submit'])
        ->middleware('role:mahasiswa')
        ->name('guidance-logs.submit');

    Route::get('/admin/events', [AdminEventController::class, 'index'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.index');
    Route::get('/admin/events/create', [AdminEventController::class, 'create'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.create');
    Route::post('/admin/events', [AdminEventController::class, 'store'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.store');
    Route::get('/admin/events/{event}/flyer', [EventFlyerController::class, 'show'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.flyer.show');
    Route::post('/admin/events/{event}/flyer/generate', [EventFlyerController::class, 'generate'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.flyer.generate');
    Route::get('/admin/events/{event}/attendance', [AdminEventAttendanceController::class, 'show'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.attendance.show');
    Route::post('/admin/events/{event}/attendance/sessions', [AdminEventAttendanceController::class, 'store'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.attendance.sessions.store');
    Route::get('/admin/events/{event}/zoom-report', [EventZoomReportController::class, 'show'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.zoom-report.show');
    Route::post('/admin/events/{event}/zoom-report', [EventZoomReportController::class, 'store'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.events.zoom-report.store');
    Route::post('/admin/attendance-sessions/{session}/open', [AttendanceSessionController::class, 'open'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.attendance-sessions.open');
    Route::post('/admin/attendance-sessions/{session}/close', [AttendanceSessionController::class, 'close'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.attendance-sessions.close');
    Route::post('/admin/attendance-sessions/{session}/rotate-token', [AttendanceSessionController::class, 'rotateToken'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.attendance-sessions.rotate-token');
    Route::post('/admin/attendance-records/{record}/review', [AttendanceRecordReviewController::class, 'store'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.attendance-records.review');
    Route::post('/admin/zoom-report-rows/{row}/match', [ZoomReportRowController::class, 'match'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.zoom-report-rows.match');
    Route::post('/admin/zoom-report-rows/{row}/ignore', [ZoomReportRowController::class, 'ignore'])
        ->middleware('role:super_admin_fakultas,admin_departemen')
        ->name('admin.zoom-report-rows.ignore');

    Route::prefix('/admin/reports')
        ->middleware('role:super_admin_fakultas,admin_departemen,kepala_departemen')
        ->name('admin.reports.')
        ->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/events', [ReportController::class, 'events'])->name('events');
            Route::get('/events/export', [ReportExportController::class, 'events'])->name('events.export');
            Route::get('/registrations', [ReportController::class, 'registrations'])->name('registrations');
            Route::get('/registrations/export', [ReportExportController::class, 'registrations'])->name('registrations.export');
            Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
            Route::get('/attendance/export', [ReportExportController::class, 'attendance'])->name('attendance.export');
            Route::get('/zoom-attendance', [ReportController::class, 'zoomAttendance'])->name('zoom-attendance');
            Route::get('/zoom-attendance/export', [ReportExportController::class, 'zoomAttendance'])->name('zoom-attendance.export');
            Route::get('/guidance-logs', [ReportController::class, 'guidanceLogs'])->name('guidance-logs');
            Route::get('/guidance-logs/export', [ReportExportController::class, 'guidanceLogs'])->name('guidance-logs.export');
        });

    Route::get('/admin/guidance-logs', [AdminGuidanceLogController::class, 'index'])
        ->middleware('role:super_admin_fakultas,admin_departemen,kepala_departemen')
        ->name('admin.guidance-logs.index');
    Route::get('/admin/guidance-logs/{guidanceLog}', [AdminGuidanceLogController::class, 'show'])
        ->middleware('role:super_admin_fakultas,admin_departemen,kepala_departemen')
        ->name('admin.guidance-logs.show');

    Route::get('/admin/flyer-templates', [FlyerTemplateController::class, 'index'])
        ->name('admin.flyer-templates.index');
    Route::get('/admin/flyer-templates/create', [FlyerTemplateController::class, 'create'])
        ->name('admin.flyer-templates.create');
    Route::post('/admin/flyer-templates', [FlyerTemplateController::class, 'store'])
        ->name('admin.flyer-templates.store');

    Route::get('/approvals/supervisor', [SupervisorApprovalController::class, 'index'])
        ->middleware('role:pembimbing')
        ->name('approvals.supervisor.index');
    Route::post('/approvals/supervisor/{registration}', [SupervisorApprovalController::class, 'store'])
        ->middleware('role:pembimbing')
        ->name('approvals.supervisor.store');
    Route::get('/approvals/department-head', [DepartmentHeadApprovalController::class, 'index'])
        ->middleware('role:kepala_departemen')
        ->name('approvals.department-head.index');
    Route::post('/approvals/department-head/{registration}', [DepartmentHeadApprovalController::class, 'store'])
        ->middleware('role:kepala_departemen')
        ->name('approvals.department-head.store');

    Route::get('/supervisor/guidance-logs', [SupervisorGuidanceLogController::class, 'index'])
        ->middleware('role:pembimbing')
        ->name('supervisor.guidance-logs.index');
    Route::get('/supervisor/guidance-logs/{guidanceLog}', [SupervisorGuidanceLogController::class, 'show'])
        ->middleware('role:pembimbing')
        ->name('supervisor.guidance-logs.show');
    Route::post('/supervisor/guidance-logs/{guidanceLog}/review', [SupervisorGuidanceLogController::class, 'review'])
        ->middleware('role:pembimbing')
        ->name('supervisor.guidance-logs.review');
    Route::post('/supervisor/guidance-logs/{guidanceLog}/comments', [SupervisorGuidanceLogController::class, 'comment'])
        ->middleware('role:pembimbing')
        ->name('supervisor.guidance-logs.comments.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
