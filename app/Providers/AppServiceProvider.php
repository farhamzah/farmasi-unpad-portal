<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Flyer;
use App\Models\FlyerTemplate;
use App\Models\GuidanceLog;
use App\Models\ZoomAttendanceReport;
use App\Policies\AttendanceRecordPolicy;
use App\Policies\AttendanceSessionPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\EventPolicy;
use App\Policies\EventRegistrationPolicy;
use App\Policies\FlyerPolicy;
use App\Policies\FlyerTemplatePolicy;
use App\Policies\GuidanceLogPolicy;
use App\Policies\ZoomAttendanceReportPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(Event::class, EventPolicy::class);
        Gate::policy(EventRegistration::class, EventRegistrationPolicy::class);
        Gate::policy(AttendanceRecord::class, AttendanceRecordPolicy::class);
        Gate::policy(AttendanceSession::class, AttendanceSessionPolicy::class);
        Gate::policy(Flyer::class, FlyerPolicy::class);
        Gate::policy(FlyerTemplate::class, FlyerTemplatePolicy::class);
        Gate::policy(GuidanceLog::class, GuidanceLogPolicy::class);
        Gate::policy(ZoomAttendanceReport::class, ZoomAttendanceReportPolicy::class);

        Vite::prefetch(concurrency: 3);
    }
}
