<?php

use Illuminate\Support\Facades\Route;

Route::prefix('housekeeping-manager')->group(function () {
    Route::get('housekeeping-today-attendance', [App\Http\Controllers\Api\Home\HousekeepingManager\HousekeepingHomeManagerController::class, 'housekeepingTodayAttendance']);
});
