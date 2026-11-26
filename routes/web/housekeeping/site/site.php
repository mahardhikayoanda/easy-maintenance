<?php

use Illuminate\Support\Facades\Route;

Route::prefix('site')->group(function () {
    require __DIR__ . '/site-housekeeping.php';
    require __DIR__ . '/site-manager.php';
});
