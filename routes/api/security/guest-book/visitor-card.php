<?php

use Illuminate\Support\Facades\Route;

Route::prefix('visitor-card')->group(function () {
    Route::get('check-qr', [App\Http\Controllers\Api\Security\GuestBook\SCRVisitorCardController::class, 'checkQr']);
});