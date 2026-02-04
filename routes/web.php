<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Employee Routes
Route::get('/employees', [AttendanceController::class, 'index'])->name('employees.index');
Route::post('/employees', [AttendanceController::class, 'store'])->name('employees.store');

// Attendance Routes
Route::post('/attendances', [AttendanceController::class, 'markAttendance'])->name('attendances.store');
