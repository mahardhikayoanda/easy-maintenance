<?php

use Illuminate\Support\Facades\Route;

Route::prefix('housekeeping')->group(function () {
    Route::get('performance/{housekeeping_uuid}', [App\Http\Controllers\Api\Housekeeping\Report\HousekeepingPerformanceController::class, 'getHousekeepingPerformance']);

    require __DIR__ . '/master-data/master-data.php';
    require __DIR__ . '/attendance/attendance.php';
    require __DIR__ . '/upkeep/upkeep.php';
    require __DIR__ . '/complaint/complaint.php';
    require __DIR__ . '/incident/housekeeping-incident-report.php';
});
