<?php

use Illuminate\Support\Facades\Route;

Route::prefix('attendance-report')->group(function () {
    Route::get('', [App\Http\Controllers\Web\Security\Attendance\AttendanceController::class, 'index'])->name('security.attendance-report.index');
    Route::get('grid', [App\Http\Controllers\Web\Security\Attendance\AttendanceController::class, 'grid'])->name('security.attendance-report.grid');
    Route::get('download-report', [App\Http\Controllers\Web\Security\Attendance\AttendanceController::class, 'downloadAttendanceReportExcel'])->name('security.attendance-report.download.attendance-report');
    Route::get('{attendance_uuid}/detail', [App\Http\Controllers\Web\Security\Attendance\AttendanceController::class, 'detail'])->name('security.attendance-report.detail');
});