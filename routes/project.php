<?php

use App\Http\Controllers\Admin\AttendanceAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveAdminController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [AttendanceController::class, 'dashboard'])->name('dashboard');
    Route::post('/absen/masuk', [AttendanceController::class, 'clockIn'])->name('attendance.in');
    Route::post('/absen/pulang', [AttendanceController::class, 'clockOut'])->name('attendance.out');
    Route::get('/absensi', [AttendanceController::class, 'history'])->name('attendance.history');
    Route::get('/cuti', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/cuti', [LeaveController::class, 'store'])->name('leaves.store');
    Route::post('/cuti/{leave}/batal', [LeaveController::class, 'cancel'])->name('leaves.cancel');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('absensi', [AttendanceAdminController::class, 'daily'])->name('attendance.daily');
    Route::get('rekap', [AttendanceAdminController::class, 'recap'])->name('attendance.recap');
    Route::get('rekap/csv', [AttendanceAdminController::class, 'csv'])->name('attendance.csv');
    Route::get('cuti', [LeaveAdminController::class, 'index'])->name('leaves.index');
    Route::patch('cuti/{leave}', [LeaveAdminController::class, 'review'])->name('leaves.review');
    Route::get('karyawan', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('karyawan/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('karyawan/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
});
