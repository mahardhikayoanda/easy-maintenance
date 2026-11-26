<?php

use Illuminate\Support\Facades\Route;

Route::prefix('guest-book')->group(function () {
    require __DIR__ . '/visitor.php';
    require __DIR__ . '/visitor-card.php';
});