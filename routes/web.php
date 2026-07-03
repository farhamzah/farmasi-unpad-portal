<?php

use App\Http\Controllers\Admin\AttendanceRecordReviewController;
use App\Http\Controllers\Admin\AttendanceSessionController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\EventAttendanceController as AdminEventAttendanceController;
use App\Http\Controllers\Admin\EventFlyerController;
use App\Http\Controllers\Admin\EventZoomReportController;
use App\Http\Controllers\Admin\FlyerTemplateController;
use App\Http\Controllers\Admin\ZoomReportRowController;
use App\Http\Controllers\Approval\DepartmentHeadApprovalController;
use App\Http\Controllers\Approval\SupervisorApprovalController;
use App\Http\Controllers\EventAttendanceController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\ProfileController;
use App\Models\Department;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudyProgram;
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
    }

    if ($user->hasRole(UserRoles::KEPALA_DEPARTEMEN)) {
        $workflowLinks[] = [
            'label' => 'Department head approvals',
            'routeName' => 'approvals.department-head.index',
            'description' => 'Complete final department review for registrations.',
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

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
