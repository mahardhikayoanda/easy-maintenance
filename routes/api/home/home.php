<?php

use Illuminate\Support\Facades\Route;

Route::prefix('home')->group(function () {
    require __DIR__ . '/security-manager/security-manager.php';
    require __DIR__ . '/security/security.php';
    require __DIR__ . '/housekeeping-manager/housekeeping-manager.php';
    require __DIR__ . '/housekeeping/housekeeping.php';
});
