<?php

use Illuminate\Support\Facades\Route;

Route::prefix('guest-book')->group(function () {
    require __DIR__ . '/security-visitor-card.php';
    require __DIR__ . '/security-visitor.php';
});
