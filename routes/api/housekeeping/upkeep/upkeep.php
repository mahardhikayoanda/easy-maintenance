<?php

use Illuminate\Support\Facades\Route;

Route::prefix('upkeep')->group(function () {

    Route::get('housekeeping/{uuid?}', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepHousekeepingController::class, 'getHousekeeping']);
    Route::get('counter', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getUpkeepCounter']);
    Route::get('status-counter', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepScheduleController::class, 'getUpkeepStatusCounter']);
    Route::get('available-housekeeping', [App\Http\Controllers\Api\Housekeeping\Upkeep\UpkeepHousekeepingController::class, 'getAvailableHousekeeping']);

    require __DIR__ . '/upkeep-schedule.php';
    require __DIR__ . '/upkeep-complaint.php';
});