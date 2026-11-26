<?php

use Illuminate\Support\Facades\Route;

Route::prefix('schedule')->group(function () {
    Route::post('{uuid}/area/{upkeep_schedule_area_uuid}/pending', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'pendingUpkeepScheduleArea']);
    Route::post('create-recurring', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'createRecurring']);
    Route::post('start', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'startUpkeepSchedule']);
    Route::post('report', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'reportUpkeepSchedule']);
    Route::post('request-approval', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'requestApprovalUpkeepSchedule']);
    Route::post('approve-or-reject', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'approveOrRejectUpkeepSchedule']);
    Route::get('type', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getType']);
    Route::get('weekly-type', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getWeeklyRecurrenceType']);
    Route::get('{uuid}/area/{upkeep_schedule_area_uuid}/detail', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getDetailScheduleArea']);
    Route::get('{uuid}/detail', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getDetailSchedule']);
    Route::get('', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getListSchedule']);
});