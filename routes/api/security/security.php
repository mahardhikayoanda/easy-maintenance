<?php

use Illuminate\Support\Facades\Route;

Route::prefix('security')->group(function () {
    Route::get('performance/{security_uuid}', [App\Http\Controllers\Api\Security\Report\SecurityPerformanceController::class, 'getSecurityPerformance']);

    require __DIR__ . '/master-data/master-data.php';
    require __DIR__ . '/attendance/attendance.php';
    require __DIR__ . '/patrol/patrol.php';
    require __DIR__ . '/complaint/complaint.php';
    require __DIR__ . '/guest-book/guest-book.php';
    require __DIR__ . '/incident/security-incident-report.php';
});
