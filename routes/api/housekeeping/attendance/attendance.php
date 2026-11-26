<?php

use Illuminate\Support\Facades\Route;

Route::prefix('attendance')->group(function () {
    Route::post('check-in', [\App\Http\Controllers\Api\Housekeeping\Attendance\AttendanceController::class, 'checkIn']);
    Route::post('check-out', [\App\Http\Controllers\Api\Housekeeping\Attendance\AttendanceController::class, 'checkOut']);
    Route::get('history', [\App\Http\Controllers\Api\Housekeeping\Attendance\AttendanceController::class, 'history']);
});
