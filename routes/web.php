<?php

use App\Http\Controllers\ProfileController;
use App\Models\Department;
use App\Models\Lecturer;
use App\Models\Role;
use App\Models\Student;
use App\Models\StudyProgram;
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

    return Inertia::render('Dashboard', [
        'masterData' => [
            'roles' => Role::query()->count(),
            'departments' => Department::query()->count(),
            'studyPrograms' => StudyProgram::query()->count(),
            'lecturers' => Lecturer::query()->count(),
            'students' => Student::query()->count(),
        ],
        'userRoles' => $user->roles
            ->map(fn (Role $role) => [
                'code' => $role->code,
                'name' => $role->name,
            ])
            ->values(),
        'manageableDepartmentIds' => $user->manageableDepartmentIds(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
