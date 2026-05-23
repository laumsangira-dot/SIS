<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Lecturers\Form;
use App\Livewire\Admin\Students\Create;
use App\Livewire\Admin\Students\Edit;
use App\Livewire\Admin\Students\Show;
use App\Livewire\Admin\Users\Index;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Lecturer\Attendance\History;
use App\Livewire\Lecturer\Attendance\Mark;
use App\Livewire\Lecturer\Attendance\Overview;
use App\Livewire\Lecturer\Grades\Entry;
use App\Livewire\Lecturer\Students\Performance;
use App\Livewire\Student\Attendance\Records;
use App\Livewire\Student\Courses\Status;
use App\Livewire\Student\Enrollment\Manage;
use App\Livewire\Student\Grades\Results;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', Login::class)->name('login');
Route::get('/forgot-password', ForgotPassword::class)->name('password.request');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/users', Index::class)->name('users.index');
    Route::get('/lecturers', App\Livewire\Admin\Lecturers\Index::class)->name('lecturers.index');
    Route::get('/lecturers/create', Form::class)->name('lecturers.create');
    Route::get('/lecturers/{id}/edit', Form::class)->name('lecturers.edit');
    Route::get('/students', App\Livewire\Admin\Students\Index::class)->name('students.index');
    Route::get('/students/create', Create::class)->name('students.create');
    Route::get('/students/{id}/edit', Edit::class)->name('students.edit');
    Route::get('/students/{id}', Show::class)->name('students.show');
    Route::get('/courses', App\Livewire\Admin\Courses\Index::class)->name('courses.index');
    Route::get('/courses/create', App\Livewire\Admin\Courses\Form::class)->name('courses.create');
    Route::get('/courses/{id}/edit', App\Livewire\Admin\Courses\Form::class)->name('courses.edit');
    Route::get('/enrollment', App\Livewire\Admin\Enrollment\Index::class)->name('enrollment.index');
    Route::get('/attendance', App\Livewire\Admin\Reports\Index::class)->name('attendance.index');
    Route::get('/grades', App\Livewire\Admin\Reports\Index::class)->name('grades.index');
    Route::get('/reports', App\Livewire\Admin\Reports\Index::class)->name('reports.index');
    Route::get('/settings', Dashboard::class)->name('settings.index');
    Route::get('/reports/download', [\App\Http\Controllers\Admin\ReportController::class, 'download'])->name('reports.download');
});

// Lecturer Routes
Route::middleware(['auth', 'role:Lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', App\Livewire\Lecturer\Dashboard::class)->name('dashboard');
    Route::get('/courses', App\Livewire\Lecturer\Courses\Index::class)->name('courses.index');
    Route::get('/students', Performance::class)->name('students.index');
    Route::get('/students/performance', Performance::class)->name('students.performance');
    Route::get('/attendance/mark', Mark::class)->name('attendance.mark');
    Route::get('/attendance/history', History::class)->name('attendance.history');
    Route::get('/attendance/overview', Overview::class)->name('attendance.overview');
    Route::get('/grades/entry', Entry::class)->name('grades.entry');
});

// Student Routes
Route::middleware(['auth', 'role:Student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', App\Livewire\Student\Dashboard::class)->name('dashboard');
    Route::get('/profile', App\Livewire\Student\Profile\Show::class)->name('profile.index');
    Route::get('/profile/show', App\Livewire\Student\Profile\Show::class)->name('profile.show');
    Route::get('/enrollment', Manage::class)->name('enrollment.manage');
    Route::get('/courses', Status::class)->name('courses.status');
    Route::get('/courses/index', Status::class)->name('courses.index');
    Route::get('/attendance', Records::class)->name('attendance.index');
    Route::get('/attendance/records', Records::class)->name('attendance.records');
    Route::get('/grades/results', Results::class)->name('grades.results');
    Route::get('/grades/overview', App\Livewire\Student\Grades\Overview::class)->name('grades.overview');
});
