<?php

use Illuminate\Support\Facades\Route;

Route::prefix('security-manager')->group(function () {
    Route::get('security-today-attendance', [App\Http\Controllers\Api\Home\SecurityManager\SecurityHomeManagerController::class, 'securityTodayAttendance']);
});
