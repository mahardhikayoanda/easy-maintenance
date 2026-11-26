<?php

use Illuminate\Support\Facades\Route;

Route::prefix('patrol')->group(function () {

    Route::get('security/{uuid?}', [App\Http\Controllers\Api\Security\Patrol\PatrolSecurityController::class, 'getSecurity']);
    Route::get('available-security', [App\Http\Controllers\Api\Security\Patrol\PatrolSecurityController::class, 'getAvailableSecurity']);
    Route::get('counter', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getPatrolCounter']);
    Route::get('status-counter', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getPatrolStatusCounter']);

    require __DIR__ . '/patrol-schedule.php';
    require __DIR__ . '/patrol-complaint.php';
});