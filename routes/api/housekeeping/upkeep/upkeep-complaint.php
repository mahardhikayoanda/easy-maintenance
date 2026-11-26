<?php

use Illuminate\Support\Facades\Route;

Route::prefix('complaint')->group(function () {
    Route::post('{uuid}/area/{upkeep_schedule_area_uuid}/pending', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'pendingUpkeepComplaintArea']);
    Route::post('create-complaint', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'createComplaint']);
    Route::post('start', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'startUpkeepComplaint']);
    Route::post('report', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'reportUpkeepComplaint']);
    Route::post('request-approval', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'requestApprovalUpkeepComplaint']);
    Route::post('approve-or-reject', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'approveOrRejectUpkeepComplaint']);
    Route::post('edit-complaint', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'editPatrolComplaint']);
    Route::get('{uuid}/area/{upkeep_schedule_area_uuid}/detail', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'getDetailComplaintArea']);
    Route::get('{uuid}/detail', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'getDetailComplaint']);
    Route::get('', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepComplaintController::class, 'getListComplaint']);
});