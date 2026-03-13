<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Part5CrudDemoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Models\User;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::middleware('log.request')->group(function () {
    Route::resource('courses', CourseController::class)
        ->only(['index', 'show'])
        ->scoped(['course' => 'slug']);
});

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/student/dashboard', fn() => view('student.dashboard'))->name('student.dashboard');
    Route::get('/student/my-courses', fn() => 'My enrolled courses')->name('student.courses');
});

Route::middleware(['auth', 'role:instructor'])->group(function () {
    Route::get('/instructor/dashboard', fn() => view('instructor.dashboard'))->name('instructor.dashboard');
    Route::get('/instructor/courses', fn() => 'Instructor Courses')->name('instructor.courses');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

    Route::get('/admin/users', function () {
        $users = User::all();
        return view('admin.users', compact('users'));
    })->name('admin.users');

    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');

    Route::get('/admin/audit-logs', [AdminController::class, 'auditLogs'])
        ->name('admin.audit-logs');
});

Route::middleware(['auth', 'role:admin,instructor'])->group(function () {
    Route::get('/courses/manage', fn() => 'Manage Courses (Admin or Instructor only)')
        ->name('courses.manage');
});

Route::middleware(['auth', 'log.activity'])->get('/dashboard', function () {
    return 'Dashboard';
})->name('dashboard');

Route::middleware(['auth', 'role:admin', 'load.stats'])->get('/admin/dashboard-stats', function () {
    return view('admin.dashboard');
})->name('admin.dashboard.stats');

Route::middleware(['auth', 'role:instructor', 'log.instructor'])->group(function () {
    Route::get('/instructor/courses/create', fn() => 'Create course form')->name('instructor.courses.create');
    Route::post('/instructor/courses', fn() => 'Store course')->name('instructor.courses.store');
    Route::get('/instructor/courses/{id}/edit', fn($id) => "Edit course {$id}")->name('instructor.courses.edit');
    Route::put('/instructor/courses/{id}', fn($id) => "Update course {$id}")->name('instructor.courses.update');
    Route::delete('/instructor/courses/{id}', fn($id) => "Delete course {$id}")->name('instructor.courses.delete');
});

Route::get('/performance/courses-slow', [CourseController::class, 'slowIndex'])
    ->name('courses.slow');

Route::get('/performance/courses-fast', [CourseController::class, 'fastIndex'])
    ->name('courses.fast');

Route::middleware('log.request')->group(function () {
    Route::resource('courses', CourseController::class)
        ->only(['index', 'show'])
        ->scoped(['course' => 'slug']);
});