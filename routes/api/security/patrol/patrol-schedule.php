<?php

use Illuminate\Support\Facades\Route;

Route::prefix('schedule')->group(function () {
    Route::post('{uuid}/area/{patrol_schedule_area_uuid}/pending', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'pendingPatrolScheduleArea']);
    Route::post('create-recurring', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'createRecurring']);
    Route::post('start', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'startPatrolSchedule']);
    Route::post('report', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'reportPatrolSchedule']);
    Route::post('request-approval', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'requestApprovalPatrolSchedule']);
    Route::post('approve-or-reject', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'approveOrRejectPatrolSchedule']);
    Route::post('edit', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'editPatrolSchedule']);
    Route::get('type', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getType']);
    Route::get('weekly-type', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getWeeklyRecurrenceType']);
    Route::get('{uuid}/area/{patrol_schedule_area_uuid}/detail', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getDetailScheduleArea']);
    Route::get('{uuid}/detail', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getDetailSchedule']);
    Route::get('', [App\Http\Controllers\Api\Security\Patrol\PatrolScheduleController::class, 'getListSchedule']);
});