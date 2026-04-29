<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'showRegister']);
Route::post('/signup', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/admin/students', [StudentController::class, 'index'])->middleware('role:admin');
    Route::post('/admin/students', [StudentController::class, 'store'])->middleware('role:admin');
    Route::put('/admin/students/{id}', [StudentController::class, 'update'])->middleware('role:admin');
    Route::delete('/admin/students/{id}', [StudentController::class, 'destroy'])->middleware('role:admin');
    Route::get('/admin/students/export/csv', [StudentController::class, 'exportCsv'])->name('students.export.csv')->middleware('role:admin');
    Route::get('/admin/students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.export.pdf')->middleware('role:admin');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->middleware('role:student');
});
