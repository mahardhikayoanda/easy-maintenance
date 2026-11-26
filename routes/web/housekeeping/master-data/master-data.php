<?php

use Illuminate\Support\Facades\Route;

Route::prefix('master-data')->group(function () {
    require __DIR__ . '/check-up-item.php';
    require __DIR__ . '/check-up-template.php';
    require __DIR__ . '/area.php';
});
