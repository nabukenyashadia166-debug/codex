<?php

use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LecturerDashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/courses', [CourseController::class, 'publicIndex'])->name('courses.index');
Route::redirect('/students', '/admin/students')->name('students.index');
Route::redirect('/lecturers', '/lecturer/dashboard')->name('lecturers.index');
Route::redirect('/registrations', '/student/registrations')->name('registrations.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.admin-dashboard')->name('dashboard');
    Route::view('/courses-management', 'admin.admin-courses')->name('courses');
    Route::view('/registrations-management', 'admin.admin-registrations')->name('registrations');
    Route::view('/users-management', 'admin.admin-users')->name('users');
    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
    Route::resource('registrations', RegistrationController::class);
});

Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', [LecturerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [LecturerDashboardController::class, 'courses'])->name('courses');
    Route::get('/students', [LecturerDashboardController::class, 'students'])->name('students');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [StudentDashboardController::class, 'courses'])->name('courses');
    Route::get('/registrations', [StudentDashboardController::class, 'registrations'])->name('registrations');
});
