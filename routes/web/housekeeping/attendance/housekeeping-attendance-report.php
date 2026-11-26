<?php

use Illuminate\Support\Facades\Route;

Route::prefix('attendance-report')->group(function () {
    Route::get('', [App\Http\Controllers\Web\Housekeeping\Attendance\AttendanceController::class, 'index'])->name('housekeeping.attendance-report.index');
    Route::get('grid', [App\Http\Controllers\Web\Housekeeping\Attendance\AttendanceController::class, 'grid'])->name('housekeeping.attendance-report.grid');
    Route::get('download-report', [App\Http\Controllers\Web\Housekeeping\Attendance\AttendanceController::class, 'downloadAttendanceReportExcel'])->name('housekeeping.attendance-report.download.attendance-report');
    Route::get('{attendance_uuid}/detail', [App\Http\Controllers\Web\Housekeeping\Attendance\AttendanceController::class, 'detail'])->name('housekeeping.attendance-report.detail');
});

