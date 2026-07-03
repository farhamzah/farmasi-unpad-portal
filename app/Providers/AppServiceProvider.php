<?php

namespace App\Providers;

use App\Models\Department;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Policies\DepartmentPolicy;
use App\Policies\EventPolicy;
use App\Policies\EventRegistrationPolicy;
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

        Vite::prefetch(concurrency: 3);
    }
}
