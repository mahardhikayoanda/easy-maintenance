<?php

use Illuminate\Support\Facades\Route;

Route::prefix('security')->group(function () {
    require __DIR__ . '/dashboard/security-dashboard.php';
    require __DIR__ . '/site/site.php';
    require __DIR__ . '/complaint.php';
    require __DIR__ . '/master-data/master-data.php';
    require __DIR__ . '/patrol-schedule.php';
    require __DIR__ . '/guest-book/security-guest-book.php';
    require __DIR__ . '/incident/security-incident-report.php';
    require __DIR__ . '/attendance/security-attendance-report.php';
});
