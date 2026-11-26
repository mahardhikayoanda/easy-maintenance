<?php

use Illuminate\Support\Facades\Route;

Route::prefix('housekeeping')->group(function () {
    require __DIR__ . '/dashboard/housekeeping-dashboard.php';
    require __DIR__ . '/site/site.php';
    require __DIR__ . '/master-data/master-data.php';
    require __DIR__ . '/complaint.php';
    require __DIR__ . '/upkeep-schedule.php';
    require __DIR__ . '/incident/housekeeping-incident-report.php';
    require __DIR__ . '/attendance/housekeeping-attendance-report.php';
});
