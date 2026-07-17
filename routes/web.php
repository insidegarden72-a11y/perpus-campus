<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LessonMaterialController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AdminLoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [SchoolController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login']);
});

Route::resource('students', StudentController::class)->except(['show']);
Route::resource('teachers', TeacherController::class)->except(['show']);
Route::resource('subjects', SubjectController::class)->except(['show']);
Route::resource('materials', LessonMaterialController::class)->except(['show']);
Route::resource('attendances', AttendanceController::class)->except(['show']);
Route::resource('grades', GradeController::class)->except(['show']);
Route::resource('extracurriculars', ExtracurricularController::class)->except(['show']);
Route::resource('books', BookController::class)->except(['show']);
