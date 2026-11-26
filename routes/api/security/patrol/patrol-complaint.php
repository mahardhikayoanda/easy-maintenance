<?php

use Illuminate\Support\Facades\Route;

Route::prefix('complaint')->group(function () {
    Route::post('{uuid}/area/{patrol_schedule_area_uuid}/pending', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'pendingPatrolComplaintArea']);
    Route::post('create-complaint', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'createComplaint']);
    Route::post('start', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'startPatrolComplaint']);
    Route::post('report', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'reportPatrolComplaint']);
    Route::post('request-approval', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'requestApprovalPatrolComplaint']);
    Route::post('approve-or-reject', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'approveOrRejectPatrolComplaint']);
    Route::get('{uuid}/area/{patrol_schedule_area_uuid}/detail', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'getDetailComplaintArea']);
    Route::get('{uuid}/detail', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'getDetailComplaint']);
    Route::get('', [App\Http\Controllers\Api\Security\Patrol\PatrolComplaintController::class, 'getListComplaint']);
});