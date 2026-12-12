<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ParentsMessageController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // التلاميذ
    Route::resource('students', StudentController::class);

    // الأقسام
    Route::resource('classes', SchoolClassController::class);
    Route::post('/classes/{class}/subjects', [SchoolClassController::class, 'storeSubject'])->name('classes.subjects.store');
    Route::delete('/classes/{class}/subjects/{subject}', [SchoolClassController::class, 'destroySubject'])->name('classes.subjects.destroy');

    // الحضور
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/mark', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');

    // النقط
    Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');

    // رسائل الأولياء
    Route::get('/messages', [ParentsMessageController::class, 'index'])->name('messages.index');

    // الواجبات الشهرية (المدير فقط)
    Route::middleware('role:admin')->group(function () {
        Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
        Route::post('/fees/generate', [FeeController::class, 'generate'])->name('fees.generate');
        Route::post('/fees/{fee}/toggle', [FeeController::class, 'toggle'])->name('fees.toggle');
        Route::put('/fees/{fee}', [FeeController::class, 'update'])->name('fees.update');
        Route::delete('/fees/{fee}', [FeeController::class, 'destroy'])->name('fees.destroy');

        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
    });
});
