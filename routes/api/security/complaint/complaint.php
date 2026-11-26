<?php

use Illuminate\Support\Facades\Route;


Route::prefix('complaint')->group(function () {
    Route::get('{complaint_uuid}/detail', [App\Http\Controllers\Api\Security\Complaint\SCRComplaintController::class, 'getComplaintDetail']);
    Route::get('', [App\Http\Controllers\Api\Security\Complaint\SCRComplaintController::class, 'getListComplaint']);
    Route::post('{complaint_uuid}/accept', [App\Http\Controllers\Api\Security\Complaint\SCRComplaintController::class, 'acceptComplaint']);
    Route::post('{complaint_uuid}/reject', [App\Http\Controllers\Api\Security\Complaint\SCRComplaintController::class, 'rejectComplaint']);
});