<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('students', StudentController::class);
Route::resource('grades', GradeController::class);
Route::resource('attendances', AttendanceController::class);

Route::post('/attendances/bulk', [AttendanceController::class, 'bulk'])->name('attendances.bulk');
